<?php
// rebuild_user_leg_stats.php
//
// Run once from CLI to rebuild user_leg_stats based on:
// users, matrix_0, m_transfer
//
// php rebuild_user_leg_stats.php

// ---- DB CONNECT ----
$DB_HOST = 'localhost:3306';
$DB_USER = 'abisorga_main';
$DB_PASS = 'Qini37@34';
$DB_NAME = 'abisorga_fenixcom_st'; // change if needed

// set true ONLY when you are sure and want to really update users.rang
$APPLY_RANK_CHANGES = false; 

// your rank thresholds (from your code)
$milestone   = [0, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneRef= [0, 100, 200, 400, 800, 1000, 2000, 4000, 8000, 16000, 32000, 64000];

// personal invite count requirements (follow your current PHP logic)
// Manager: 2+2; all higher: 6+6
$personalReqLeft  = [0, 2, 6, 6, 6, 6, 6, 6, 6, 6, 6, 6];
$personalReqRight = [0, 2, 6, 6, 6, 6, 6, 6, 6, 6, 6, 6];

/*********** DB CONNECT ***********/
$link = mysql_connect($DB_HOST, $DB_USER, $DB_PASS);
if (!$link) {
    die("DB connect error: " . mysql_error() . "\n");
}
mysql_select_db($DB_NAME, $link);
mysql_query("SET NAMES utf8");

echo "Connected to $DB_NAME\n";

/*********** SAFETY: TRUNCATE TARGET TABLES ***********/
if (!mysql_query("TRUNCATE TABLE user_leg_stats")) {
    die("Error truncating user_leg_stats: " . mysql_error() . "\n");
}
echo "Truncated user_leg_stats\n";

if (!mysql_query("TRUNCATE TABLE user_rank_history")) {
    die("Error truncating user_rank_history: " . mysql_error() . "\n");
}
echo "Truncated user_rank_history\n";

/*********** LOAD USERS ***********/
$users = [];       // [id] => ['login'=>..., 'sponsor'=>..., 'rang'=>..., 'rang_time'=>...]
$loginToId = [];   // [login] => id

$res = mysql_query("SELECT id, login, sponsor, rang, rang_time FROM users");
if (!$res) die("Error selecting users: " . mysql_error() . "\n");

while ($row = mysql_fetch_assoc($res)) {
    $id   = intval($row['id']);
    $users[$id] = [
        'login'     => $row['login'],
        'sponsor'   => intval($row['sponsor']),
        'rang'      => intval($row['rang']),
        'rang_time' => $row['rang_time'],
    ];
    $loginToId[$row['login']] = $id;
}
mysql_free_result($res);

echo "Loaded ".count($users)." users\n";

/*********** LOAD BINARY TREE FROM matrix_0 ***********/
// children[parent_id]['L'] = [child_ids ...]
// children[parent_id]['R'] = [child_ids ...]
$children = [];

$res = mysql_query("SELECT login, sponsor, type FROM matrix_0");
if (!$res) die("Error selecting matrix_0: " . mysql_error() . "\n");

while ($row = mysql_fetch_assoc($res)) {
    $login   = $row['login'];
    $parent  = intval($row['sponsor']); // users.id of parent
    $type    = intval($row['type']);    // 1=left, 2=right

    if (!isset($loginToId[$login])) {
        // user might not exist in this dump; skip
        continue;
    }
    $uid = $loginToId[$login];
    $leg = ($type == 1) ? 'L' : 'R';

    if (!isset($children[$parent])) {
        $children[$parent] = ['L' => [], 'R' => []];
    }
    $children[$parent][$leg][] = $uid;
}
mysql_free_result($res);

echo "Built children map for ".count($children)." parents\n";

/*********** LOAD TRANSACTIONS (m_transfer) ***********/
// We need:
//  - total volume per user (lifetime)
//  - ordered list of (time, line) per user for since-rank sums
//  - last purchase per user
$selfVolume   = [];  // [user_id] => sum(line)
$userTx       = [];  // [user_id] => [ [time, line], ... ] sorted by time
$lastPurchase = [];  // [user_id] => latest sent_time

$res = mysql_query("SELECT user_id, `line`, sent_time 
                    FROM m_transfer
                    ORDER BY user_id ASC, sent_time ASC");
if (!$res) die("Error selecting m_transfer: " . mysql_error() . "\n");

$txCount = 0;
while ($row = mysql_fetch_assoc($res)) {
    $uid  = intval($row['user_id']);
    $line = intval($row['line']);
    $time = $row['sent_time'];

    if (!isset($selfVolume[$uid])) $selfVolume[$uid] = 0;
    $selfVolume[$uid] += $line;

    if (!isset($userTx[$uid])) $userTx[$uid] = [];
    $userTx[$uid][] = ['time' => $time, 'line' => $line];

    if (!isset($lastPurchase[$uid]) || $time > $lastPurchase[$uid]) {
        $lastPurchase[$uid] = $time;
    }

    $txCount++;
}
mysql_free_result($res);

echo "Loaded $txCount transactions for ".count($selfVolume)." buyers\n";

/*********** HELPER: sum volume for a user since baseline ***********/
function sum_volume_since_baseline($uid, $baseline, $userTx) {
    if (!isset($userTx[$uid])) return 0;
    $total = 0;
    $tsBaseline = strtotime($baseline);
    foreach ($userTx[$uid] as $tx) {
        if (strtotime($tx['time']) >= $tsBaseline) {
            $total += intval($tx['line']);
        }
    }
    return $total;
}

/*********** HELPER: BFS down one leg ***********/
// Returns array with full and since-rank stats for (user_id, leg)
function compute_leg_stats_for_user($userId, $leg, $children, $users, $selfVolume, $userTx, $lastPurchase) {
    $userId = intval($userId);

    if (!isset($children[$userId])) {
        return [
            'total_all'        => 0,
            'inv_all'          => 0,
            'inv_cnt_all'      => 0,
            'total_since'      => 0,
            'inv_since'        => 0,
            'inv_cnt_since'    => 0,
            'last_purchase'    => null,
        ];
    }

    $roots = isset($children[$userId][$leg]) ? $children[$userId][$leg] : [];
    if (empty($roots)) {
        return [
            'total_all'        => 0,
            'inv_all'          => 0,
            'inv_cnt_all'      => 0,
            'total_since'      => 0,
            'inv_since'        => 0,
            'inv_cnt_since'    => 0,
            'last_purchase'    => null,
        ];
    }

    // baseline date for since-rank, per your original logic
    $rang = isset($users[$userId]['rang']) ? intval($users[$userId]['rang']) : 0;
    if ($rang < 2 || empty($users[$userId]['rang_time']) || $users[$userId]['rang_time'] == '0000-00-00 00:00:00') {
        $baseline = '2024-01-01 00:00:00';
    } else {
        $baseline = $users[$userId]['rang_time'];
    }

    $queue = $roots;
    $seen  = [];
    foreach ($queue as $uid) {
        $seen[$uid] = true;
    }

    $total_all     = 0;
    $inv_all       = 0;
    $inv_cnt_all   = 0;
    $total_since   = 0;
    $inv_since     = 0;
    $inv_cnt_since = 0;
    $leg_last_pur  = null;

    $baseline_ts = strtotime($baseline);

    while (!empty($queue)) {
        $nid = array_shift($queue);

        // 1) lifetime volume
        $vol_all = isset($selfVolume[$nid]) ? intval($selfVolume[$nid]) : 0;
        $total_all += $vol_all;

        // 2) since-rank volume
        $vol_since = sum_volume_since_baseline($nid, $baseline, $userTx);
        $total_since += $vol_since;

        // 3) invitee checks (direct referrals)
        $is_direct_invitee = (isset($users[$nid]) && intval($users[$nid]['sponsor']) === $userId);
        if ($is_direct_invitee) {
            // lifetime invitee volume & distinct count
            $inv_all += $vol_all;
            if ($vol_all > 0) {
                $inv_cnt_all += 1;
            }

            // since-rank invitee volume & distinct count
            if ($vol_since > 0) {
                $inv_since     += $vol_since;
                $inv_cnt_since += 1;
            }
        }

        // 4) last purchase in this subtree
        if (isset($lastPurchase[$nid]) && $lastPurchase[$nid] !== null) {
            if ($leg_last_pur === null || $lastPurchase[$nid] > $leg_last_pur) {
                $leg_last_pur = $lastPurchase[$nid];
            }
        }

        // 5) children
        if (isset($children[$nid])) {
            foreach (['L','R'] as $lg) {
                foreach ($children[$nid][$lg] as $childId) {
                    if (!isset($seen[$childId])) {
                        $seen[$childId] = true;
                        $queue[] = $childId;
                    }
                }
            }
        }
    }

    return [
        'total_all'        => $total_all,
        'inv_all'          => $inv_all,
        'inv_cnt_all'      => $inv_cnt_all,
        'total_since'      => $total_since,
        'inv_since'        => $inv_since,
        'inv_cnt_since'    => $inv_cnt_since,
        'last_purchase'    => $leg_last_pur,
    ];
}

/*********** 1st PASS: REBUILD user_leg_stats ***********/
$totalUsers = count($users);
$processed  = 0;

foreach ($users as $uid => $uinfo) {
    $processed++;
    if ($processed % 100 == 0) {
        echo "[STATS] Processed $processed / $totalUsers users...\n";
    }

    // LEFT leg
    $L = compute_leg_stats_for_user($uid, 'L', $children, $users, $selfVolume, $userTx, $lastPurchase);
    // RIGHT leg
    $R = compute_leg_stats_for_user($uid, 'R', $children, $users, $selfVolume, $userTx, $lastPurchase);

    // LEFT SQL
    $L_lp = $L['last_purchase'] ? "'".$L['last_purchase']."'" : "NULL";
    $sqlL = "
      INSERT INTO user_leg_stats
        (user_id, leg,
         total_volume_qv_all,
         invitee_volume_qv_all,
         invitee_count_all,
         total_volume_qv_since_rank,
         invitee_volume_qv_since_rank,
         invitee_count_since_rank,
         last_purchase_at)
      VALUES (
         ".$uid.",
         'L',
         ".$L['total_all'].",
         ".$L['inv_all'].",
         ".$L['inv_cnt_all'].",
         ".$L['total_since'].",
         ".$L['inv_since'].",
         ".$L['inv_cnt_since'].",
         ".$L_lp."
      )";
    if (!mysql_query($sqlL)) {
        echo "Error inserting LEFT stats for user $uid: ".mysql_error()."\n";
        exit(1);
    }

    // RIGHT SQL
    $R_lp = $R['last_purchase'] ? "'".$R['last_purchase']."'" : "NULL";
    $sqlR = "
      INSERT INTO user_leg_stats
        (user_id, leg,
         total_volume_qv_all,
         invitee_volume_qv_all,
         invitee_count_all,
         total_volume_qv_since_rank,
         invitee_volume_qv_since_rank,
         invitee_count_since_rank,
         last_purchase_at)
      VALUES (
         ".$uid.",
         'R',
         ".$R['total_all'].",
         ".$R['inv_all'].",
         ".$R['inv_cnt_all'].",
         ".$R['total_since'].",
         ".$R['inv_since'].",
         ".$R['inv_cnt_since'].",
         ".$R_lp."
      )";
    if (!mysql_query($sqlR)) {
        echo "Error inserting RIGHT stats for user $uid: ".mysql_error()."\n";
        exit(1);
    }
}

echo "Finished rebuilding user_leg_stats for $totalUsers users.\n";

/*********** HELPER: compute rank from leg stats ***********/
function compute_rank_from_stats($uid, $userRow, $milestone, $milestoneRef, $personalReqLeft, $personalReqRight) {
    // load leg rows from user_leg_stats
    $uid = intval($uid);
    $res = mysql_query("SELECT leg,
                               total_volume_qv_all,
                               invitee_volume_qv_since_rank,
                               invitee_count_all
                        FROM user_leg_stats
                        WHERE user_id=".$uid);
    $left_all = $right_all = 0;
    $left_ref = $right_ref = 0;
    $left_cnt = $right_cnt = 0;

    if ($res && mysql_num_rows($res) > 0) {
        while ($r = mysql_fetch_assoc($res)) {
            if ($r['leg'] == 'L') {
                $left_all = intval($r['total_volume_qv_all']);
                $left_ref = intval($r['invitee_volume_qv_since_rank']);
                $left_cnt = intval($r['invitee_count_all']);
            } else if ($r['leg'] == 'R') {
                $right_all = intval($r['total_volume_qv_all']);
                $right_ref = intval($r['invitee_volume_qv_since_rank']);
                $right_cnt = intval($r['invitee_count_all']);
            }
        }
    }

    $best = 0;
    for ($i = 1; $i <= 11; $i++) {
        // team volume lifetime
        if ($left_all  < $milestone[$i]) continue;
        if ($right_all < $milestone[$i]) continue;

        // invitee volume since-rank
        if ($left_ref  < $milestoneRef[$i]) continue;
        if ($right_ref < $milestoneRef[$i]) continue;

        // personal invite counts lifetime
        $needL = $personalReqLeft[$i];
        $needR = $personalReqRight[$i];
        if ($needL > 0 || $needR > 0) {
            if ($left_cnt  < $needL) continue;
            if ($right_cnt < $needR) continue;
        }

        $best = $i;
    }

    return $best;
}

/*********** 2nd PASS: COMPUTE RANKS & FILL user_rank_history ***********/
$updated = 0;
$processed = 0;
foreach ($users as $uid => $uinfo) {
    $processed++;
    if ($processed % 100 == 0) {
        echo "[RANKS] Processed $processed / $totalUsers users...\n";
    }

    $oldRank = intval($uinfo['rang']);
    $calcRank = compute_rank_from_stats($uid, $uinfo, $milestone, $milestoneRef, $personalReqLeft, $personalReqRight);

    // We never force downgrade here: final rank = max(old, calc)
    $finalRank = max($oldRank, $calcRank);

    // record history
    $reason = "full-rebuild from user_leg_stats (calc=".$calcRank.", old=".$oldRank.")";
    $now    = date('Y-m-d H:i:s');
    $sqlH   = "INSERT INTO user_rank_history (user_id, old_rank, new_rank, reason, changed_at)
               VALUES (".$uid.", ".$oldRank.", ".$finalRank.", '".mysql_real_escape_string($reason)."', '".$now."')";
    if (!mysql_query($sqlH)) {
        echo "Error inserting history for user $uid: ".mysql_error()."\n";
        exit(1);
    }

    if ($APPLY_RANK_CHANGES && $finalRank > $oldRank) {
        // Update users.rang (we do NOT touch akka/premiya here to avoid double pay)
        $sqlU = "UPDATE users SET rang=".$finalRank." WHERE id=".$uid;
        if (!mysql_query($sqlU)) {
            echo "Error updating rank for user $uid: ".mysql_error()."\n";
            exit(1);
        }

        // Optionally also append into old 'rangs' table for audit
        $sqlRang = "INSERT INTO rangs (login, rang, post_time)
                    VALUES ('".mysql_real_escape_string($uinfo['login'])."', ".$finalRank.", '".$now."')";
        @mysql_query($sqlRang); // best-effort, ignore errors

        $updated++;
    }
}

echo "Rank computation finished. Users processed: $totalUsers\n";
echo "Rank changes that would be applied (if APPLY_RANK_CHANGES=true): $updated\n";

if (!$APPLY_RANK_CHANGES) {
    echo "NOTE: ranks were NOT changed (APPLY_RANK_CHANGES is false). Check user_rank_history first.\n";
} else {
    echo "Ranks updated in users.rang for $updated users.\n";
}
