<?php
// rebuild_ranks_iterative.php
include "db_connect.php";
date_default_timezone_set('Asia/Almaty');
set_time_limit(0);

// ---------- CONFIG ----------
$milestone    = [0, 900, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneRef = [0,   0,  100,  200,   400,   800,  1000,  2000,   4000,    8000,   16000,   32000,   64000];
$MAX_RANK = 12;

function q($sql) {
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$sql."\n");
    }
    return $res;
}

// ---------- LOAD STRUCTURE ----------
$parent = [];
$legOf  = [];
$res = q("SELECT user_id, parent_id, leg FROM binary_tree");
while ($r = mysql_fetch_assoc($res)) {
    $uid = (int)$r['user_id'];
    $parent[$uid] = (int)$r['parent_id'];
    $legOf[$uid]  = (int)$r['leg'];
}

$usersByLogin = [];
$sponsorOf    = [];
$res = q("SELECT id, login, sponsor FROM users");
while ($u = mysql_fetch_assoc($res)) {
    $uid = (int)$u['id'];
    $usersByLogin[$u['login']] = $uid;
    $sponsorOf[$uid] = (int)$u['sponsor'];
}

// ---------- RESET RANKS / HISTORY / STATE TABLES ----------
//q("UPDATE users SET rang = 0, rang_time = '1970-01-01 00:00:00'");
q("TRUNCATE TABLE rangs_new");
q("TRUNCATE TABLE user_rank_progress");
q("TRUNCATE TABLE user_rank_invitees");

// ---------- IN-MEMORY STATE ----------
$rank        = [];
$rankTime    = [];
$leftTotal   = [];
$rightTotal  = [];
$leftRefQv   = [];
$rightRefQv  = [];
$leftRefCnt  = [];
$rightRefCnt = [];
$leftInvTotal  = [];
$rightInvTotal = [];

// and seen invitees
$refSeenLeft  = [];
$refSeenRight = [];

foreach ($parent as $uid => $p) {
    $rank[$uid]        = 0;
    $rankTime[$uid]    = '1970-01-01 00:00:00';
    $leftTotal[$uid]   = 0.0;
    $rightTotal[$uid]  = 0.0;
    $leftRefQv[$uid]   = 0.0;
    $rightRefQv[$uid]  = 0.0;
    $leftRefCnt[$uid]  = 0;
    $rightRefCnt[$uid] = 0;
    $leftInvTotal[$uid]  = 0.0;
    $rightInvTotal[$uid] = 0.0;
    $refSeenLeft[$uid] = [];
    $refSeenRight[$uid]= [];
}

$rankEvents = []; // for rangs insert later

function can_get_rank($uid, $nextRank) {
    global $milestone, $milestoneRef,
           $leftTotal, $rightTotal,
           $leftRefQv, $rightRefQv,
           $leftRefCnt, $rightRefCnt,
           $MAX_RANK;

    if ($nextRank < 1 || $nextRank > $MAX_RANK) return false;

    if ($leftTotal[$uid]  < $milestone[$nextRank]) return false;
    if ($rightTotal[$uid] < $milestone[$nextRank]) return false;

    if ($leftRefQv[$uid]  < $milestoneRef[$nextRank]) return false;
    if ($rightRefQv[$uid] < $milestoneRef[$nextRank]) return false;

    if ($nextRank == 1) {
        if ($leftRefCnt[$uid] < 2 || $rightRefCnt[$uid] < 2) return false;
    } else {
        if ($leftRefCnt[$uid] < 6 || $rightRefCnt[$uid] < 6) return false;
    }

    return true;
}

// ---------- REPLAY m_transfer HISTORY ----------
$resT = q("SELECT user_login, line, sent_time FROM m_transfer ORDER BY sent_time ASC, id ASC");
echo "Transactions: ".mysql_num_rows($resT)."<br>";

while ($t = mysql_fetch_assoc($resT)) {
    $login    = $t['user_login'];
    $lineQv   = (float)$t['line'];
    $sentTime = $t['sent_time'];

    if ($lineQv <= 0) continue;
    if (!isset($usersByLogin[$login])) continue;

    $buyerId = $usersByLogin[$login];
    if (!isset($parent[$buyerId])) continue; // not in tree

    $buyerSponsor = isset($sponsorOf[$buyerId]) ? $sponsorOf[$buyerId] : 0;

    $current = $buyerId;
    while (isset($parent[$current]) && $parent[$current] != 0) {
        $p   = $parent[$current];
        $leg = isset($legOf[$current]) ? $legOf[$current] : 0;

        if (!isset($rank[$p])) {
            $rank[$p]        = 0;
            $rankTime[$p]    = '1970-01-01 00:00:00';
            $leftTotal[$p]   = 0.0;
            $rightTotal[$p]  = 0.0;
            $leftRefQv[$p]   = 0.0;
            $rightRefQv[$p]  = 0.0;
            $leftRefCnt[$p]  = 0;
            $rightRefCnt[$p] = 0;
			$leftInvTotal[$p]  = 0.0;
			$rightInvTotal[$p] = 0.0;
            $refSeenLeft[$p] = [];
            $refSeenRight[$p]= [];
        }

        // Lifetime leg volume
        if ($leg == 1) $leftTotal[$p]  += $lineQv;
        if ($leg == 2) $rightTotal[$p] += $lineQv;

        // Direct invite logic
        if ($buyerSponsor === $p) {
			if ($leg == 1) {
				// since last rank (for promotion)
				$leftRefQv[$p] += $lineQv;
				// NEW: lifetime invitee QV
				$leftInvTotal[$p] += $lineQv;

				if (!isset($refSeenLeft[$p][$buyerId])) {
					$refSeenLeft[$p][$buyerId] = true;
					$leftRefCnt[$p]++;
				}
			} elseif ($leg == 2) {
				$rightRefQv[$p] += $lineQv;
				// NEW: lifetime invitee QV
				$rightInvTotal[$p] += $lineQv;

				if (!isset($refSeenRight[$p][$buyerId])) {
					$refSeenRight[$p][$buyerId] = true;
					$rightRefCnt[$p]++;
				}
			}
		}


        // Rank up at most one step
        $currentRank = $rank[$p];
        $nextRank = $currentRank + 1;
        if (can_get_rank($p, $nextRank)) {
            $rank[$p]     = $nextRank;
            $rankTime[$p] = $sentTime;

            $rankEvents[] = [
              'user_id' => $p,
              'rank'    => $nextRank,
              'time'    => $sentTime,
            ];

            // reset invite volumes for next rank
            $leftRefQv[$p]  = 0.0;
            $rightRefQv[$p] = 0.0;
        }

        $current = $p;
    }
}

// ---------- WRITE BACK TO DB ----------

// users.rang, users.rang_time
foreach ($rank as $uid => $r) {
    $time = mysql_real_escape_string($rankTime[$uid]);
    //q("UPDATE users SET rang=".$r.", rang_time='".$time."' WHERE id=".$uid);
}

// rangs history
foreach ($rankEvents as $ev) {
    $uid = (int)$ev['user_id'];
    $r   = (int)$ev['rank'];
    $t   = mysql_real_escape_string($ev['time']);

    $res = q("SELECT login FROM users WHERE id=".$uid." LIMIT 1");
    if ($res && mysql_num_rows($res) > 0) {
        $row = mysql_fetch_assoc($res);
        $login = mysql_real_escape_string($row['login']);
        q("INSERT INTO rangs_new (login, rang, post_time) VALUES ('".$login."', ".$r.", '".$t."')");
    }
}

// user_rank_progress
foreach ($rank as $uid => $r) {
    $time = mysql_real_escape_string($rankTime[$uid]);
    $lt   = $leftTotal[$uid];
    $rt   = $rightTotal[$uid];
    $lq   = $leftRefQv[$uid];
    $rq   = $rightRefQv[$uid];
    $lc   = $leftRefCnt[$uid];
    $rc   = $rightRefCnt[$uid];

    $liTot = $leftInvTotal[$uid];
    $riTot = $rightInvTotal[$uid];

    q("
      INSERT INTO user_rank_progress 
      (user_id, current_rank, rank_time,
       left_total_qv, right_total_qv,
       left_ref_qv, right_ref_qv,
       left_inv_total_qv, right_inv_total_qv,
       left_ref_count, right_ref_count)
      VALUES (
        ".$uid.",
        ".$r.",
        '".$time."',
        ".$lt.",
        ".$rt.",
        ".$lq.",
        ".$rq.",
        ".$liTot.",
        ".$riTot.",
        ".$lc.",
        ".$rc."
      )
    ");
}


// user_rank_invitees
foreach ($refSeenLeft as $uid => $arr) {
    foreach ($arr as $inviteeId => $_) {
        q("INSERT INTO user_rank_invitees (sponsor_id, invitee_id, leg) VALUES (".$uid.", ".$inviteeId.", 1)");
    }
}
foreach ($refSeenRight as $uid => $arr) {
    foreach ($arr as $inviteeId => $_) {
        q("INSERT INTO user_rank_invitees (sponsor_id, invitee_id, leg) VALUES (".$uid.", ".$inviteeId.", 2)");
    }
}

echo "Rank rebuild + state tables completed.\n";
