<?php
include("db_connect.php");
date_default_timezone_set('Asia/Aqtau');

// Plan schedule
$client_passive = [
    1 => [1 => 20, 2 => 35, 'other' => 55],
    2 => [1 => 35, 2 => 65, 'other' => 115],
    3 => [1 => 55, 2 => 115, 'other' => 155],
    4 => [1 => 65, 2 => 135, 'other' => 220],
];

$client_passive_new = [10, 20, 50, 100];

function full_months_between(DateTime $start, DateTime $now) {
    $diff = $start->diff($now);
    $months = $diff->y * 12 + $diff->m;
    if ($now->format('d') < $start->format('d')) {
        $months--;
    }
    return max(0, $months);
}

$now       = new DateTime();
$todayDay  = $now->format('j');          // 1..31
$todayY    = $now->format('Y');
$todayM    = $now->format('m');
$nowString = $now->format('Y-m-d H:i:s');

// 1) Select all clients whose plan started on *this* day-of-month
$res = mysql_query("
    SELECT id, login, type, status, paid_time
    FROM users
    WHERE type = 0                  -- Client
      AND status BETWEEN 1 AND 4   -- have a plan
      AND paid_time IS NOT NULL
      AND DAY(paid_time) = ".$todayDay."
      AND paid_time <= CURDATE()
");

while ($u = mysql_fetch_assoc($res)) {
    $user_id   = intval($u['id']);
    $login     = $u['login'];
    $plan_id   = intval($u['status']);
    $paid_time = $u['paid_time'];

    if (!isset($client_passive[$plan_id])) {
        continue; // unknown plan
    }

    $start = new DateTime($paid_time);
    $monthsElapsed = full_months_between($start, $now);  // full months since purchase

    // monthsElapsed = 1 -> first month
    // monthsElapsed = 2 -> second month
    // monthsElapsed >= 3 -> other months

    if ($monthsElapsed <= 0) {
        // not even first full month yet
        continue;
    }

    $monthNo = $monthsElapsed;  // 1, 2, 3,...

    // 2) Check if we already paid this client for *this calendar month*
    $resPaidThisMonth = mysql_query("
        SELECT COUNT(*) AS cnt
        FROM client_passive_bonus
        WHERE user_id = ".$user_id."
          AND plan_id = ".$plan_id."
          AND YEAR(paid_at) = ".$todayY."
          AND MONTH(paid_at) = ".$todayM."
    ");
    $rowPaid   = mysql_fetch_assoc($resPaidThisMonth);
    $alreadyThisMonth = intval($rowPaid['cnt']);

    if ($alreadyThisMonth > 0) {
        // already got passive for this month; skip
        continue;
    }

    // 3) Determine QV based on month number
	if ($paid_time > '2026-01-07 00:00:00') {
	    $qv = $client_passive_new[$plan_id];
	}
	else {
    if ($monthNo == 1) {
        $qv = $client_passive[$plan_id][1];
    } elseif ($monthNo == 2) {
        $qv = $client_passive[$plan_id][2];
    } else {
        $qv = $client_passive[$plan_id]['other'];
    }
	}

    // 4) Log passive bonus
    /*mysql_query("
        INSERT INTO client_passive_bonus (user_id, plan_id, month_no, qv, paid_at)
        VALUES (".$user_id.", ".$plan_id.", ".$monthNo.", ".$qv.", '".$nowString."')
    ");

    // 2) Propagate QV into total bonus
			mysql_query("
				UPDATE users
				SET totalbonus = totalbonus + ".$qv.", cashback = cashback + ".$qv."
				WHERE id = ".$user_id."
			");*/

    echo "Paid passive to user ".$user_id." (plan ".$plan_id.", month ".$monthNo.", QV=".$qv.")<br>\n";
}

echo "Done client passive daily cron for day ".$todayDay.".\n";
