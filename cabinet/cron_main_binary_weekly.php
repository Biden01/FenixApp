<?php
include("db_connect.php");
date_default_timezone_set('Asia/Aqtau');

/** SAME ARRAYS AS BEFORE **/
$limits = array();
$limits[] = array(0, 12.5, 20, 22.5, 30);
$limits[] = array(0, 25, 30, 45, 60);
$limits[] = array(0, 37.5, 50, 75, 125);
$limits[] = array(0, 50, 75, 100, 250);
$limits[] = array(0, 75, 100, 150, 500);
$limits[] = array(0, 100, 125, 200, 875);
$limits[] = array(0, 125, 150, 250, 1000);
$limits[] = array(0, 150, 175, 375, 2250);
$limits[] = array(0, 175, 200, 500, 3000);
$limits[] = array(0, 200, 250, 750, 3750);
$limits[] = array(0, 250, 500, 1250, 4500);
$limits[] = array(0, 500, 1250, 2500, 5000);
$limits[] = array(0, 1000, 2500, 5000, 10000);

$rates = [0, 0.05, 0.08, 0.09, 0.12, 0.12, 0.12, 0, 0, 0, 0, 0, 0, 0];
// statuses: ['Partner', 'Client', 'Start', 'Business', 'VIP']
//    => status index 1..4
// rangs: 0..11

function get_last_week_monday() {
    $today = time();
    $dow = date('N', $today); // 1 = Mon .. 7 = Sun
    $thisMonday = strtotime('-'.($dow-1).' days', $today);
    $lastMonday = strtotime('-7 days', $thisMonday);
    return date('Y-m-d', $lastMonday);
}

$last_week_monday = get_last_week_monday();

$totalqv = 0;
$totalkzt = 0;

$result = mysql_query("SELECT * FROM users ORDER BY id ASC");
while ($row = mysql_fetch_array($result)) {
    $user_id = intval($row['id']);
    $status_idx = intval($row['status']); // 1..4
    $rang_idx   = intval($row['rang']);   // 0..11

    // if user has no active package, skip
    if ($status_idx <= 0 || !isset($rates[$status_idx])) {
        continue;
    }

    // ---- get last week's volume per leg from binary_weekly_volume ----
    $left_week  = 0;
    $right_week = 0;

    $resv = mysql_query("SELECT leg, volume_qv 
                         FROM binary_weekly_volume
                         WHERE user_id=".$user_id."
                           AND week_start_date='".$last_week_monday."'");
    if ($resv && mysql_num_rows($resv) > 0) {
        while ($v = mysql_fetch_assoc($resv)) {
            if ($v['leg'] == 'L') $left_week  = intval($v['volume_qv']);
            if ($v['leg'] == 'R') $right_week = intval($v['volume_qv']);
        }
    }

    // add carry from previous weeks (users.leftsum / rightsum)
    $left  = $left_week  + $row['leftsum'];
    $right = $right_week + $row['rightsum'];

    if ($left == 0 && $right == 0) {
        // nothing to pay
        continue;
    }

    // ---- RAW BINARY BONUS ----
    $matched_qv    = min($left, $right);                 // QV on small leg
    $rate_for_user = $rates[$status_idx];               // per original script
    $raw_bonus     = $matched_qv * $rate_for_user;      // before limit

    // ---- LIMIT BASED ON RANK & STATUS ----
    $max_bonus = 0;
    if (isset($limits[$rang_idx]) && isset($limits[$rang_idx][$status_idx])) {
        $max_bonus = $limits[$rang_idx][$status_idx];
    } else {
        // if limit is missing for some reason, fallback to raw (or 0 if you prefer)
        $max_bonus = $raw_bonus;
    }

    // final weekly bonus (capped)
    $kzt = min($raw_bonus, $max_bonus);

    // ---- carry calculation ----
    if ($left <= $right) {
        $left_carry  = 0;
        $right_carry = $right - $left;
        $paid_side   = $left;  // matched QV
    } else {
        $left_carry  = $left - $right;
        $right_carry = 0;
        $paid_side   = $right;
    }

    // ---- insert into binarybonus ----
    mysql_query("INSERT INTO binarybonus
        (user_id, leftsum, rightsum, totalsum, totalkzt, post_date)
        VALUES (
            ".$user_id.",
            ".$left_carry.",
            ".$right_carry.",
            ".$paid_side.",
            ".$kzt.",
            '".date("Y-m-d")."'
        )");

    // ---- update users ----
    mysql_query("UPDATE users SET
                    binarybonus = binarybonus + ".$kzt.",
                    totalbonus  = totalbonus + ".($kzt * 0.9).",
                    deposit     = deposit + ".($kzt * 0.1).",
                    leftsum     = ".$left_carry.",
                    rightsum    = ".$right_carry.",
                    totalsum    = totalsum + ".$paid_side."
                 WHERE id = ".$user_id);

    echo $user_id
        ." | small_leg_qv=".$matched_qv
        ." | raw_bonus=".$raw_bonus
        ." | cap=".$max_bonus
        ." | paid=".$kzt
        ."<br>\n";

    $totalqv  += $matched_qv;
    $totalkzt += $kzt;
}

echo "<br>Total matched QV: ".$totalqv;
echo "<br>Total binary paid: ".$totalkzt;
