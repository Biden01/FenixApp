<?php
date_default_timezone_set('Asia/Almaty');

$milestone    = [0, 900, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneRef = [0,   0,  100,  200,   400,   800,  1000,  2000,   4000,    8000,   16000,   32000,   64000];
$rangs    = ['', 'Partner', 'Manager', 'Director', 'Silver', 'Gold', 'Diamond', 'President', 'Consul', 'Silver Consul', 'Gold Consul Central', 'Diamond Consul', 'Gold Diamond'];
$MAX_RANK = 12;

function rq($sql) {
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()." in ".$sql);
    }
    return $res;
}

function get_rank_award($rank) {
    $r_premiya = '';
    $r_bonus   = 0;
    switch ($rank) {
        case 1:  $r_premiya='1 товар'; $r_bonus=0; break;                              // Partner
        case 2:  $r_premiya='3 товара'; $r_bonus=0; break;                             // Manager
        case 3:  $r_premiya='2 товара + 70000 тг'; $r_bonus=70000; break;              // Director
        case 4:  $r_premiya='2 товара + 250000 тг'; $r_bonus=250000; break;            // Silver
        case 5:  $r_premiya='600000 тг'; $r_bonus=600000; break;                       // Gold
        case 6:  $r_premiya='Путешествие на 1-го'; $r_bonus=0; break;                  // Diamond
        case 7:  $r_premiya='Путешествие на 2-х'; $r_bonus=0; break;                   // President
        case 8:  $r_premiya='Авто с салона - 25000 QV'; $r_bonus=0; break;             // Consul
        case 9:  $r_premiya='2-х комн. квартира - 45000 QV'; $r_bonus=60000000; break; // Silver Consul
        case 10: $r_premiya='120000 QV'; $r_bonus=130000000; break;                    // Gold Consul Central
        case 11: $r_premiya='300000 QV'; $r_bonus=150000000; break;                    // Diamond Consul
        case 12: $r_premiya='350000 QV'; $r_bonus=150000000; break;                    // Gold Diamond
    }
    return array($r_premiya, $r_bonus);
}

function can_get_rank($st, $nextRank, $milestone, $milestoneRef, $MAX_RANK) {
    if ($nextRank < 1 || $nextRank > $MAX_RANK) return false;

    // leg total volume
    if ($st['left_total_qv']  < $milestone[$nextRank]) return false;
    if ($st['right_total_qv'] < $milestone[$nextRank]) return false;

    // direct invite volume since last rank
    if ($st['left_inv_total_qv']  < $milestoneRef[$nextRank]) return false;
    if ($st['right_inv_total_qv'] < $milestoneRef[$nextRank]) return false;

    return true;
}

// Cache with refresh support
function load_sponsor_map() {
    $map = [];
    $res = rq("SELECT id, sponsor FROM users");
    while ($u = mysql_fetch_assoc($res)) $map[(int)$u['id']] = (int)$u['sponsor'];
    return $map;
}

function load_binary_tree_maps() {
    $parent = [];
    $legOf  = [];
    $res = rq("SELECT user_id, parent_id, leg FROM binary_tree");
    while ($r = mysql_fetch_assoc($res)) {
        $uid = (int)$r['user_id'];
        $parent[$uid] = (int)$r['parent_id'];
        $legOf[$uid]  = (int)$r['leg']; // 1 left, 2 right
    }
    return array($parent, $legOf);
}

/**
 * Live rank update on purchase
 * buyer_id: users.id of buyer
 * qv: line QV
 * sent_time: datetime string
 */
function update_ranks_for_purchase($buyer_id, $qv, $sent_time) {
    global $milestone, $milestoneRef, $MAX_RANK;

    $buyer_id = (int)$buyer_id;
    $qv       = (float)$qv;
    if ($buyer_id <= 0 || $qv <= 0) return;

    static $sponsorOf = null;
    static $parent = null;
    static $legOf  = null;

    // lazy load
    if ($sponsorOf === null) $sponsorOf = load_sponsor_map();
    if ($parent === null || $legOf === null) {
        list($parent, $legOf) = load_binary_tree_maps();
    }

    // critical fix: refresh tree maps if buyer not found (inserted this request)
    if (!isset($parent[$buyer_id])) {
        list($parent, $legOf) = load_binary_tree_maps();
        if (!isset($parent[$buyer_id])) {
            // still not found => your ensure_binary_node_for_user inserted wrong user_id
            // do not die, but exit safely
            return;
        }
    }

    $buyerSponsor = isset($sponsorOf[$buyer_id]) ? (int)$sponsorOf[$buyer_id] : 0;

    $current = $buyer_id;
    $guard = 0;

    while (isset($parent[$current]) && (int)$parent[$current] != 0) {
        $guard++;
        if ($guard > 2000) break; // cycle protection

        $p   = (int)$parent[$current]; // parent user.id
        $leg = isset($legOf[$current]) ? (int)$legOf[$current] : 0; // 1/2

        if ($p <= 0 || ($leg != 1 && $leg != 2)) {
            $current = $p;
            continue;
        }

        // Pull progress row (or default)
        $stRes = rq("SELECT * FROM user_rank_progress WHERE user_id=".$p." LIMIT 1");
        if (mysql_num_rows($stRes) > 0) {
            $st = mysql_fetch_assoc($stRes);
        } else {
            $st = [
                'user_id' => $p,
                'current_rank' => 0,
                'rank_time' => '1970-01-01 00:00:00',
                'left_total_qv' => 0,
                'right_total_qv' => 0,
                'left_ref_qv' => 0,
                'right_ref_qv' => 0,
                'left_inv_total_qv' => 0,
                'right_inv_total_qv' => 0,
                'left_ref_count' => 0,
                'right_ref_count' => 0,
            ];
        }

        $curRank = (int)$st['current_rank'];

        // Team leg total volumes (cumulative)
        if ($leg == 1) $st['left_total_qv']  = (float)$st['left_total_qv']  + $qv;
        if ($leg == 2) $st['right_total_qv'] = (float)$st['right_total_qv'] + $qv;

        // Direct invite volumes (ONLY if buyerSponsor == parent)
        if ($buyerSponsor === $p) {
            if ($leg == 1) {
                $st['left_ref_qv'] = (float)$st['left_ref_qv'] + $qv;
                $st['left_inv_total_qv'] = (float)$st['left_inv_total_qv'] + $qv;
            } else {
                $st['right_ref_qv'] = (float)$st['right_ref_qv'] + $qv;
                $st['right_inv_total_qv'] = (float)$st['right_inv_total_qv'] + $qv;
            }

            // Unique invitee count
            $inv = rq("SELECT 1 FROM user_rank_invitees WHERE sponsor_id=".$p." AND invitee_id=".$buyer_id." LIMIT 1");
            if (mysql_num_rows($inv) == 0) {
                rq("INSERT INTO user_rank_invitees (sponsor_id, invitee_id, leg) VALUES (".$p.", ".$buyer_id.", ".$leg.")");
                if ($leg == 1) $st['left_ref_count']  = (int)$st['left_ref_count'] + 1;
                else           $st['right_ref_count'] = (int)$st['right_ref_count'] + 1;
            }
        }

        // Iterative rank-up (can jump multiple ranks)
        $rankChanged = false;
        while (true) {
            $next = (int)$st['current_rank'] + 1;
            if (!can_get_rank($st, $next, $milestone, $milestoneRef, $MAX_RANK)) break;

            $st['current_rank'] = $next;
            $st['rank_time']    = $sent_time;
            $rankChanged = true;

            // reset "since last rank" invite volumes
            $st['left_ref_qv']  = 0;
            $st['right_ref_qv'] = 0;

            // award (premiya + cash)
            list($premiya, $bonusKZT) = get_rank_award($next);
            $premiyaEsc = mysql_real_escape_string($premiya);

            rq("
                UPDATE users
                SET rang=".$next.",
                    rang_time='".$sent_time."',
                    premiya='".$premiyaEsc."',
                    akwa = akwa + ".$bonusKZT."
                WHERE id=".$p."
            ");

            $lr = rq("SELECT login FROM users WHERE id=".$p." LIMIT 1");
            if (mysql_num_rows($lr) > 0) {
                $loginP = mysql_real_escape_string(mysql_result($lr, 0));
                rq("INSERT INTO rangs (login, rang, post_time) VALUES ('".$loginP."', ".$next.", '".$sent_time."')");
				//rq("insert into notifications (title, user_id, category, post_time) values ('Вы получили следующее звание  '".$rangs[$next].". Поздравляем Вас с премией ".$premiyaEsc."!', ".intval($loginP).", 'rang', '".$sent_time."')");
            }
        }

        // UPSERT user_rank_progress (no more “not inserting” problems)
        rq("
            INSERT INTO user_rank_progress
              (user_id, current_rank, rank_time,
               left_total_qv, right_total_qv,
               left_ref_qv, right_ref_qv,
               left_inv_total_qv, right_inv_total_qv,
               left_ref_count, right_ref_count)
            VALUES
              (".$p.",
               ".(int)$st['current_rank'].",
               '".mysql_real_escape_string($st['rank_time'])."',
               ".(float)$st['left_total_qv'].",
               ".(float)$st['right_total_qv'].",
               ".(float)$st['left_ref_qv'].",
               ".(float)$st['right_ref_qv'].",
               ".(float)$st['left_inv_total_qv'].",
               ".(float)$st['right_inv_total_qv'].",
               ".(int)$st['left_ref_count'].",
               ".(int)$st['right_ref_count']."
              )
            ON DUPLICATE KEY UPDATE
               current_rank=VALUES(current_rank),
               rank_time=VALUES(rank_time),
               left_total_qv=VALUES(left_total_qv),
               right_total_qv=VALUES(right_total_qv),
               left_ref_qv=VALUES(left_ref_qv),
               right_ref_qv=VALUES(right_ref_qv),
               left_inv_total_qv=VALUES(left_inv_total_qv),
               right_inv_total_qv=VALUES(right_inv_total_qv),
               left_ref_count=VALUES(left_ref_count),
               right_ref_count=VALUES(right_ref_count)
        ");

        $current = $p;
    }
}
?>