<?php
// binary_helpers.php
require_once 'db_connect.php';
require_once 'constants.php';

set_time_limit(0);

// Get user row by login
function get_user_by_login($login) {
    $res = mysql_query("SELECT * FROM users WHERE login='".mysql_real_escape_string($login)."' LIMIT 1");
    if ($res && mysql_num_rows($res) > 0) {
        return mysql_fetch_assoc($res);
    }
    return null;
}

// Count children for a parent+leg
function has_child_on_leg($parent_id, $leg) {
    $res = mysql_query("SELECT user_id FROM binary_tree WHERE parent_id=".$parent_id." AND leg=".$leg." LIMIT 1");
    return ($res && mysql_num_rows($res) > 0);
}

/**
 * Find first free slot in sponsor's chosen leg subtree.
 *
 * @param int $sponsor_id
 * @param int $preferred_leg 1=left, 2=right
 * @return array|false ['parent_id'=>int,'leg'=>int] or false
 */
function find_first_free_slot_under($sponsor_id, $preferred_leg = 1) {
    $sponsor_id    = (int)$sponsor_id;
    $preferred_leg = (int)$preferred_leg;
    if ($preferred_leg !== 1 && $preferred_leg !== 2) {
        $preferred_leg = 1;
    }

    // 1) check direct slot under sponsor on that leg
    $sql = "SELECT user_id 
            FROM binary_tree 
            WHERE parent_id=".$sponsor_id." AND leg=".$preferred_leg." 
            LIMIT 1";
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$sql."\n");
    }

    if (mysql_num_rows($res) == 0) {
        // sponsor has empty slot directly on requested leg
        return array('parent_id' => $sponsor_id, 'leg' => $preferred_leg);
    }

    // 2) there is already a root child on that leg: start BFS from that child
    $row      = mysql_fetch_assoc($res);
    $rootNode = (int)$row['user_id'];
    $queue    = array($rootNode);

    while (!empty($queue)) {
        $current = array_shift($queue);

        // check left child of this node
        $sqlL = "SELECT user_id FROM binary_tree WHERE parent_id=".$current." AND leg=1 LIMIT 1";
        $resL = mysql_query($sqlL);
        if (!$resL) {
            die("SQL error: ".mysql_error()."\nIn: ".$sqlL."\n");
        }
        if (mysql_num_rows($resL) == 0) {
            // free left slot
            return array('parent_id' => $current, 'leg' => 1);
        } else {
            $rowL    = mysql_fetch_assoc($resL);
            $queue[] = (int)$rowL['user_id'];
        }

        // check right child of this node
        $sqlR = "SELECT user_id FROM binary_tree WHERE parent_id=".$current." AND leg=2 LIMIT 1";
        $resR = mysql_query($sqlR);
        if (!$resR) {
            die("SQL error: ".mysql_error()."\nIn: ".$sqlR."\n");
        }
        if (mysql_num_rows($resR) == 0) {
            // free right slot
            return array('parent_id' => $current, 'leg' => 2);
        } else {
            $rowR    = mysql_fetch_assoc($resR);
            $queue[] = (int)$rowR['user_id'];
        }
    }

    // If subtree is "full" (practically never), you can decide what to do:
    // either return false or attach under admin.
    return false;
}

/**
 * Strict chain:
 *   start from $sponsor_id,
 *   while there is a child on $leg,
 *       go down to that child,
 *   when there is NO child on $leg,
 *       return current node as parent.
 *
 * If sponsor not in binary_tree, return false.
 */
function find_strict_chain_parent_on_leg($sponsor_id, $leg) {
    $sponsor_id = (int)$sponsor_id;
    $leg        = (int)$leg;
    if ($leg !== 1 && $leg !== 2) $leg = 1;

    // Sponsor must exist in tree
    $res = mysql_query("SELECT user_id FROM binary_tree WHERE user_id = ".$sponsor_id." LIMIT 1");
    if (!$res) {
        die("SQL error in find_strict_chain_parent_on_leg (check sponsor): ".mysql_error());
    }
    if (mysql_num_rows($res) == 0) {
        return false; // caller will decide what to do (e.g. attach sponsor to root)
    }

    $current = $sponsor_id;

    while (true) {
        $resChild = mysql_query("
            SELECT user_id
            FROM binary_tree
            WHERE parent_id = ".$current."
              AND leg = ".$leg."
            LIMIT 1
        ");
        if (!$resChild) {
            die("SQL error in find_strict_chain_parent_on_leg (child): ".mysql_error());
        }

        if (mysql_num_rows($resChild) == 0) {
            // No child on this leg -> HERE is where we will attach new user
            return $current;
        }

        // go strictly down this leg
        $row     = mysql_fetch_assoc($resChild);
        $current = (int)$row['user_id'];
    }
}



// Sum all-time QV of a user (lines in m_transfer)
function get_user_total_qv($login) {
    $res = mysql_query("SELECT SUM(line) AS total FROM m_transfer WHERE user_login='".mysql_real_escape_string($login)."'");
    if ($res && mysql_num_rows($res) > 0) {
        $row = mysql_fetch_assoc($res);
        return floatval($row['total']);
    }
    return 0;
}

// Get existing binary_tree node, if any
function get_binary_node($user_id) {
    $user_id = (int)$user_id;
    $sql = "SELECT * FROM binary_tree WHERE user_id=".$user_id." LIMIT 1";
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$sql."\n");
    }
    if (mysql_num_rows($res) == 0) {
        return false;
    }
    return mysql_fetch_assoc($res);
}

/**
 * Place a user in binary_tree using STRICT LEG chain.
 *
 * @param int $user_id       users.id (buyer)
 * @param int $sponsor_id    users.id of sponsor
 * @param int $preferred_leg 1 = left, 2 = right (from users.child)
 * @param int $initial_qv    first purchase QV (qu[...] value), optional
 */
function ensure_binary_node_for_user($user_id, $sponsor_id, $preferred_leg, $initial_qv = 0) {
    $user_id       = (int)$user_id;
    $sponsor_id    = (int)$sponsor_id;
    $preferred_leg = (int)$preferred_leg;
    $initial_qv    = (int)$initial_qv;

    if ($user_id <= 0) return;

    // 0) Already placed? Do nothing.
    $res = mysql_query("SELECT user_id FROM binary_tree WHERE user_id = ".$user_id." LIMIT 1");
    if (!$res) {
        die("SQL error in ensure_binary_node_for_user (check existing): ".mysql_error());
    }
    if (mysql_num_rows($res) > 0) {
        return;
    }

    // Normalise leg
    if ($preferred_leg !== 1 && $preferred_leg !== 2) {
        $preferred_leg = 1;
    }

    // 1) Sponsor MUST exist in tree. If not, that's an error.
    if ($sponsor_id <= 0) {
        die("Logic error: sponsor_id <= 0 for user_id=".$user_id);
    }

    $resS = mysql_query("SELECT user_id FROM binary_tree WHERE user_id = ".$sponsor_id." LIMIT 1");
    if (!$resS) {
        die("SQL error in ensure_binary_node_for_user (check sponsor): ".mysql_error());
    }
    if (mysql_num_rows($resS) == 0) {
        // Here you can either:
        //  - die() with clear error (recommended),
        //  - or return and show 'Ваш спонсор еще не в бинарной структуре' to user.
        die("Sponsor ".$sponsor_id." is not in binary_tree, cannot place user ".$user_id);
    }

    // 2) Find strict-chain parent on that leg (sponsor -> leg -> leg -> ...).
    $parent_id = find_strict_chain_parent_on_leg($sponsor_id, $preferred_leg);
    if ($parent_id === false) {
        // If sponsor is in tree, this should never happen; but just in case:
        die("Cannot find strict-chain parent for user ".$user_id." sponsor ".$sponsor_id);
    }

    // 3) Insert user EXACTLY on that leg, under that parent
    mysql_query("
        INSERT IGNORE INTO binary_tree (user_id, parent_id, leg, amount_qv)
        VALUES (".$user_id.", ".$parent_id.", ".$preferred_leg.", ".$initial_qv.")
    ");
    if (mysql_error()) {
        die("SQL error in ensure_binary_node_for_user (insert user): ".mysql_error());
    }

    // (optional) Also keep matrix_0 in sync if you still need it visually:
    /*
    mysql_query("
        INSERT IGNORE INTO matrix_0 (login, sponsor, type, amount)
        VALUES (".$user_id.", ".$parent_id.", ".$preferred_leg.", ".$initial_qv.")
    ");
    */
}


function ensureUserLegStats($userId) {
    $userId = intval($userId);
    mysql_query("INSERT IGNORE INTO user_leg_stats (user_id) VALUES ($userId)");
}

function ensureUserRankRow($userId) {
    $userId = intval($userId);
    mysql_query("INSERT IGNORE INTO user_rank (user_id, current_rank) VALUES ($userId, '')");
}

/**
 * Given a node login in matrix_0, walk up to root and collect ancestors + leg (L/R)
 */
function getBinaryUplineWithLegFromMatrix0($login, $maxLevels = 100) {
    $login = intval(mysql_real_escape_string($login));
    $result = [];
    $level  = 1;

    while ($level <= $maxLevels) {
        $res = mysql_query("
            SELECT parent_id, leg
            FROM binary_tree
            WHERE user_id = ".$login."
            LIMIT 1
        ");
        if (!$res || mysql_num_rows($res) == 0) break;

        $row = mysql_fetch_assoc($res);
        $parentLogin = $row['parent_id'];
        $type        = intval($row['leg']);   // 1=left, 2=right

        $parentLoginEsc = mysql_real_escape_string($parentLogin);
        $resU = mysql_query("SELECT id FROM users WHERE login = '$parentLoginEsc' LIMIT 1");
        if (!$resU || mysql_num_rows($resU) == 0) break;
        $parentRow = mysql_fetch_assoc($resU);
        $parentId  = intval($parentRow['id']);

        $result[] = [
            'level'   => $level,
            'user_id' => $parentId,
            'leg'     => ($type == 1 ? 'L' : 'R')
        ];

        $login = $parentLogin;
        $level++;
    }

    return $result;
}

/**
 * Lifetime leg stats (team and invitee)
 */
function applyVolumeToAncestor($ancestorId, $leg, $sourceUserId, $volume) {
    $ancestorId   = intval($ancestorId);
    $sourceUserId = intval($sourceUserId);
    $volume       = floatval($volume);
    $leg          = ($leg === 'L') ? 'L' : 'R';

    ensureUserLegStats($ancestorId);

    if ($leg === 'L') {
        mysql_query("
            UPDATE user_leg_stats
            SET left_volume_total = left_volume_total + $volume
            WHERE user_id = $ancestorId
        ");
    } else {
        mysql_query("
            UPDATE user_leg_stats
            SET right_volume_total = right_volume_total + $volume
            WHERE user_id = $ancestorId
        ");
    }

    // Invitee volume if ancestor is sponsor of source user
    $res = mysql_query("SELECT sponsor FROM users WHERE id = $sourceUserId LIMIT 1");
    if ($res && mysql_num_rows($res) > 0) {
        $row = mysql_fetch_assoc($res);
        $sponsorId = intval($row['sponsor']);
        if ($sponsorId === $ancestorId) {
            if ($leg === 'L') {
                mysql_query("
                    UPDATE user_leg_stats
                    SET left_invitee_volume_total = left_invitee_volume_total + $volume,
                        left_invitee_count        = left_invitee_count + 1
                    WHERE user_id = $ancestorId
                ");
            } else {
                mysql_query("
                    UPDATE user_leg_stats
                    SET right_invitee_volume_total = right_invitee_volume_total + $volume,
                        right_invitee_count        = right_invitee_count + 1
                    WHERE user_id = $ancestorId
                ");
            }
        }
    }
}

/**
 * Weekly stats per ancestor (volumes + counts)
 */
function applyWeeklyVolumeToAncestor($ancestorId, $leg, $volume, $sent_time) {
    $ancestorId = intval($ancestorId);
    $volume     = floatval($volume);
    $leg        = ($leg === 'L') ? 'L' : 'R';
    $sent_time_esc = mysql_real_escape_string($sent_time);

    $resWeek = mysql_query("SELECT YEARWEEK('$sent_time_esc', 1) AS yw");
    $rowWeek = mysql_fetch_assoc($resWeek);
    $yearweek = intval($rowWeek['yw']);

    if ($leg === 'L') {
        $sql = "
        INSERT INTO binary_weekly_volume (user_id, yearweek, left_volume, right_volume, left_count, right_count)
        VALUES ($ancestorId, $yearweek, $volume, 0, 1, 0)
        ON DUPLICATE KEY UPDATE
            left_volume = left_volume + VALUES(left_volume),
            left_count  = left_count  + VALUES(left_count)";
    } else {
        $sql = "
        INSERT INTO binary_weekly_volume (user_id, yearweek, left_volume, right_volume, left_count, right_count)
        VALUES ($ancestorId, $yearweek, 0, $volume, 0, 1)
        ON DUPLICATE KEY UPDATE
            right_volume = right_volume + VALUES(right_volume),
            right_count  = right_count  + VALUES(right_count)";
    }
    mysql_query($sql);
}

/**
 * Get weekly leg stats (current ISO week if not specified)
 */
function getWeeklyLegStats($userId, $yearweek = null) {
    $userId = intval($userId);

    if ($yearweek === null) {
        $resYW = mysql_query("SELECT YEARWEEK(CURDATE(), 1) AS yw");
        $rowYW = mysql_fetch_assoc($resYW);
        $yearweek = intval($rowYW['yw']);
    }

    $left = $right = $lc = $rc = 0;

    $res = mysql_query("
        SELECT left_volume, right_volume, left_count, right_count
        FROM binary_weekly_volume
        WHERE user_id = $userId
          AND yearweek = $yearweek
        LIMIT 1
    ");
    if ($res && mysql_num_rows($res) > 0) {
        $w  = mysql_fetch_assoc($res);
        $left  = floatval($w['left_volume']);
        $right = floatval($w['right_volume']);
        $lc    = intval($w['left_count']);
        $rc    = intval($w['right_count']);
    }

    return [
        'left'        => $left,
        'right'       => $right,
        'left_count'  => $lc,
        'right_count' => $rc,
    ];
}

/**
 * Combine rank stats from user_rank + user_leg_stats
 */
function getUserProgressData($userId) {
    $userId = intval($userId);

    $res = mysql_query("
        SELECT
            r.current_rank,
			r.rank_time,
            r.left_total_qv,
            r.right_total_qv,
            r.left_ref_qv,
            r.right_ref_qv,
            r.left_inv_total_qv,
            r.right_inv_total_qv,
            r.left_ref_count,
            r.right_ref_count
        FROM user_rank_progress r
        WHERE r.user_id = $userId
        LIMIT 1
    ");
    if (!$res || mysql_num_rows($res) == 0) return null;
    return mysql_fetch_assoc($res);
}

/**
 * Combine rank stats from user_rank + user_leg_stats
 */
function getUserRankData($userId) {
    $userId = intval($userId);
    ensureUserRankRow($userId);
    ensureUserLegStats($userId);

    $res = mysql_query("
        SELECT
            r.current_rank,
            r.base_left_invitee_volume,
            r.base_right_invitee_volume,
            s.left_volume_total,
            s.right_volume_total,
            s.left_invitee_volume_total,
            s.right_invitee_volume_total,
            s.left_invitee_count,
            s.right_invitee_count
        FROM user_rank r
        JOIN user_leg_stats s ON s.user_id = r.user_id
        WHERE r.user_id = $userId
        LIMIT 1
    ");
    if (!$res || mysql_num_rows($res) == 0) return null;
    return mysql_fetch_assoc($res);
}

/**
 * Check if user qualifies for higher rank and update if needed
 */
function updateUserRankIfNeeded($userId) {
    global $milestone, $milestoneRef, $rangs, $minPersonalLeft, $minPersonalRight;

    $userId = intval($userId);
    $data = getUserRankData($userId);
    if (!$data) return;

    $invite_left_since  = $data['left_invitee_volume_total']  - $data['base_left_invitee_volume'];
    $invite_right_since = $data['right_invitee_volume_total'] - $data['base_right_invitee_volume'];

    $resUser = mysql_query("SELECT rang FROM users WHERE id = $userId LIMIT 1");
    $rowUser = mysql_fetch_assoc($resUser);
    $currentIndex = intval($rowUser['rang']); // 0..11

    $bestIndex = $currentIndex;
    $maxIndex  = count($rangs) - 1;

    for ($i = 1; $i <= $maxIndex; $i++) {
        if (empty($rangs[$i])) continue;

        $needTotal = isset($milestone[$i])    ? $milestone[$i]    : 0;
        $needRef   = isset($milestoneRef[$i]) ? $milestoneRef[$i] : 0;
        $needPL    = isset($minPersonalLeft[$i])  ? $minPersonalLeft[$i]  : 0;
        $needPR    = isset($minPersonalRight[$i]) ? $minPersonalRight[$i] : 0;

        $ok =
            $data['left_invitee_count']  >= $needPL &&
            $data['right_invitee_count'] >= $needPR &&
            $data['left_volume_total']   >= $needTotal &&
            $data['right_volume_total']  >= $needTotal &&
            $invite_left_since           >= $needRef &&
            $invite_right_since          >= $needRef;

        if ($ok && $i > $bestIndex) {
            $bestIndex = $i;
        }
    }

    if ($bestIndex > $currentIndex) {
        $rang = $bestIndex;
        $r_bonus   = 0;
        $r_premiya = '';

        if ($rang == 1) { $r_premiya = '3 товара';                        $r_bonus = 0; }
        if ($rang == 2) { $r_premiya = '2 товара + 70000 тг';             $r_bonus = 70000; }
        if ($rang == 3) { $r_premiya = '2 товара + 250000 тг';            $r_bonus = 250000; }
        if ($rang == 4) { $r_premiya = '600000 тг';                        $r_bonus = 600000; }
        if ($rang == 5) { $r_premiya = 'Путешествие на 1-го';              $r_bonus = 0; }
        if ($rang == 6) { $r_premiya = 'Путешествие на 2-х';               $r_bonus = 0; }
        if ($rang == 7) { $r_premiya = 'Авто с салона - 25000 QV';         $r_bonus = 0; }
        if ($rang == 8) { $r_premiya = '2-х комн. квартира - 45000 QV';    $r_bonus = 60000000; }
        if ($rang == 9) { $r_premiya = '120000 QV';                        $r_bonus = 130000000; }
        if ($rang == 10){ $r_premiya = '300000 QV';                        $r_bonus = 150000000; }
        if ($rang == 11){ $r_premiya = '350000 QV';                        $r_bonus = 150000000; }

        $now = date('Y-m-d H:i:s');

        mysql_query("
            UPDATE users
            SET rang = $rang,
                akwa = akwa + $r_bonus,
                premiya = '".mysql_real_escape_string($r_premiya)."',
                rang_time = '$now'
            WHERE id = $userId
        ");

        $baseLeft  = $data['left_invitee_volume_total'];
        $baseRight = $data['right_invitee_volume_total'];

        mysql_query("
            UPDATE user_rank
            SET current_rank = '".mysql_real_escape_string($rangs[$rang])."',
                rank_changed_at = '$now',
                base_left_invitee_volume  = $baseLeft,
                base_right_invitee_volume = $baseRight
            WHERE user_id = $userId
        ");

        mysql_query("
            INSERT INTO rangs (login, rang, post_time)
            SELECT login, $rang, '$now'
            FROM users
            WHERE id = $userId
        ");
    }
}

/**
 * Compute new rank based on user_rank_progress row.
 * Returns the NEW rank (may be same as current).
 */
function compute_new_rank(array $progressRow) {

    $currentRank = intval($progressRow['current_rank']);
    $newRank     = $currentRank;

    // try to advance rank step-by-step
    while (true) {
        $nextRank = $newRank + 1;

        // no more ranks
        if (!isset($milestone[$nextRank])) {
            break;
        }

        // required values for NEXT rank
        $reqLegQV   = $milestone[$nextRank];
        $reqRefQV   = $milestoneRef[$nextRank];
        $reqRefCnt  = $minPersonalLeft[$nextRank];

        // check leg volumes
        if (
            $progressRow['left_total_qv']  < $reqLegQV ||
            $progressRow['right_total_qv'] < $reqLegQV
        ) {
            break;
        }

        // check personal invite volumes since last rank
        if (
            $progressRow['left_ref_qv']  < $reqRefQV ||
            $progressRow['right_ref_qv'] < $reqRefQV
        ) {
            break;
        }

        // check invitee counts
        if (
            $progressRow['left_ref_count']  < $reqRefCnt ||
            $progressRow['right_ref_count'] < $reqRefCnt
        ) {
            break;
        }

        // all conditions satisfied → rank achieved
        $newRank = $nextRank;
    }

    return $newRank;
}

function compute_rank_for_user($row, $leg_stats, $milestone, $milestoneRef) {
    global $rangs; // you already have this array

    $current_rang = intval($row['rang']);

    $left_all       = $leg_stats['left_total'];
    $right_all      = $leg_stats['right_total'];
    $left_ref_vol   = $leg_stats['left_ref_vol'];
    $right_ref_vol  = $leg_stats['right_ref_vol'];
    $left_ref_cnt   = $leg_stats['left_ref_count'];
    $right_ref_cnt  = $leg_stats['right_ref_count'];

    // personal invite count requirements: only for Manager (1) and Director (2)
    $personal_req_left  = [0, 2, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0];
    $personal_req_right = [0, 2, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0];

    $best = 0;
    for ($i = 1; $i <= 11; $i++) {
        // team volume per leg
        if ($left_all  < $milestone[$i]) continue;
        if ($right_all < $milestone[$i]) continue;

        // invitee volume per leg
        if ($left_ref_vol  < $milestoneRef[$i]) continue;
        if ($right_ref_vol < $milestoneRef[$i]) continue;

        // personal invite counts (only for ranks that require it)
        $needL = $personal_req_left[$i];
        $needR = $personal_req_right[$i];
        if ($needL > 0 || $needR > 0) {
            if ($left_ref_cnt  < $needL) continue;
            if ($right_ref_cnt < $needR) continue;
        }

        $best = $i;
    }

    // do not downgrade inside profile calculation – if calculated < current, keep current
    if ($best < $current_rang) $best = $current_rang;

    return $best;
}

/**
 * Main function to call on each purchase (for binary volume + rank + weekly stats)
 */
function processPurchaseEvent($buyerId, $buyerLogin, $volume, $sent_time) {
    $buyerId    = intval($buyerId);
    $buyerLogin = mysql_real_escape_string($buyerLogin);
    $volume     = floatval($volume);

    $upline = getBinaryUplineWithLegFromMatrix0($buyerId, 100);

    foreach ($upline as $item) {
        $ancestorId = $item['user_id'];
        $leg        = $item['leg'];

        applyVolumeToAncestor($ancestorId, $leg, $buyerId, $volume);
        //updateUserRankIfNeeded($ancestorId);
        applyWeeklyVolumeToAncestor($ancestorId, $leg, $volume, $sent_time);
    }
}

/**
 * Lifetime stats of DIRECT invitees of a user, split by leg:
 * - left_qv / right_qv  : total QV of invitees' own purchases (product='покупка')
 * - left_count / right_count : number of direct invitees in that leg
 */
function getInviteeStatsLifetime($user_id) {
    $user_id = (int)$user_id;

    $stats = array(
        'left_qv'     => 0.0,
        'right_qv'    => 0.0,
        'left_count'  => 0,
        'right_count' => 0,
    );

    // 1) counts by leg: how many direct invitees on each leg
    $resCnt = mysql_query("
        SELECT bt.leg, COUNT(*) AS cnt
        FROM users u
        JOIN binary_tree bt ON bt.user_id = u.id
        WHERE u.sponsor = ".$user_id."
        GROUP BY bt.leg
    ");
    if ($resCnt) {
        while ($row = mysql_fetch_assoc($resCnt)) {
            $leg = (int)$row['leg'];
            $cnt = (int)$row['cnt'];
            if ($leg == 1) $stats['left_count']  = $cnt;
            if ($leg == 2) $stats['right_count'] = $cnt;
        }
    }

    // 2) QV by leg: sum of invitees' own purchases (product='покупка')
    $resQv = mysql_query("
        SELECT bt.leg, SUM(t.line) AS total
        FROM users u
        JOIN binary_tree bt ON bt.user_id = u.id
        JOIN m_transfer t   ON t.user_id = u.id
        WHERE u.sponsor = ".$user_id."
        GROUP BY bt.leg
    ");
    if ($resQv) {
        while ($row = mysql_fetch_assoc($resQv)) {
            $leg   = (int)$row['leg'];
            $total = (float)$row['total'];
            if ($leg == 1) $stats['left_qv']  = $total;
            if ($leg == 2) $stats['right_qv'] = $total;
        }
    }

    return $stats;
}

?>
