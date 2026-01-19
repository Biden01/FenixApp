<?php
session_start();
require_once('db_connect.php');

// Disable error reporting for JSON output
ini_set('display_errors', 0);
header('Content-Type: application/json');

if (!isset($_SESSION['login'])) {
    echo json_encode(['error' => 'Auth required']);
    exit;
}

// Helper to get user ID by login
function get_uid_by_login($login) {
    // if($login == '1') return 1; // Unsafe optimization removed
    $sql = "SELECT id FROM users WHERE login = '$login' LIMIT 1";
    $res = mysql_query($sql);
    if($res && mysql_num_rows($res) > 0) return mysql_result($res, 0, 0);

    // Fallback: if looking for '1' failed, try 'admin'
    if ($login == '1') {
         $sql = "SELECT id FROM users WHERE login = 'admin' LIMIT 1";
         $res = mysql_query($sql);
         if($res && mysql_num_rows($res) > 0) return mysql_result($res, 0, 0);
    }

    return null;
}

$current_user_login = mysql_real_escape_string($_SESSION['login']);
$target_login = !empty($_GET['user_id']) ? mysql_real_escape_string($_GET['user_id']) : $current_user_login;

// We need the numeric ID for binary_tree table queries
$target_id = get_uid_by_login($target_login);

// If not found by login, try to use it as numeric ID directly
if (!$target_id && is_numeric($target_login)) {
    $sql = "SELECT id FROM users WHERE id = ".intval($target_login)." LIMIT 1";
    $res = mysql_query($sql);
    if($res && mysql_num_rows($res) > 0) {
        $target_id = mysql_result($res, 0, 0);
    }
}

if (!$target_id) {
    echo json_encode(['error' => 'User not found in users table', 'requested_login' => $target_login]);
    exit;
}

// Recursive function to build heap map
// node_id: current user's numeric ID
// pos: heap position (1 is root of this view)
// depth: current depth
// max_depth: how deep to go
$nodes = [];

function fetch_binary_nodes($node_id, $pos, $depth) {
    global $nodes;
    
    // Fetch this node's info
    $sql = "SELECT id, login, fio, rang, reg_time, balance, status, status2, type FROM users WHERE id = $node_id LIMIT 1";
    $res = mysql_query($sql);
    if ($res && mysql_fetch_assoc($res)) {
        // Reset pointer
        mysql_data_seek($res, 0);
        $row = mysql_fetch_assoc($res);
        
        $avatar = 'assets/images/users/avatar-1.jpg';
        if (file_exists("assets/images/avatars/".$row['id'].".png")) {
            $avatar = "assets/images/avatars/".$row['id'].".png";
        }
        
        // Fetch stats from user_rank_progress
        $left_vol = 0; $right_vol = 0; $left_count = 0; $right_count = 0;
        $sql_stats = "SELECT left_total_qv, right_total_qv, left_ref_count, right_ref_count, left_inv_total_qv, right_inv_total_qv FROM user_rank_progress WHERE user_id = $node_id LIMIT 1";
        $res_stats = @mysql_query($sql_stats);
        if ($res_stats && mysql_num_rows($res_stats) > 0) {
            $stat = mysql_fetch_assoc($res_stats);
            $left_vol = (float)$stat['left_total_qv'];
            $right_vol = (float)$stat['right_total_qv'];
            $left_count = (int)$stat['left_ref_count'];
            $right_count = (int)$stat['right_ref_count'];
            $left_p_vol = (float)$stat['left_inv_total_qv'];
            $right_p_vol = (float)$stat['right_inv_total_qv'];
        } else {
             $left_p_vol = 0; $right_p_vol = 0;
        }

        $nodes[$pos] = array(
            'pos' => $pos,
            'uid' => $row['login'], // Frontend expects login as 'uid' for fetching next tree
            'real_id' => $row['id'],
            'fio' => $row['fio'],
            'rang' => (int)$row['rang'],
            'status' => (int)$row['status'],
            'status2' => isset($row['status2']) ? (int)$row['status2'] : 0,
            'type' => (int)$row['type'],
            'balance' => $row['balance'],
            'reg_date' => date('d.m.Y', strtotime($row['reg_time'])),
            'avatar' => $avatar,
            'left_vol' => $left_vol,
            'right_vol' => $right_vol,
            'left_count' => $left_count,
            'right_count' => $right_count,
            'left_p_vol' => $left_p_vol,
            'right_p_vol' => $right_p_vol
        );
    }

    if ($depth >= 4) return; // Stop recursion

    // Fetch children from binary_tree
    // leg: 1 = left?, 2 = right? OR 'L' / 'R'?
    // linear_structure.php used 'leg' column. Let's assume 1=Left, 2=Right typically, or L/R.
    // In `linear_structure.php` logic: 
    // SELECT u.*, m.leg FROM binary_tree as m ... ORDER BY m.leg ASC
    // And uses logic: if ($node['leg'] == 'L') ...
    // So 'leg' is likely 'L' or 'R' (enum). Or maybe 1/2.
    // Let's protect against both.
    
    $sql_children = "SELECT user_id, leg FROM binary_tree WHERE parent_id = $node_id";
    $res_c = mysql_query($sql_children);
    if ($res_c) {
        while ($child = mysql_fetch_assoc($res_c)) {
            $c_id = $child['user_id'];
            $leg = $child['leg'];
            
            // Map leg to position multiplier
            // If L -> 2*pos
            // If R -> 2*pos + 1
            $next_pos = null;
            if ($leg == 'L' || $leg == 1) $next_pos = $pos * 2;
            else if ($leg == 'R' || $leg == 2) $next_pos = $pos * 2 + 1;
            
            if ($next_pos) {
                fetch_binary_nodes($c_id, $next_pos, $depth + 1);
            }
        }
    }
}

// Start fetching from root (pos 1)
fetch_binary_nodes($target_id, 1, 1);

// FORCE ROOT NODE: If root (pos 1) is missing from $nodes (e.g. not in binary_tree), fetch it from users table directly
if (!isset($nodes[1])) {
    $sql = "SELECT id, login, fio, rang, reg_time, balance, status, status2, type FROM users WHERE id = $target_id LIMIT 1";
    $res = mysql_query($sql);
    if ($res && mysql_fetch_assoc($res)) {
        mysql_data_seek($res, 0);
        $row = mysql_fetch_assoc($res);
        $avatar = 'assets/images/users/avatar-1.jpg';
        if (file_exists("assets/images/avatars/".$row['id'].".png")) {
            $avatar = "assets/images/avatars/".$row['id'].".png";
        }
        $nodes[1] = array(
            'pos' => 1,
            'uid' => $row['login'],
            'real_id' => $row['id'],
            'fio' => $row['fio'],
            'rang' => (int)$row['rang'],
            'status' => isset($row['status']) ? (int)$row['status'] : 0,
            'status2' => isset($row['status2']) ? (int)$row['status2'] : 0,
            'type' => isset($row['type']) ? (int)$row['type'] : 0,
            'balance' => $row['balance'],
            'reg_date' => date('d.m.Y', strtotime($row['reg_time'])),
            'avatar' => $avatar,
            'left_vol' => 0, 'right_vol' => 0, 'left_count' => 0, 'right_count' => 0,
            'left_p_vol' => 0, 'right_p_vol' => 0
        );
        
        // Try getting stats for this forced root
        $sql_stats = "SELECT left_total_qv, right_total_qv, left_ref_count, right_ref_count FROM user_rank_progress WHERE user_id = $target_id LIMIT 1";
        $res_stats = @mysql_query($sql_stats);
        if ($res_stats && mysql_num_rows($res_stats) > 0) {
            $stat = mysql_fetch_assoc($res_stats);
            $nodes[1]['left_vol'] = (float)$stat['left_total_qv'];
            $nodes[1]['right_vol'] = (float)$stat['right_total_qv'];
            $nodes[1]['left_count'] = (int)$stat['left_ref_count'];
            $nodes[1]['right_count'] = (int)$stat['right_ref_count'];
        }
    }
}


// Response
$response = array(
    'root_pos' => 1,
    'nodes' => $nodes
);

echo json_encode($response);
exit;
?>
