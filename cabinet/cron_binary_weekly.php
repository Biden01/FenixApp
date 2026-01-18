<?php
// cron_binary_weekly.php
require_once 'db_connect.php';
require_once 'constants.php';

date_default_timezone_set('Asia/Almaty');

// last week’s ISO YEARWEEK
$resYW = mysql_query("SELECT YEARWEEK(CURDATE(), 1) - 1 AS yw");
$rowYW = mysql_fetch_assoc($resYW);
$lastYearWeek = intval($rowYW['yw']);

$totalqv  = 0;
$totalkzt = 0;

$result = mysql_query("SELECT * FROM users ORDER BY id ASC");
while ($row = mysql_fetch_array($result)) {

    $userId = intval($row['id']);
    $status = intval($row['status']);
    $rang   = intval($row['rang']);

    if ($status <= 0) continue;

    $leftWeek = $rightWeek = $leftCount = $rightCount = 0;

    $resWeek = mysql_query("
        SELECT left_volume, right_volume, left_count, right_count
        FROM binary_weekly_volume
        WHERE user_id = $userId
          AND yearweek = $lastYearWeek
        LIMIT 1
    ");
    if ($resWeek && mysql_num_rows($resWeek) > 0) {
        $w = mysql_fetch_assoc($resWeek);
        $leftWeek  = floatval($w['left_volume']);
        $rightWeek = floatval($w['right_volume']);
    }

    $left  = $leftWeek  + floatval($row['leftsum']);
    $right = $rightWeek + floatval($row['rightsum']);

    if ($left <= 0 && $right <= 0) continue;

    $pairQv = min($left, $right);
    $rawKzt = $pairQv * $rates[$status];
    $limit  = $limits[$rang][$status];

    $kzt = ($rawKzt < $limit) ? $rawKzt : $limit;

    if ($left <= $right) {
        $newLeftSum  = 0;
        $newRightSum = $right - $left;

        mysql_query("
            INSERT INTO binarybonus (user_id, leftsum, rightsum, totalsum, totalkzt, post_date)
            VALUES ($userId, 0, $newRightSum, $left, $kzt, '".date("Y-m-d")."')
        ");

        mysql_query("
            UPDATE users
            SET binarybonus = binarybonus + $kzt,
                totalbonus  = totalbonus  + ($kzt * 0.9),
                deposit     = deposit     + ($kzt * 0.1),
                leftsum     = 0,
                rightsum    = $newRightSum,
                totalsum    = totalsum + $left
            WHERE id = $userId and type = 1
        ");
    } else {
        $newLeftSum  = $left - $right;
        $newRightSum = 0;

        mysql_query("
            INSERT INTO binarybonus (user_id, leftsum, rightsum, totalsum, totalkzt, post_date)
            VALUES ($userId, $newLeftSum, 0, $right, $kzt, '".date("Y-m-d")."')
        ");

        mysql_query("
            UPDATE users
            SET binarybonus = binarybonus + $kzt,
                totalbonus  = totalbonus  + ($kzt * 0.9),
                deposit     = deposit     + ($kzt * 0.1),
                leftsum     = $newLeftSum,
                rightsum    = 0,
                totalsum    = totalsum + $right
            WHERE id = $userId and type = 1
        ");
    }

    // avoid double-paying same week
    mysql_query("
        UPDATE binary_weekly_volume
        SET left_volume = 0, right_volume = 0, left_count = 0, right_count = 0
        WHERE user_id = $userId
          AND yearweek = $lastYearWeek
    ");

    $totalqv  += $pairQv;
    $totalkzt += $kzt;

    echo $userId.' - '.$pairQv.' QV - '.$kzt."<br>";
}

echo "TOTAL QV: $totalqv<br>TOTAL KZT: $totalkzt";
?>
