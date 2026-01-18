<?php
// rebuild_binary_tree_mixed.php
// Rebuild binary_tree using:
//   1) matrix_v as primary historical structure
//   2) matrix_0 for later nodes
//   3) strict-leg chain logic for remaining paid users

include "db_connect.php"; // your mysql_* connection

set_time_limit(0);

// ---------------------------------------------------------------------
// SMALL HELPERS
// ---------------------------------------------------------------------

function q($sql) {
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$sql."\n");
    }
    return $res;
}

function binary_has_node($user_id) {
    $user_id = (int)$user_id;
    $res = q("SELECT user_id FROM binary_tree WHERE user_id=".$user_id." LIMIT 1");
    return (mysql_num_rows($res) > 0);
}

// Does this parent already have a child on this leg? (leg 1 or 2)
function parent_has_child_on_leg($parent_id, $leg) {
    $parent_id = (int)$parent_id;
    $leg       = (int)$leg;
    $res = q("
        SELECT user_id 
        FROM binary_tree 
        WHERE parent_id=".$parent_id." AND leg=".$leg." 
        LIMIT 1
    ");
    return (mysql_num_rows($res) > 0);
}

// Chain-like placement: follow the given leg down until we find a node
// that has no child on that leg; return that node as parent.
function find_chain_parent_on_leg($sponsor_id, $leg) {
    $sponsor_id = (int)$sponsor_id;
    $leg        = (int)$leg;
    if ($leg !== 1 && $leg !== 2) $leg = 1;

    // must have sponsor in tree
    $res = q("SELECT user_id FROM binary_tree WHERE user_id=".$sponsor_id." LIMIT 1");
    if (mysql_num_rows($res) == 0) {
        return false; // caller should fallback (e.g. to root)
    }

    $current = $sponsor_id;
    while (true) {
        $resChild = q("
            SELECT user_id
            FROM binary_tree
            WHERE parent_id=".$current." AND leg=".$leg."
            LIMIT 1
        ");
        if (mysql_num_rows($resChild) == 0) {
            return $current; // final parent in chain
        }
        $row    = mysql_fetch_assoc($resChild);
        $current = (int)$row['user_id'];
    }
}


// ---------------------------------------------------------------------
// 0) START CLEAN
// ---------------------------------------------------------------------

q("TRUNCATE TABLE binary_tree");
q("INSERT INTO binary_tree (user_id, parent_id, leg, amount_qv) VALUES (1, 0, 0, 0)");

echo "Step 0: Truncated binary_tree and inserted root.\n<br>";

// ---------------------------------------------------------------------
// 1) BUILD FROM MATRIX_V
// ---------------------------------------------------------------------

// 1.1 Build index: matrix_v.index -> user_id
$indexToUserId = [];
$resV = q("SELECT user_id, login_id FROM matrix_v ORDER BY user_id ASC");
while ($row = mysql_fetch_assoc($resV)) {
    $pos = $row['user_id'];
    if ($pos === null || $pos === '') continue;

    $idx = (int)$pos;
    if ($idx <= 0) continue;
    if ($idx >= 9223372036854775807) continue; // skip overflow

    $uid = (int)$row['login_id'];
    if ($uid <= 1) continue; // ignore root and invalid

    $indexToUserId[$idx] = $uid;
}
ksort($indexToUserId);

// 1.2 Insert them with strict parent+leg constraints
foreach ($indexToUserId as $idx => $user_id) {
    // root is 1, we already inserted
    if ($user_id == 1) continue;
    if (binary_has_node($user_id)) continue;

    $parentIdx = intval($idx/2);
    if ($parentIdx < 1) {
        // This should be only for idx=1 which we ignore
        continue;
    }

    // Parent must exist in matrix_v index map
    if (!isset($indexToUserId[$parentIdx])) {
        // Parent index not known -> don't guess; we will place this user later
        continue;
    }

    $parent_user_id = (int)$indexToUserId[$parentIdx];

    // Compute leg from indices
    $leg = ($idx == $parentIdx * 2) ? 1 : 2;

    // If parent already has a child on this leg, we do NOT place here;
    // we will handle this user later via chain logic.
    if (parent_has_child_on_leg($parent_user_id, $leg)) {
        continue;
    }

    q("
        INSERT INTO binary_tree (user_id, parent_id, leg, amount_qv)
        VALUES (".$user_id.", ".$parent_user_id.", ".$leg.", 0)
    ");
}


// ---------------------------------------------------------------------
// 2) INTEGRATE MATRIX_0 (nodes missing from matrix_v)
// ---------------------------------------------------------------------

// build login -> id map
$loginToId = [];
$resU = q("SELECT id, login FROM users");
while ($u = mysql_fetch_assoc($resU)) {
    $loginToId[$u['login']] = (int)$u['id'];
}

$resM0 = q("SELECT login, sponsor, type, amount FROM matrix_0 ORDER BY id ASC");
while ($m = mysql_fetch_assoc($resM0)) {
    $login   = $m['login'];
    $sponsor = (int)$m['sponsor'];
    $type    = (int)$m['type'];

    if (!isset($loginToId[$login])) continue;
    $user_id = $loginToId[$login];

    // Already placed via matrix_v? skip
    if (binary_has_node($user_id)) continue;

    if ($type !== 1 && $type !== 2) $type = 1;

    // ensure sponsor in tree, else fallback to root
    if ($sponsor <= 0 || !binary_has_node($sponsor)) {
        $sponsor = 1;
    }

    $parent_id = find_chain_parent_on_leg($sponsor, $type);
    if ($parent_id === false) {
        $parent_id = 1;
    }

    // Here parent_id has no child on this leg by definition of find_chain...
    q("
        INSERT INTO binary_tree (user_id, parent_id, leg, amount_qv)
        VALUES (".$user_id.", ".$parent_id.", ".$type.", 0)
    ");
}

// ---------------------------------------------------------------------
// 3) STRICT-LEG CHAIN FOR REMAINING PAID USERS
// ---------------------------------------------------------------------

// all users with at least one 'покупка'
$resBuyers = q("
    SELECT DISTINCT t.user_id
    FROM m_transfer t
    WHERE t.user_id IS NOT NULL
      AND t.user_id > 1
");

while ($b = mysql_fetch_assoc($resBuyers)) {
    $uid = (int)$b['user_id'];
    if ($uid <= 1) continue;

    // already placed (via matrix_v or matrix_0)? skip
    if (binary_has_node($uid)) continue;

    // get sponsor + leg (child) from users
    $resU = q("SELECT sponsor, child FROM users WHERE id=".$uid." LIMIT 1");
    if (mysql_num_rows($resU) == 0) continue;
    $u = mysql_fetch_assoc($resU);
    $sponsor_id = (int)$u['sponsor'];
    $child_leg  = (int)$u['child'];
    if ($child_leg !== 1 && $child_leg !== 2) $child_leg = 1;

    // ensure sponsor exists, else anchor to root
    if ($sponsor_id <= 0 || !binary_has_node($sponsor_id)) {
        $sponsor_id = 1;
    }

    $parent_id = find_chain_parent_on_leg($sponsor_id, $child_leg);
    if ($parent_id === false) {
        $parent_id = 1;
    }

    // optional: first QV
    $first_qv = 0;
    $resF = q("
        SELECT line
        FROM m_transfer
        WHERE user_id=".$uid."
        ORDER BY sent_time ASC, id ASC
        LIMIT 1
    ");
    if (mysql_num_rows($resF) > 0) {
        $rowF    = mysql_fetch_assoc($resF);
        $first_qv = (float)$rowF['line'];
    }

    q("
        INSERT INTO binary_tree (user_id, parent_id, leg, amount_qv)
        VALUES (".$uid.", ".$parent_id.", ".$child_leg.", ".$first_qv.")
    ");
}

echo "<br><strong>Done rebuilding binary_tree (matrix_v + matrix_0 + chain).</strong><br>\n";
