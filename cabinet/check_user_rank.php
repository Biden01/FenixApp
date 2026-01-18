<?php
include "db_connect.php";
date_default_timezone_set('Asia/Almaty');
set_time_limit(0);

$uidDebug = isset($_GET['uid']) ? intval($_GET['uid']) : 0;
if ($uidDebug <= 0) {
    die("Pass ?uid=USER_ID in URL\n");
}

// --- load binary tree & users ---

$parent = [];
$legOf  = [];
/*$res = mysql_query("SELECT user_id, parent_id, leg FROM binary_tree");
while ($r = mysql_fetch_assoc($res)) {
    $parent[(int)$r['user_id']] = (int)$r['parent_id'];
    $legOf[(int)$r['user_id']]  = (int)$r['leg'];
}*/
$res = mysql_query("SELECT * FROM matrix_0");
while ($r = mysql_fetch_assoc($res)) {
    $parent[(int)$r['login']] = (int)$r['sponsor'];
    $legOf[(int)$r['login']]  = (int)$r['type'];
}

$usersByLogin = [];
$sponsorOf    = [];
$res = mysql_query("SELECT id, login, sponsor FROM users");
while ($u = mysql_fetch_assoc($res)) {
    $id = (int)$u['id'];
    $usersByLogin[$u['login']] = $id;
    $sponsorOf[$id] = (int)$u['sponsor'];
}

if (!isset($parent[$uidDebug])) {
    die("User $uidDebug not in binary_tree.\n");
}

// --- state for that one user only ---

$milestone    = [0, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneRef = [0,  100,  300,   700,   1500,  2500,  4500,   8500,   16500,   32500,   64500,   128500];
//$milestone    = [0, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
//$milestoneRef = [0,  100,   200,   400,   800,  1000,   2000,   4000,   8000,   16000,   32000,   64000];
$MAX_RANK     = 11;

$rank        = 0;
$rankTime    = '1970-01-01 00:00:00';
$leftTotal   = 0.0;
$rightTotal  = 0.0;
$leftRefQv   = 0.0;
$rightRefQv  = 0.0;
$leftRefCnt  = 0;
$rightRefCnt = 0;

$refSeenLeft  = [];
$refSeenRight = [];

function can_get_rank_local($nextRank, $milestone, $milestoneRef,
                             $leftTotal, $rightTotal,
                             $leftRefQv, $rightRefQv,
                             $leftRefCnt, $rightRefCnt, $MAX_RANK) {
    if ($leftTotal  < $milestone[$nextRank]) return false;
    if ($rightTotal < $milestone[$nextRank]) return false;

    if ($leftRefQv  < $milestoneRef[$nextRank]) return false;
    if ($rightRefQv < $milestoneRef[$nextRank]) return false;

    return true;
}

// --- process all transactions and only track this user as ancestor ---

$resT = mysql_query("SELECT user_login, line, sent_time FROM m_transfer ORDER BY sent_time ASC, id ASC");
$tx = 0;

while ($t = mysql_fetch_assoc($resT)) {
    $login    = $t['user_login'];
    $lineQv   = (float)$t['line'];
    $sentTime = $t['sent_time'];

    if ($lineQv <= 0) continue;
    if (!isset($usersByLogin[$login])) continue;
    $buyerId = $usersByLogin[$login];

    $current = $buyerId;
    while (isset($parent[$current]) && $parent[$current] != 0) {
        $p   = $parent[$current];
        $leg = isset($legOf[$current]) ? $legOf[$current] : 0;

        if ($p == $uidDebug) {
            $tx++;

            // lifetime leg volume
            if ($leg == 1) $leftTotal += $lineQv;
            if ($leg == 2) $rightTotal += $lineQv;

            // direct invite logic
            $buyerSponsor = isset($sponsorOf[$buyerId]) ? $sponsorOf[$buyerId] : 0;
            if ($buyerSponsor == $uidDebug) {
                if ($leg == 1) {
                    $leftRefQv += $lineQv;
                    if (!isset($refSeenLeft[$buyerId])) {
                        $refSeenLeft[$buyerId] = true;
                        $leftRefCnt++;
                    }
                } elseif ($leg == 2) {
                    $rightRefQv += $lineQv;
                    if (!isset($refSeenRight[$buyerId])) {
                        $refSeenRight[$buyerId] = true;
                        $rightRefCnt++;
                    }
                }
            }

            // check rank up
            $nextRank = $rank + 1;
            if (can_get_rank_local($nextRank, $milestone, $milestoneRef,
                                   $leftTotal, $rightTotal,
                                   $leftRefQv, $rightRefQv,
                                   $leftRefCnt, $rightRefCnt, $MAX_RANK)) {
                echo "At time {$sentTime}, user {$uidDebug} goes from rank {$rank} to {$nextRank}\n";
                echo "  leftTotal={$leftTotal}, rightTotal={$rightTotal}\n";
                echo "  leftRefQv={$leftRefQv}, rightRefQv={$rightRefQv}\n";
                echo "  leftRefCnt={$leftRefCnt}, rightRefCnt={$rightRefCnt}\n\n";

                $rank     = $nextRank;
                $rankTime = $sentTime;

                // reset invite volume
                $leftRefQv  = 0.0;
                $rightRefQv = 0.0;
            }

            // we don't need to go higher for this TX once we hit this ancestor
            break;
        }

        $current = $p;
    }
}

echo "User #{$uidDebug} final stats:\n";
echo "  rank={$rank}, rankTime={$rankTime}\n";
echo "  leftTotal={$leftTotal}, rightTotal={$rightTotal}\n";
echo "  leftRefQv={$leftRefQv}, rightRefQv={$rightRefQv} (since last rank)\n";
echo "  leftRefCnt={$leftRefCnt}, rightRefCnt={$rightRefCnt} (lifetime)\n";
echo "  transactions as ancestor={$tx}\n";

?>