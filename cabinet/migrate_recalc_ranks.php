<?php
/**
 * migrate_and_recalc_ranks.php
 *
 * - Creates new helper tables (if not exists)
 * - Fills binary_nodes from matrix_0 + users
 * - Fills user_leg_stats and binary_weekly_volume from m_transfer
 * - Recalculates ranks for all users based on volumes & invitees
 *   and writes changes into user_rank_history.
 *
 * Run from CLI: php migrate_and_recalc_ranks.php
 */

$start_time = time();
$MAX_SECONDS = 600; // stop after 5 minutes

function checkTimeout() {
    global $start_time, $MAX_SECONDS;
    if (time() - $start_time > $MAX_SECONDS) {
        die("Script auto-stopped to prevent server overload.\n");
    }
}

///////////////////////////////////////////
// 1. DB CONNECTION
///////////////////////////////////////////
$DB_HOST = 'localhost:3306';
$DB_USER = 'abisorga_main';
$DB_PASS = 'Qini37@34';
$DB_NAME = 'abisorga_fenixcom_st'; // change if needed

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error . PHP_EOL);
}
$mysqli->set_charset('utf8mb4');

///////////////////////////////////////////
// 2. HELPER: RUN QUERY OR DIE
///////////////////////////////////////////
function q($sql) {
    global $mysqli;
    if (!$mysqli->query($sql)) {
        echo "SQL error: " . $mysqli->error . PHP_EOL;
        echo "While running: " . $sql . PHP_EOL;
        exit(1);
    }
}

///////////////////////////////////////////
// 3. CREATE TABLES (if not exist)
///////////////////////////////////////////
echo "Creating helper tables if not exist..." . PHP_EOL;

q("CREATE TABLE IF NOT EXISTS binary_nodes (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     BIGINT UNSIGNED NOT NULL,
    sponsor_id  BIGINT UNSIGNED NOT NULL,
    leg         ENUM('L','R') NOT NULL,
    volume_qv   BIGINT UNSIGNED NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_binary_nodes_user (user_id),
    KEY idx_binary_nodes_sponsor (sponsor_id, leg)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

q("CREATE TABLE IF NOT EXISTS bonus_transactions (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    receiver_id     BIGINT UNSIGNED NOT NULL,
    payer_id        BIGINT UNSIGNED NOT NULL,
    payer_login     VARCHAR(30) NOT NULL,
    bonus_type      ENUM('referral','binary','matching','rank','other') NOT NULL,
    amount_money    DECIMAL(14,2) UNSIGNED NOT NULL DEFAULT 0.00,
    volume_qv       BIGINT UNSIGNED NOT NULL DEFAULT 0,
    product_status  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    description     VARCHAR(100) NOT NULL DEFAULT '',
    created_at      DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_bonus_receiver (receiver_id, created_at),
    KEY idx_bonus_payer (payer_id, created_at),
    KEY idx_bonus_type (bonus_type, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

q("CREATE TABLE IF NOT EXISTS binary_weekly_volume (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id         BIGINT UNSIGNED NOT NULL,
    week_start_date DATE NOT NULL,
    leg             ENUM('L','R') NOT NULL,
    volume_qv       BIGINT UNSIGNED NOT NULL DEFAULT 0,
    carry_qv        BIGINT UNSIGNED NOT NULL DEFAULT 0,
    paid_volume_qv  BIGINT UNSIGNED NOT NULL DEFAULT 0,
    bonus_amount    DECIMAL(14,2) UNSIGNED NOT NULL DEFAULT 0.00,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_binary_week (user_id, week_start_date, leg),
    KEY idx_binary_week_user (user_id, week_start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

q("CREATE TABLE IF NOT EXISTS user_leg_stats (
    id                            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id                       BIGINT UNSIGNED NOT NULL,
    leg                           ENUM('L','R') NOT NULL,
    total_volume_qv_all           BIGINT UNSIGNED NOT NULL DEFAULT 0,
    invitee_volume_qv_all         BIGINT UNSIGNED NOT NULL DEFAULT 0,
    invitee_count_all             INT UNSIGNED NOT NULL DEFAULT 0,
    total_volume_qv_since_rank    BIGINT UNSIGNED NOT NULL DEFAULT 0,
    invitee_volume_qv_since_rank  BIGINT UNSIGNED NOT NULL DEFAULT 0,
    invitee_count_since_rank      INT UNSIGNED NOT NULL DEFAULT 0,
    last_purchase_at              DATETIME NULL,
    updated_at                    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                                  ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_user_leg (user_id, leg),
    KEY idx_user_leg_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

q("CREATE TABLE IF NOT EXISTS user_rank_history (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    BIGINT UNSIGNED NOT NULL,
    old_rank   TINYINT UNSIGNED NOT NULL,
    new_rank   TINYINT UNSIGNED NOT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reason     VARCHAR(255) NOT NULL DEFAULT '',
    PRIMARY KEY (id),
    KEY idx_user_rank_history (user_id, changed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

///////////////////////////////////////////
// 4. BUILD binary_nodes FROM matrix_0
///////////////////////////////////////////
echo "Rebuilding binary_nodes from matrix_0..." . PHP_EOL;

// clean for rerun safety
q("TRUNCATE TABLE binary_nodes");

// map login -> user_id
$loginToId = [];
$res = $mysqli->query("SELECT id, login FROM users");
while ($row = $res->fetch_assoc()) {
    $loginToId[$row['login']] = (int)$row['id'];
}
$res->free();

// fill binary_nodes
$res = $mysqli->query("SELECT id, login, sponsor, type, amount FROM matrix_0");
$ins = $mysqli->prepare(
    "INSERT INTO binary_nodes (user_id, sponsor_id, leg, volume_qv, created_at)
     VALUES (?, ?, ?, ?, NOW())"
);

while ($row = $res->fetch_assoc()) {
    $login     = $row['login'];
    if (!isset($loginToId[$login])) continue; // safety
    $user_id   = $loginToId[$login];
    $sponsorId = (int)$row['sponsor'];
    $leg       = ((int)$row['type'] === 1 ? 'L' : 'R');
    $volume    = (int)$row['amount'];

    $ins->bind_param('iisi', $user_id, $sponsorId, $leg, $volume);
    $ins->execute();
}
$res->free();
$ins->close();

///////////////////////////////////////////
// 5. BACKFILL user_leg_stats + binary_weekly_volume
//    by walking upline chain for each m_transfer row
///////////////////////////////////////////
echo "Backfilling user_leg_stats and binary_weekly_volume from m_transfer..." . PHP_EOL;

q("TRUNCATE TABLE user_leg_stats");
q("TRUNCATE TABLE binary_weekly_volume");

// helper: get Monday (week_start_date) for a given datetime
function weekStartDate($datetimeStr) {
    $ts = strtotime($datetimeStr);
    // ISO week Monday
    $dow = (int)date('N', $ts); // 1=Mon..7=Sun
    $mondayTs = strtotime('-' . ($dow - 1) . ' days', $ts);
    return date('Y-m-d', $mondayTs);
}

// cache: user_id -> [login, sponsor, rang_time]
$userInfo = [];
$res = $mysqli->query("SELECT id, login, sponsor, rang_time FROM users");
while ($row = $res->fetch_assoc()) {
    $userInfo[(int)$row['id']] = [
        'login'     => $row['login'],
        'sponsor'   => (int)$row['sponsor'],
        'rang_time' => $row['rang_time'],
    ];
}
$res->free();

// cache: user_id -> [sponsor_id, leg] from binary_nodes
$binaryNode = [];
$res = $mysqli->query("SELECT user_id, sponsor_id, leg FROM binary_nodes");
while ($row = $res->fetch_assoc()) {
    $binaryNode[(int)$row['user_id']] = [
        'sponsor_id' => (int)$row['sponsor_id'],
        'leg'        => $row['leg'],
    ];
}
$res->free();

// prepared statements for insert/update stats
$upLegStats = $mysqli->prepare("
    INSERT INTO user_leg_stats
      (user_id, leg, total_volume_qv_all, total_volume_qv_since_rank, last_purchase_at)
    VALUES
      (?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
      total_volume_qv_all           = total_volume_qv_all + VALUES(total_volume_qv_all),
      total_volume_qv_since_rank    = total_volume_qv_since_rank + VALUES(total_volume_qv_since_rank),
      last_purchase_at              = GREATEST(IFNULL(last_purchase_at, '1970-01-01'), VALUES(last_purchase_at))
");

$upLegInvite = $mysqli->prepare("
    UPDATE user_leg_stats
    SET invitee_volume_qv_all        = invitee_volume_qv_all + ?,
        invitee_volume_qv_since_rank = invitee_volume_qv_since_rank + ?,
        invitee_count_all            = invitee_count_all + ?,
        invitee_count_since_rank     = invitee_count_since_rank + ?
    WHERE user_id = ? AND leg = ?
");

$upWeekly = $mysqli->prepare("
    INSERT INTO binary_weekly_volume
      (user_id, week_start_date, leg, volume_qv)
    VALUES
      (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
      volume_qv = volume_qv + VALUES(volume_qv)
");

// process every purchase
$res = $mysqli->query("SELECT id, login_id, amount, `line`, `status`, user_login, user_id, product, sent_time FROM m_transfer ORDER BY id ASC");

$rows = 0;
while ($t = $res->fetch_assoc()) {
	checkTimeout();
    $rows++;
    if ($rows % 1000 === 0) {
        echo "Processed $rows transactions..." . PHP_EOL;
    }

    $payerId     = (int)$t['user_id'];
    $payerLogin  = $t['user_login'];
    $volumeQv    = (int)$t['line'];
    $sentTime    = $t['sent_time'];
    $weekStart   = weekStartDate($sentTime);

    if (!isset($userInfo[$payerId])) {
        continue; // safety
    }

    // walk up the binary tree: payer -> parent -> grandparent -> ...
    $currentId = $payerId;

    while (isset($binaryNode[$currentId])) {
		checkTimeout();
        $bn        = $binaryNode[$currentId];
        $parentId  = $bn['sponsor_id'];
        $leg       = $bn['leg']; // 'L' or 'R'

        if ($parentId <= 0 || !isset($userInfo[$parentId])) {
            break;
        }

        $rangTimeParent = $userInfo[$parentId]['rang_time'];
        $sinceRank      = (strtotime($sentTime) >= strtotime($rangTimeParent)) ? $volumeQv : 0;

        // 1) Update leg stats for parent
        $upLegStats->bind_param(
            'isiis',
            $parentId,
            $leg,
            $volumeQv,
            $sinceRank,
            $sentTime
        );
        $upLegStats->execute();

        // 2) If parent is direct sponsor of payer, update invitee stats
        $parentSponsorOfPayer = ($userInfo[$payerId]['sponsor'] === $parentId);
        if ($parentSponsorOfPayer) {
            $one = 1;
            $upLegInvite->bind_param(
                'iiiisi',
                $volumeQv,  // invitee_volume_qv_all +
                $sinceRank, // invitee_volume_qv_since_rank +
                $one,       // invitee_count_all +
                $one,       // invitee_count_since_rank +
                $parentId,
                $leg
            );
            $upLegInvite->execute();
        }

        // 3) Update weekly volume for binary bonus calculation
        $upWeekly->bind_param('issi', $parentId, $weekStart, $leg, $volumeQv);
        $upWeekly->execute();

        // go up
        $currentId = $parentId;
    }
}
$res->free();

$upLegStats->close();
$upLegInvite->close();
$upWeekly->close();

///////////////////////////////////////////
// 6. RANK CALCULATION LOGIC (PHP only)
//    - based on lifetime totals for now
///////////////////////////////////////////

// Rank names and requirements (indexes 0..11)
$rankNames = [
    '',                  //0
    'Manager',           //1
    'Director',          //2
    'Silver Director',   //3
    'Gold Director',     //4
    'Diamond Director',  //5
    'President',         //6
    'Consul',            //7
    'Silver Consul',     //8
    'Gold Consul',       //9
    'Diamond',           //10
    'Gold Diamond',      //11
];

$rankVolume = [ // team volume per leg (QV)
    0,
    1000,
    3000,
    10500,
    25000,
    60000,
    90000,
    250000,
    900000,
    3000000,
    8000000,
    24000000,
];

$rankInviteVolume = [ // invitees volume per leg (QV)
    0,
    100,
    200,
    400,
    800,
    1000,
    2000,
    4000,
    8000,
    16000,
    32000,
    64000,
];

// personal invitee count requirements per leg
$rankPersonalLeft  = [0, 2, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$rankPersonalRight = [0, 2, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0];

function determineRankForUser($userId, $sponsorCounts, $legStats) {
    global $rankVolume, $rankInviteVolume, $rankPersonalLeft, $rankPersonalRight;

    $left_total = $legStats['L']['total_volume_qv_all'] ?? 0;
    $right_total = $legStats['R']['total_volume_qv_all'] ?? 0;
    $left_inv_vol = $legStats['L']['invitee_volume_qv_all'] ?? 0;
    $right_inv_vol = $legStats['R']['invitee_volume_qv_all'] ?? 0;

    $left_personal = $sponsorCounts[$userId]['L'] ?? 0;
    $right_personal = $sponsorCounts[$userId]['R'] ?? 0;

    $bestRank = 0;

    for ($r = 1; $r <= 11; $r++) {
        if ($left_total  < $rankVolume[$r]) continue;
        if ($right_total < $rankVolume[$r]) continue;

        if ($left_inv_vol  < $rankInviteVolume[$r]) continue;
        if ($right_inv_vol < $rankInviteVolume[$r]) continue;

        $needL = $rankPersonalLeft[$r];
        $needR = $rankPersonalRight[$r];

        if ($needL > 0 || $needR > 0) {
            if ($left_personal  < $needL) continue;
            if ($right_personal < $needR) continue;
        }

        $bestRank = $r;
    }

    return $bestRank;
}

///////////////////////////////////////////
// 7. PERSONAL INVITE COUNTS PER LEG
///////////////////////////////////////////
echo "Computing personal invitee counts per leg..." . PHP_EOL;

// sponsorCounts[user_id]['L'|'R'] = count of personals in that leg
$sponsorCounts = [];

// We decide leg by looking at matrix_0 for each personal invitee
$sql = "
    SELECT u_child.id AS child_id,
           u_child.sponsor AS parent_id,
           m.type AS leg_type
    FROM users u_child
    JOIN matrix_0 m ON m.login = u_child.login
    WHERE u_child.sponsor > 0
";
$res = $mysqli->query($sql);
while ($row = $res->fetch_assoc()) {
    $parentId = (int)$row['parent_id'];
    $leg = ((int)$row['leg_type'] === 1 ? 'L' : 'R');
    if (!isset($sponsorCounts[$parentId])) {
        $sponsorCounts[$parentId] = ['L' => 0, 'R' => 0];
    }
    $sponsorCounts[$parentId][$leg]++;
}
$res->free();

///////////////////////////////////////////
// 8. LOAD LEG STATS INTO MEMORY
///////////////////////////////////////////
echo "Loading user_leg_stats into memory..." . PHP_EOL;

// legStats[user_id]['L'|'R'] = stats array
$legStats = [];
$res = $mysqli->query("
    SELECT user_id, leg,
           total_volume_qv_all,
           invitee_volume_qv_all
    FROM user_leg_stats
");
while ($row = $res->fetch_assoc()) {
    $uid = (int)$row['user_id'];
    $leg = $row['leg'];
    if (!isset($legStats[$uid])) $legStats[$uid] = [];
    $legStats[$uid][$leg] = [
        'total_volume_qv_all'   => (int)$row['total_volume_qv_all'],
        'invitee_volume_qv_all' => (int)$row['invitee_volume_qv_all'],
    ];
}
$res->free();

///////////////////////////////////////////
// 9. RECALCULATE RANKS FOR ALL USERS
///////////////////////////////////////////
echo "Recalculating ranks..." . PHP_EOL;

$res = $mysqli->query("SELECT id, rang FROM users ORDER BY id ASC");
$updateRankStmt = $mysqli->prepare("
    UPDATE users SET rang = ? WHERE id = ?
");
$insertHistoryStmt = $mysqli->prepare("
    INSERT INTO user_rank_history (user_id, old_rank, new_rank, reason)
    VALUES (?, ?, ?, ?)
");

$updated = 0;
while ($u = $res->fetch_assoc()) {
    $uid = (int)$u['id'];
    $oldRank = (int)$u['rang'];

    if (!isset($legStats[$uid])) {
		continue;
	}

	$userLegStats = $legStats[$uid];

	$newRank = determineRankForUser($uid, $sponsorCounts, $userLegStats);

	// if determineRankForUser returns 0 but user already has a rank > 0,
	// keep the old rank (don't downgrade everything to zero)
	if ($newRank === 0 && $oldRank > 0) {
		continue;
	}

	// OPTIONAL: If you only want to promote people (no demotions), do:
	// if ($newRank <= $oldRank) continue;

	if ($newRank !== $oldRank) {
		$updated++;
		$updateRankStmt->bind_param('ii', $newRank, $uid);
		$updateRankStmt->execute();

		$reason = "auto-migrate: recomputed from team & invitee volume (lifetime)";
		$insertHistoryStmt->bind_param('iiis', $uid, $oldRank, $newRank, $reason);
		$insertHistoryStmt->execute();
	}
}
$res->free();
$updateRankStmt->close();
$insertHistoryStmt->close();

echo "Done. Users updated with new rank: $updated" . PHP_EOL;

echo "Migration and rank recalculation finished." . PHP_EOL;
