<?php
include("db_connect.php");
set_time_limit(0);

// ----------------- helpers -----------------

function sql($q) {
    $res = mysql_query($q);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$q."\n");
    }
    return $res;
}

function get_user_total_qv($login) {
    $res = sql("SELECT SUM(line) AS total FROM m_transfer WHERE user_login='".mysql_real_escape_string($login)."'");
    if ($res && mysql_num_rows($res) > 0) {
        $row = mysql_fetch_assoc($res);
        return floatval($row['total']);
    }
    return 0;
}

// find first free slot in subtree (BFS)
function get_free_leg_for_parent($parent_id, $preferred_leg = 0) {
    $legs = $preferred_leg ? array($preferred_leg, $preferred_leg == 1 ? 2 : 1)
                           : array(1, 2);
    foreach ($legs as $leg) {
        $res = sql("SELECT COUNT(*) AS c FROM binary_tree WHERE parent_id=".$parent_id." AND leg=".$leg);
        $row = mysql_fetch_assoc($res);
        if (intval($row['c']) == 0) {
            return $leg;
        }
    }
    return 0;
}

function find_first_free_slot_under($root_user_id, $preferred_leg = 0) {
    $queue = array($root_user_id);
    while (!empty($queue)) {
        $current = array_shift($queue);

        $free_leg = get_free_leg_for_parent($current, $preferred_leg);
        if ($free_leg != 0) {
            return array('parent_id' => $current, 'leg' => $free_leg);
        }

        $res = sql("SELECT user_id FROM binary_tree WHERE parent_id=".$current);
        while ($row = mysql_fetch_assoc($res)) {
            $queue[] = intval($row['user_id']);
        }
    }
    // fallback: attach to a special root (we'll use user_id=1/admin)
    return array('parent_id' => 1, 'leg' => $preferred_leg ? $preferred_leg : 1);
}

// ----------------- 1. load users & purchasers -----------------

// Map users by id and login
$usersById    = array();
$usersByLogin = array();

$res = sql("SELECT id, login, sponsor, child, status, status2 FROM users");
while ($u = mysql_fetch_assoc($res)) {
    $usersById[$u['id']]        = $u;
    $usersByLogin[$u['login']]  = $u;
}

// Build set of "purchased" users only
$purchasers = array(); // key=id
$sqlPurch = "
SELECT DISTINCT u.id, u.login, u.sponsor, u.child
FROM users u
LEFT JOIN m_transfer t ON t.user_login = u.login
WHERE u.id > 1
  AND (u.status > 0 OR u.status2 > 0 OR t.id IS NOT NULL)
";
$res = sql($sqlPurch);
while ($u = mysql_fetch_assoc($res)) {
    $purchasers[intval($u['id'])] = $u;
}

echo "Purchasers: ".count($purchasers)."<br>";

// ----------------- 2. prepare binary_tree -----------------

sql("TRUNCATE TABLE binary_tree");

// ----------------- 3. Stage A: use matrix_v for old users (valid indices, purchasers only) -----------------

// load matrix_v nodes by index, but only purchasers & valid index
$nodesByIndex = array(); // idx => ['login','login_id']
$res = sql("SELECT login, login_id, user_id
           FROM matrix_v
           ORDER BY user_id ASC");

while ($mv = mysql_fetch_assoc($res)) {
    $idx = $mv['user_id'];
    if ($idx == 0 || $idx == 9223372036854775807) {
        continue; // broken index
    }
    $uid = intval($mv['login_id']);
    if (!isset($purchasers[$uid])) {
        // not a purchaser, skip for binary
        continue;
    }
    $nodesByIndex[$idx] = array(
        'login'    => $mv['login'],
        'user_id'  => $uid
    );
}

$placed = array(); // user_id => true

foreach ($nodesByIndex as $idx => $node) {
    $uid   = $node['user_id'];
    $login = $node['login'];

    if (isset($placed[$uid])) continue;

    if ($idx == 1) {
        // root (admin / top leader) – allow even if not purchaser
        $parent_id = 0;
        $leg       = 2;
    } else {
        $parentIdx = floor($idx / 2);
        if (!isset($nodesByIndex[$parentIdx])) {
            // parent not a purchaser (or missing), we'll handle via sponsor later
            continue;
        }
        $pUid = $nodesByIndex[$parentIdx]['user_id'];
        // ensure parent will be placed (since we iterate in idx order, it should)
        $parent_id = $pUid;
        $leg       = ($idx % 2 == 0) ? 1 : 2; // even=left, odd=right
    }

    $amount_qv = get_user_total_qv($login);

    sql("
        INSERT IGNORE INTO binary_tree (user_id, parent_id, leg, amount_qv)
        VALUES (".$uid.", ".$parent_id.", ".$leg.", ".$amount_qv.")
    ");
    if (!mysql_error()) {
        $placed[$uid] = true;
        echo "StageA: Placed #".$uid." (".$login.") idx=".$idx." parent=".$parent_id." leg=".$leg."\\n";
    } else {
        echo "StageA ERROR for #".$uid." (".$login."): ".mysql_error()."<br>";
    }
}

// ----------------- 4. Stage B: attach remaining purchasers via sponsor chain -----------------

foreach ($purchasers as $uid => $u) {
    if (isset($placed[$uid])) continue; // already in tree

    $login   = $u['login'];
    $sponsor = intval($u['sponsor']);
    $child   = intval($u['child']); // preferred side

    // find nearest purchased ancestor to use as anchor
    $anchor_id = 0;
    $seen      = array();
    $cur       = $sponsor;

    while ($cur > 0 && !isset($seen[$cur])) {
        $seen[$cur] = true;
        if (isset($placed[$cur]) || isset($purchasers[$cur])) {
            // we want a purchaser ancestor (or already placed)
            $anchor_id = $cur;
            break;
        }
        if (!isset($usersById[$cur])) break;
        $cur = intval($usersById[$cur]['sponsor']);
    }

    if ($anchor_id == 0) {
        // no purchased ancestor: attach under admin/root (user_id=1) if exists
        $anchor_id = 1;
    }

    // Make sure anchor itself is in tree; if not, attach it to root 0
    $resCheck = sql("SELECT user_id FROM binary_tree WHERE user_id=".$anchor_id." LIMIT 1");
    if (mysql_num_rows($resCheck) == 0) {
        $anchorLogin = isset($usersById[$anchor_id]) ? $usersById[$anchor_id]['login'] : '';
        $anchorQv    = $anchorLogin ? get_user_total_qv($anchorLogin) : 0;
        sql("
          INSERT IGNORE INTO binary_tree (user_id, parent_id, leg, amount_qv)
          VALUES (".$anchor_id.", 0, 2, ".$anchorQv.")
        ");
        $placed[$anchor_id] = true;
        echo "StageB: anchor #".$anchor_id." auto-added as child of root\\n";
    }

    // find slot under anchor
    $preferred_leg = $child ? $child : 0;
    $free_leg      = get_free_leg_for_parent($anchor_id, $preferred_leg);
    if ($free_leg == 0) {
        $slot      = find_first_free_slot_under($anchor_id, $preferred_leg);
        $parent_id = $slot['parent_id'];
        $free_leg  = $slot['leg'];
    } else {
        $parent_id = $anchor_id;
    }

    $amount_qv = get_user_total_qv($login);

    sql("
        INSERT IGNORE INTO binary_tree (user_id, parent_id, leg, amount_qv)
        VALUES (".$uid.", ".$parent_id.", ".$free_leg.", ".$amount_qv.")
    ");
    if (!mysql_error()) {
        $placed[$uid] = true;
        echo "StageB: Placed #".$uid." (".$login.") under #".$parent_id." leg=".$free_leg."\\n";
    } else {
        echo "StageB ERROR for #".$uid." (".$login."): ".mysql_error()."<br>";
    }
}

echo "Rebuild done.\\n";
