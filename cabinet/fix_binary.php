<?php
die();
// rebuild_binary_weekly_volume_one_week.php
//
// Recomputes binary_weekly_volume ONLY for the current ISO week,
// using binary_tree + m_transfer.
//
// For each user and leg, it inserts one row:
//   week_start_date = Monday this week
//   leg = 'L' or 'R'
//   volume_qv = sum of descendant QV in that leg for this week
//   carry_qv, paid_volume_qv, bonus_amount = 0
//
// Older weeks remain unchanged.

include "db_connect.php";
date_default_timezone_set('Asia/Almaty');
set_time_limit(0);

function q($sql) {
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$sql."\n");
    }
    return $res;
}

// ------------------------------------------------------------
// 1) Determine THIS week range
// ------------------------------------------------------------

// Monday of this ISO week
$today      = date('Y-m-d');
$ts         = strtotime($today);
$weekStart  = date('Y-m-d', strtotime('monday this week', $ts));
$weekEnd    = date('Y-m-d', strtotime($weekStart.' +7 days')); // [weekStart, weekEnd)

echo "Rebuilding binary_weekly_volume for week_start_date = {$weekStart} (until {$weekEnd})<br>\n";

// ------------------------------------------------------------
// 2) Load binary_tree into memory
// ------------------------------------------------------------

$parentMap = [];  // user_id => parent_id
$legMap    = [];  // user_id => leg (1=left, 2=right)

$resTree = q("SELECT user_id, parent_id, leg FROM binary_tree");
while ($r = mysql_fetch_assoc($resTree)) {
    $uid             = (int)$r['user_id'];
    $parentMap[$uid] = (int)$r['parent_id'];
    $legMap[$uid]    = (int)$r['leg'];   // root may be 0
}

echo "Loaded ".count($parentMap)." nodes from binary_tree<br>\n";

// ------------------------------------------------------------
// 3) Aggregate volumes for this week only
// ------------------------------------------------------------
//
// $volumes[user_id]['L'] or ['R'] = total QV this week on that leg

$volumes = [];

// If you want ONLY purchases, add: AND product='покупка'
$sqlTrans = "
    SELECT user_id, line, sent_time
    FROM m_transfer
    WHERE user_id IS NOT NULL
      AND user_id > 1
      AND line > 0
      AND sent_time >= '".$weekStart." 00:00:00'
      AND sent_time <  '".$weekEnd." 00:00:00'
    ORDER BY sent_time ASC, id ASC
";

$resT = q($sqlTrans);
$cnt  = 0;

while ($t = mysql_fetch_assoc($resT)) {
    $cnt++;
    if ($cnt % 5000 == 0) {
        echo "Processed ".$cnt." transactions...<br>\n";
        flush();
    }

    $buyer_id = (int)$t['user_id'];
    $qv       = (float)$t['line'];

    if ($qv <= 0 || $buyer_id <= 0) continue;

    // Propagate up to all ancestors (descendant-only volume)
    $current = $buyer_id;

    while (isset($parentMap[$current]) && $parentMap[$current] > 0) {
        $parent = $parentMap[$current];
        $legInt = isset($legMap[$current]) ? (int)$legMap[$current] : 0;

        $leg = ($legInt == 1 ? 'L' : ($legInt == 2 ? 'R' : null));
        if ($leg === null) {
            // root or unknown leg, skip this step
            $current = $parent;
            continue;
        }

        if (!isset($volumes[$parent])) {
            $volumes[$parent] = ['L' => 0, 'R' => 0];
        }

        $volumes[$parent][$leg] += $qv;

        $current = $parent;
    }
}

echo "Finished scan. Transactions in this week: ".$cnt."<br>\n";

// ------------------------------------------------------------
// 4) Persist this week into binary_weekly_volume
// ------------------------------------------------------------

// Delete existing rows for this week to avoid duplicates
q("DELETE FROM binary_weekly_volume WHERE week_start_date = '".$weekStart."'");

$inserted = 0;

foreach ($volumes as $uid => $legs) {
    $uid = (int)$uid;
    if ($uid <= 1) continue;

    foreach (['L','R'] as $leg) {
        $vol = isset($legs[$leg]) ? (float)$legs[$leg] : 0.0;
        if ($vol <= 0) continue;

        // volume_qv is BIGINT UNSIGNED, QV are typically integers; we round
        $volInt = (int)round($vol);

        $sql = sprintf("
            INSERT INTO binary_weekly_volume
                (user_id, week_start_date, leg, volume_qv, carry_qv, paid_volume_qv, bonus_amount, created_at, updated_at)
            VALUES
                (%d, '%s', '%s', %d, 0, 0, 0.00, NOW(), NOW())
        ",
            $uid,
            mysql_real_escape_string($weekStart),
            mysql_real_escape_string($leg),
            $volInt
        );

        q($sql);
        $inserted++;
    }
}

echo "Inserted/updated ".$inserted." rows into binary_weekly_volume for week_start_date ".$weekStart."<br>\n";
echo "Done.\n";
?>