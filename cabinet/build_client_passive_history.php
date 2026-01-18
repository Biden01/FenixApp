<?php
include("db_connect.php");
date_default_timezone_set('Asia/Almaty');
set_time_limit(0);

function q($sql) {
    $res = mysql_query($sql);
    if (!$res) die("SQL error: ".mysql_error()."\nIN: ".$sql);
    return $res;
}

function passive_qv_by_plan_month($plan_id, $month_no) {
    $map = [
        1 => [20, 30, 50],
        2 => [30, 60, 100],
        3 => [50, 100, 150],
        4 => [60, 130, 200],
    ];
    $plan_id = (int)$plan_id;
    $month_no = (int)$month_no;
    if (!isset($map[$plan_id])) return 0;
    if ($month_no <= 1) return $map[$plan_id][0];
    if ($month_no == 2) return $map[$plan_id][1];
    return $map[$plan_id][2];
}

/**
 * Add N months to a date keeping "anniversary day":
 * If day doesn't exist (e.g., 31st in Feb), use last day of that month.
 */
function add_months_keep_day(DateTime $start, $monthsToAdd) {
    $monthsToAdd = (int)$monthsToAdd;
    $day = (int)$start->format('d');

    $tmp = clone $start;
    $tmp->modify("first day of this month");
    $tmp->modify("+{$monthsToAdd} month");

    $lastDay = (int)$tmp->format('t');
    $finalDay = ($day > $lastDay) ? $lastDay : $day;

    $tmp->setDate((int)$tmp->format('Y'), (int)$tmp->format('m'), $finalDay);

    // keep time from original
    $tmp->setTime((int)$start->format('H'), (int)$start->format('i'), (int)$start->format('s'));

    return $tmp;
}

$today = new DateTime(); // now

// OPTIONAL: If you want to rebuild from scratch:
q("TRUNCATE TABLE client_passive_bonus");

// 1) Get all CLIENTS (adjust this condition if your users.type is numeric)
$resClients = q("SELECT id FROM users WHERE type=0");

$clientIds = [];
while ($r = mysql_fetch_assoc($resClients)) {
    $clientIds[] = (int)$r['id'];
}

echo "Clients found: ".count($clientIds)."<br>\n";
flush();

$totalInserted = 0;
$totalSegments = 0;

foreach ($clientIds as $user_id) {

    // 2) Find purchase events for this client (plan purchases)
    // We assume status=plan_id and line>0 means a plan purchase volume record.
    $resPurch = q("
        SELECT status AS plan_id, sent_time
        FROM m_transfer
        WHERE user_id = ".$user_id."
          AND status BETWEEN 1 AND 4
          AND line > 0
        ORDER BY sent_time ASC, id ASC
    ");

    $purchases = [];
    while ($p = mysql_fetch_assoc($resPurch)) {
        $purchases[] = [
            'plan_id' => (int)$p['plan_id'],
            'time'    => $p['sent_time'],
        ];
    }

    if (count($purchases) == 0) {
        continue; // no purchase history -> no passive history
    }

    // 3) Build segments: each purchase defines a passive schedule until next purchase (or today)
    for ($i = 0; $i < count($purchases); $i++) {
        $plan_id = $purchases[$i]['plan_id'];
        $startTime = new DateTime($purchases[$i]['time']);

        $endTime = null;
        if ($i + 1 < count($purchases)) {
            $endTime = new DateTime($purchases[$i + 1]['time']); // next purchase stops previous schedule
        } else {
            $endTime = $today; // last segment runs until today
        }

        // We pay monthly starting 1 month AFTER purchase date (first anniversary)
        // month_no=1 corresponds to +1 month.
        $monthNo = 1;

        while (true) {
            $payAt = add_months_keep_day($startTime, $monthNo);

            // stop if payAt >= endTime (next purchase happened before this month)
            if ($payAt >= $endTime) {
                break;
            }

            // stop if payAt is in the future
            if ($payAt > $today) {
                break;
            }

            $qv = passive_qv_by_plan_month($plan_id, $monthNo);
            if ($qv > 0) {
                // insert history only (NO user updates)
                $sql = "
                    INSERT INTO client_passive_bonus (user_id, plan_id, month_no, qv, paid_at)
                    VALUES (".$user_id.", ".$plan_id.", ".$monthNo.", ".$qv.", '".$payAt->format('Y-m-d H:i:s')."')
                ";
                $ok = mysql_query($sql);
                if (!$ok) {
                    // If you added UNIQUE constraint, duplicates can throw error unless you use INSERT IGNORE.
                    // If you want safer reruns, change to INSERT IGNORE.
                    die("Insert error: ".mysql_error()."\nIN: ".$sql);
                }
                $totalInserted++;
            }

            $monthNo++;
            if ($monthNo > 240) { // safety: 20 years max
                break;
            }
        }

        $totalSegments++;
    }

    if ($user_id % 200 == 0) {
        echo "Processed user_id ".$user_id.", totalInserted=".$totalInserted."<br>\n";
        flush();
    }
}

echo "Segments processed: ".$totalSegments."<br>\n";
echo "Rows inserted into client_passive_history: ".$totalInserted."<br>\n";
echo "DONE\n";

?>