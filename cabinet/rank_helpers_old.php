<?php
include_once "db_connect.php";
date_default_timezone_set('Asia/Almaty');

/*$milestone    = [0, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneRef = [0,  100,   200,   400,   800,  1000,   2000,   4000,   8000,   16000,   32000,   64000];*/
$milestone    = [0, 900, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneRef = [0,   0,  100,  200,   400,   800,  1000,  2000,   4000,    8000,   16000,   32000,   64000];
$MAX_RANK = 12;

function rq($sql) {
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()." in ".$sql);
    }
    return $res;
}

function can_get_rank_live($state, $nextRank, $milestone, $milestoneRef, $MAX_RANK) {
    if ($nextRank < 1 || $nextRank > $MAX_RANK) return false;
    return (
        $state['left_total_qv']  >= $milestone[$nextRank] &&
        $state['right_total_qv'] >= $milestone[$nextRank] &&
        $state['left_ref_qv']    >= $milestoneRef[$nextRank] &&
        $state['right_ref_qv']   >= $milestoneRef[$nextRank]
    );
}

function get_rank_award($rank) {
    $r_premiya = '';
    $r_bonus   = 0;

    switch ($rank) {
        case 1:
            $r_premiya = '3 товара';
            $r_bonus   = 0;
            break;
        case 2:
            $r_premiya = '2 товара + 70000 тг';
            $r_bonus   = 70000;
            break;
        case 3:
            $r_premiya = '2 товара + 250000 тг';
            $r_bonus   = 250000;
            break;
        case 4:
            $r_premiya = '600000 тг';
            $r_bonus   = 600000;
            break;
        case 5:
            $r_premiya = 'Путешествие на 1-го';
            $r_bonus   = 0;
            break;
        case 6:
            $r_premiya = 'Путешествие на 2-х';
            $r_bonus   = 0;
            break;
        case 7:
            $r_premiya = 'Авто с салона - 25000 QV';
            $r_bonus   = 0;
            break;
        case 8:
            $r_premiya = '2-х комн. квартира - 45000 QV';
            $r_bonus   = 60000000;
            break;
        case 9:
            $r_premiya = '120000 QV';
            $r_bonus   = 130000000;
            break;
        case 10:
            $r_premiya = '300000 QV';
            $r_bonus   = 150000000;
            break;
        case 11:
            $r_premiya = '350000 QV';
            $r_bonus   = 150000000;
            break;
    }

    return array($r_premiya, $r_bonus);
}


/**
 * Call this for each QV-earning transaction:
 *   $buyer_id  - users.id of the buyer
 *   $qv        - QV amount (line)
 *   $sent_time - datetime string
 *
 * It will:
 *  - Walk up binary_tree
 *  - Update lifetime leg volume, invite volume, invite counts
 *  - Promote rank when conditions are met (one rank at a time)
 *  - Update users.rang, users.rang_time, user_rank_progress, rangs
 */
function update_ranks_for_purchase($buyer_id, $qv, $sent_time) {
    global $milestone, $milestoneRef, $MAX_RANK;

    $buyer_id = intval($buyer_id);
    $qv       = floatval($qv);
    if ($qv <= 0 || $buyer_id <= 0) return;

    // preload sponsor map (could be cached globally)
    static $sponsorOf = null;
    if ($sponsorOf === null) {
        $sponsorOf = [];
        $res = rq("SELECT id, sponsor FROM users");
        while ($u = mysql_fetch_assoc($res)) {
            $sponsorOf[(int)$u['id']] = (int)$u['sponsor'];
        }
    }

    // load binary_tree parent/leg lazily too
    static $parent = null;
    static $legOf  = null;
    if ($parent === null) {
        $parent = [];
        $legOf  = [];
        $res = rq("SELECT user_id, parent_id, leg FROM binary_tree");
        while ($r = mysql_fetch_assoc($res)) {
            $parent[(int)$r['user_id']] = (int)$r['parent_id'];
            $legOf[(int)$r['user_id']]  = (int)$r['leg'];
        }
    }

    if (!isset($parent[$buyer_id])) return; // not in tree (shouldn't happen)

    $buyerSponsor = isset($sponsorOf[$buyer_id]) ? $sponsorOf[$buyer_id] : 0;
    $current = $buyer_id;

    while (isset($parent[$current]) && $parent[$current] != 0) {
        $p   = $parent[$current];
        $leg = isset($legOf[$current]) ? $legOf[$current] : 0;

        // load current state
        $res = rq("SELECT * FROM user_rank_progress WHERE user_id=".$p." LIMIT 1");
        if ($res && mysql_num_rows($res) > 0) {
            $st = mysql_fetch_assoc($res);
            $state = [
			  'current_rank'      => (int)$st['current_rank'],
			  'rank_time'         => $st['rank_time'],
			  'left_total_qv'     => (float)$st['left_total_qv'],
			  'right_total_qv'    => (float)$st['right_total_qv'],
			  'left_ref_qv'       => (float)$st['left_ref_qv'],
			  'right_ref_qv'      => (float)$st['right_ref_qv'],
			  'left_inv_total_qv' => isset($st['left_inv_total_qv'])  ? (float)$st['left_inv_total_qv']  : 0.0,
			  'right_inv_total_qv'=> isset($st['right_inv_total_qv']) ? (float)$st['right_inv_total_qv'] : 0.0,
			  'left_ref_count'    => (int)$st['left_ref_count'],
			  'right_ref_count'   => (int)$st['right_ref_count'],
			];
        } else {
            // new user in progress table
            $state = [
			  'current_rank'      => 0,
			  'rank_time'         => '1970-01-01 00:00:00',
			  'left_total_qv'     => 0.0,
			  'right_total_qv'    => 0.0,
			  'left_ref_qv'       => 0.0,
			  'right_ref_qv'      => 0.0,
			  'left_inv_total_qv' => 0.0,
			  'right_inv_total_qv'=> 0.0,
			  'left_ref_count'    => 0,
			  'right_ref_count'   => 0,
			];
        }

        // lifetime leg volume
        if ($leg == 1) {
            $state['left_total_qv'] += $qv;
        } elseif ($leg == 2) {
            $state['right_total_qv'] += $qv;
        }

        // direct invite logic
        if ($buyerSponsor === $p && ($leg == 1 || $leg == 2)) {
			if ($leg == 1) {
				// since last rank
				$state['left_ref_qv'] += $qv;
				// NEW: lifetime invitee QV
				$state['left_inv_total_qv'] += $qv;
			} else {
				$state['right_ref_qv'] += $qv;
				// NEW: lifetime invitee QV
				$state['right_inv_total_qv'] += $qv;
			}

            // invite count only once per buyer
            $resInv = rq("
              SELECT leg FROM user_rank_invitees 
              WHERE sponsor_id=".$p." AND invitee_id=".$buyer_id." LIMIT 1
            ");
            if (mysql_num_rows($resInv) == 0) {
                // new invitee
                if ($leg == 1) {
                    $state['left_ref_count']++;
                } else {
                    $state['right_ref_count']++;
                }
                rq("
                  INSERT INTO user_rank_invitees (sponsor_id, invitee_id, leg)
                  VALUES (".$p.", ".$buyer_id.", ".$leg.")
                ");
            }
        }

        // rank up at most one step
        $nextRank = $state['current_rank'] + 1;
        $rankUp   = false;
        if (can_get_rank_live($state, $nextRank, $milestone, $milestoneRef, $MAX_RANK)) {
            $state['current_rank'] = $nextRank;
            $state['rank_time']    = $sent_time;
            $rankUp = true;

            // reset invite volumes for next rank
            $state['left_ref_qv']  = 0.0;
            $state['right_ref_qv'] = 0.0;

            // --- PREMIYA: determine reward for this rank ---
			list($r_premiya, $r_bonus) = get_rank_award($nextRank);
			$r_premiya_esc = mysql_real_escape_string($r_premiya);

			// Update users: rank, time, premiya text, and credit bonus to akwa
			rq("
			  UPDATE users 
			  SET rang=".$nextRank.",
				  rang_time='".$sent_time."',
				  premiya='".$r_premiya_esc."',
				  akwa = akwa + ".$r_bonus."
			  WHERE id=".$p."
			");


            $resLogin = rq("SELECT login FROM users WHERE id=".$p." LIMIT 1");
            if ($resLogin && mysql_num_rows($resLogin) > 0) {
                $rowL = mysql_fetch_assoc($resLogin);
                $loginP = mysql_real_escape_string($rowL['login']);
                rq("
                  INSERT INTO rangs (login, rang, post_time)
                  VALUES ('".$loginP."', ".$nextRank.", '".$sent_time."')
                ");
            }
        }

        // upsert state
        $resCheck = rq("SELECT user_id FROM user_rank_progress WHERE user_id=".$p." LIMIT 1");
        if (mysql_num_rows($resCheck) > 0) {
            rq("
				UPDATE user_rank_progress
				SET current_rank=".$state['current_rank'].",
					rank_time='".$state['rank_time']."',
					left_total_qv=".$state['left_total_qv'].",
					right_total_qv=".$state['right_total_qv'].",
					left_ref_qv=".$state['left_ref_qv'].",
					right_ref_qv=".$state['right_ref_qv'].",
					left_inv_total_qv=".$state['left_inv_total_qv'].",
					right_inv_total_qv=".$state['right_inv_total_qv'].",
					left_ref_count=".$state['left_ref_count'].",
					right_ref_count=".$state['right_ref_count']."
              WHERE user_id=".$p."
            ");
        } else {
            rq("
              INSERT INTO user_rank_progress
				(user_id, current_rank, rank_time,
				 left_total_qv, right_total_qv,
				 left_ref_qv, right_ref_qv,
				 left_inv_total_qv, right_inv_total_qv,
				 left_ref_count, right_ref_count)
				VALUES (
				  ".$p.",
				  ".$state['current_rank'].",
				  '".$state['rank_time']."',
				  ".$state['left_total_qv'].",
				  ".$state['right_total_qv'].",
				  ".$state['left_ref_qv'].",
				  ".$state['right_ref_qv'].",
				  ".$state['left_inv_total_qv'].",
				  ".$state['right_inv_total_qv'].",
				  ".$state['left_ref_count'].",
				  ".$state['right_ref_count']."
				)
            ");
        }

        $current = $p;
    }
}

?>