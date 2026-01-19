<?php
session_start();
require_once('db_connect.php');

// Simulate session if needed, but for now we assume we run this in browser where session might match, 
// or we just manually test with a specific user_id if session is empty.
// Since I can't run browser, I will hardcode login to '1' (Admin) for testing logic.
if (!isset($_SESSION['login'])) {
    $_SESSION['login'] = '1'; 
}

$current_user_id = mysql_real_escape_string($_SESSION['login']);
echo "Current User Login: " . $current_user_id . "<br>";

$target_user_id = isset($_GET['user_id']) ? mysql_real_escape_string($_GET['user_id']) : $current_user_id;

echo "Target User Login: " . $target_user_id . "<br>";

// Check matrix_v pos
$sql_pos = "SELECT user_id FROM matrix_v WHERE login = '$target_user_id' LIMIT 1";
$res_pos = mysql_query($sql_pos);
if (!$res_pos) {
    echo "SQL Pos Error: " . mysql_error() . "<br>";
}
if (mysql_num_rows($res_pos) == 0) {
    echo "User not found in binary tree (matrix_v).<br>";
    $sql_check_user = "SELECT * FROM users WHERE login = '$target_user_id'";
    $res_check = mysql_query($sql_check_user);
    if(mysql_num_rows($res_check) > 0) {
        echo "But user exists in 'users' table.<br>";
    } else {
        echo "User does NOT exist in 'users' table.<br>";
    }
    exit;
}
$target_pos = mysql_result($res_pos, 0, 'user_id');
echo "Target Pos: " . $target_pos . "<br>";

$positions = [];
$level1 = [$target_pos];
$level2 = [$target_pos * 2, $target_pos * 2 + 1];
$level3 = [$target_pos * 4, $target_pos * 4 + 1, $target_pos * 4 + 2, $target_pos * 4 + 3];

$positions = array_merge($level1, $level2, $level3);
$pos_string = implode(',', $positions);
echo "Positions to fetch: " . $pos_string . "<br>";

$sql = "SELECT 
            m.user_id as pos, 
            m.login as uid, 
            u.id as real_id,
            u.fio, 
            u.rang, 
            u.reg_time,
            u.balance
        FROM matrix_v m
        LEFT JOIN users u ON m.login = u.login
        WHERE m.user_id IN ($pos_string)";

$res = mysql_query($sql);
if(!$res) echo "SQL Nodes Error: " . mysql_error() . "<br>";

$nodes = [];
while ($row = mysql_fetch_assoc($res)) {
    echo "Found node at pos: " . $row['pos'] . " (UID: " . $row['uid'] . ", RealID: " . $row['real_id'] . ")<br>";
}

?>
