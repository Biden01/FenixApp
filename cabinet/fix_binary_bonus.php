<?php
die();
// debug_binary_lastweek_user.php
// Debug last week's binary bonus for a given user (default: last week, user_id from GET)

include "db_connect.php"; // mysql_* + charset

// ---------- CONFIG: use the SAME arrays as in your weekly cron ----------
$rates = [0, 0.05, 0.08, 0.09, 0.12, 0.12, 0.12, 0, 0, 0, 0, 0];  // example, adjust to your real ones

$limits = array();
$limits[] = array(0, 12.5, 20, 22.5, 30);   // rang 0
$limits[] = array(0, 25, 30, 45, 60);       // 1 Manager
$limits[] = array(0, 37.5, 50, 75, 125);    // 2 Director
$limits[] = array(0, 50, 75, 100, 250);     // 3 Silver Director
$limits[] = array(0, 75, 100, 150, 500);    // 4 Gold Director
$limits[] = array(0, 100, 125, 200, 875);   // 5 Diamond Director
$limits[] = array(0, 125, 150, 250, 1000);  // 6 President
$limits[] = array(0, 150, 175, 375, 2250);  // 7 Consul
$limits[] = array(0, 175, 200, 500, 3000);  // 8 Silver Consul
$limits[] = array(0, 200, 250, 750, 3750);  // 9 Gold Consul
$limits[] = array(0, 250, 500, 1250, 4500); // 10 Diamond
$limits[] = array(0, 500, 1250, 2500, 5000);// 11 Gold Diamond

// ---------- Helpers ----------
function q($sql) {
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$sql."\n");
    }
    return $res;
}

function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// ---------- Input: user_id + week ----------
$targetUserId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 114; // default 114
$weekParam    = isset($_GET['week']) ? trim($_GET['week']) : '';       // e.g. "202447"

// Find the latest binarybonus row for this user
$targetYW = null;
if ($weekParam !== '') {
    $targetYW = (int)$weekParam;   // explicit override
} else {
    $resBBLast = q("
        SELECT YEARWEEK(post_date,1) AS yw
        FROM binarybonus
        WHERE user_id=".$targetUserId."
        ORDER BY post_date DESC
        LIMIT 1
    ");
    if (mysql_num_rows($resBBLast) > 0) {
        $rowLast = mysql_fetch_assoc($resBBLast);
        $targetYW = (int)$rowLast['yw'];
    } else {
        // fallback: previous week
        $resWeekNow = q("SELECT YEARWEEK(CURDATE(),1) AS yw");
        $rowWN      = mysql_fetch_assoc($resWeekNow);
        $currentYW  = (int)$rowWN['yw'];
        $targetYW   = $currentYW - 1;
    }
}


// ---------- Load user ----------
$resU = q("SELECT * FROM users WHERE id=".$targetUserId." LIMIT 1");
if (mysql_num_rows($resU) == 0) {
    die("User ID ".$targetUserId." not found.\n");
}
$user = mysql_fetch_assoc($resU);

$userLogin = $user['login'];
$userRang  = (int)$user['rang'];
$userPlan  = (int)$user['status2']; // plan for binary %

// ---------- Build binary children (for BFS) ----------
$children = [];    // children[parent_id] = [child_id,...]
$rootLegs = [];    // rootLegs[parent_id][leg] = user_id

$resBT = q("SELECT user_id, parent_id, leg FROM binary_tree");
while ($row = mysql_fetch_assoc($resBT)) {
    $uid = (int)$row['user_id'];
    $pid = (int)$row['parent_id'];
    $leg = (int)$row['leg'];

    if (!isset($children[$pid])) {
        $children[$pid] = [];
    }
    $children[$pid][] = $uid;

    if (!isset($rootLegs[$pid])) {
        $rootLegs[$pid] = [];
    }
    $rootLegs[$pid][$leg] = $uid;
}

// ---------- Get left/right root children ----------
$leftRoot  = null;
$rightRoot = null;
if (isset($rootLegs[$targetUserId][1])) {
    $leftRoot = $rootLegs[$targetUserId][1];
}
if (isset($rootLegs[$targetUserId][2])) {
    $rightRoot = $rootLegs[$targetUserId][2];
}

// ---------- BFS down each leg, collecting all nodes ----------
$leftNodes  = [];
$rightNodes = [];

if ($leftRoot !== null) {
    $queue = [$leftRoot];
    while ($queue) {
        $node = array_pop($queue);
        if (!in_array($node, $leftNodes, true)) {
            $leftNodes[] = $node;
        }
        if (isset($children[$node])) {
            foreach ($children[$node] as $ch) {
                $queue[] = $ch;
            }
        }
    }
}

if ($rightRoot !== null) {
    $queue = [$rightRoot];
    while ($queue) {
        $node = array_pop($queue);
        if (!in_array($node, $rightNodes, true)) {
            $rightNodes[] = $node;
        }
        if (isset($children[$node])) {
            foreach ($children[$node] as $ch) {
                $queue[] = $ch;
            }
        }
    }
}

// ---------- Helper: compute weekly QV per list of nodes ----------
function compute_week_qv_for_nodes($nodes, $targetYW) {
    $details = []; // [user_id, login, qv]
    $total   = 0.0;

    if (empty($nodes)) return [$total, $details];

    foreach ($nodes as $uid) {
        $uid = (int)$uid;

        // 1) get login for this user
        $resLogin = q("SELECT login FROM users WHERE id=".$uid." LIMIT 1");
        if (mysql_num_rows($resLogin) == 0) {
            continue;
        }
        $rowLogin = mysql_fetch_assoc($resLogin);
        $login    = $rowLogin['login'];

        // 2) sum line in m_transfer by user_login (like old cron), NO product filter
        $res = q("
            SELECT COALESCE(SUM(line),0) AS qv
            FROM m_transfer
            WHERE user_login = '".$login."'
              AND YEARWEEK(sent_time,1) = ".$targetYW."
        ");

        $row = mysql_fetch_assoc($res);
        $qv  = (float)$row['qv'];

        if ($qv > 0) {
            $details[] = [
                'user_id' => $uid,
                'login'   => $login,
                'qv'      => $qv
            ];
            $total += $qv;
        }
    }

    return [$total, $details];
}
// ---------- Compute week volumes for left and right legs ----------
list($leftWeekQv, $leftDetails)   = compute_week_qv_for_nodes($leftNodes,  $targetYW);
list($rightWeekQv, $rightDetails) = compute_week_qv_for_nodes($rightNodes, $targetYW);

// ---------- Add carryover from users.leftsum/rightsum ----------
$leftTotal  = $leftWeekQv  + (float)$user['leftsum'];
$rightTotal = $rightWeekQv + (float)$user['rightsum'];

// ---------- Pair volume & expected bonus ----------
$pairQv = min($leftTotal, $rightTotal);

$rate  = isset($rates[$userPlan]) ? (float)$rates[$userPlan] : 0.0;
$limit = 0.0;
if (isset($limits[$userRang]) && isset($limits[$userRang][$userPlan])) {
    $limit = (float)$limits[$userRang][$userPlan];
}

$potentialBonus = $pairQv * $rate;
$expectedBonus  = ($potentialBonus < $limit) ? $potentialBonus : $limit;
$expectedBonus  = round($expectedBonus, 2);

// ---------- Find actual binarybonus row for that week ----------
$actualBonus   = null;
$actualLeftsum = null;
$actualRightsum= null;
$actualTotalsum= null;
$actualDate    = null;

// We assume binarybonus.post_date is some date inside that week:
$resBB = q("
    SELECT *
    FROM binarybonus
    WHERE user_id=".$targetUserId."
      AND YEARWEEK(post_date,1)=".$targetYW."
    ORDER BY post_date DESC
    LIMIT 1
");
if (mysql_num_rows($resBB) > 0) {
    $rowBB  = mysql_fetch_assoc($resBB);
    $actualBonus   = (float)$rowBB['totalkzt'];
    $actualLeftsum = (float)$rowBB['leftsum'];
    $actualRightsum= (float)$rowBB['rightsum'];
    $actualTotalsum= (float)$rowBB['totalsum'];
    $actualDate    = $rowBB['post_date'];
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Debug Binary Last Week – User <?= esc($userLogin) ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #eee; }
        h2 { margin-top: 0; }
        .left  { background: #e8f5e9; }
        .right { background: #e3f2fd; }
        .diff { color: red; font-weight:bold; }
        .ok   { color: green; font-weight:bold; }
    </style>
</head>
<body>

<h2>Проверка бинарного бонуса за неделю <?= $targetYW ?> для пользователя #<?= (int)$user['id'] ?> (<?= esc($userLogin) ?>)</h2>

<form method="get">
    <label>User ID:
        <input type="text" name="user_id" value="<?= (int)$targetUserId ?>">
    </label>
    &nbsp;Week (YEARWEEK, опц.): 
    <input type="text" name="week" value="<?= esc($weekParam) ?>" placeholder="<?= $targetYW ?>">
    <button type="submit">Показать</button>
</form>

<h3>Сводка пользователя</h3>
<table>
    <tr><th>ID</th><td><?= (int)$user['id'] ?></td></tr>
    <tr><th>Логин</th><td><?= esc($userLogin) ?></td></tr>
    <tr><th>Ранг</th><td><?= (int)$userRang ?></td></tr>
    <tr><th>План (status2)</th><td><?= (int)$userPlan ?></td></tr>
    <tr><th>Хвост слева (users.leftsum)</th><td><?= (float)$user['leftsum'] ?></td></tr>
    <tr><th>Хвост справа (users.rightsum)</th><td><?= (float)$user['rightsum'] ?></td></tr>
</table>

<h3>Объем за неделю по веткам (прямо из структуры)</h3>
<table>
    <tr>
        <th></th>
        <th>Объем недели (из покупок)</th>
        <th>+ хвост</th>
        <th>Итого на неделю</th>
    </tr>
    <tr class="left">
        <td>Левая ветка</td>
        <td><?= $leftWeekQv ?></td>
        <td><?= (float)$user['leftsum'] ?></td>
        <td><?= $leftTotal ?></td>
    </tr>
    <tr class="right">
        <td>Правая ветка</td>
        <td><?= $rightWeekQv ?></td>
        <td><?= (float)$user['rightsum'] ?></td>
        <td><?= $rightTotal ?></td>
    </tr>
    <tr>
        <th>Пара QV (min)</th>
        <td colspan="3"><?= $pairQv ?></td>
    </tr>
</table>

<h3>Расчет бинарного бонуса</h3>
<table>
    <tr><th>Rate (по плану)</th><td><?= $rate ?></td></tr>
    <tr><th>Лимит (rang/plan)</th><td><?= $limit ?></td></tr>
    <tr><th>Потенциальный бонус = пара * rate</th><td><?= $pairQv * $rate ?></td></tr>
    <tr><th>Ожидаемый бонус (с учетом лимита)</th><td><?= $expectedBonus ?></td></tr>
</table>

<h3>Фактический бинарный бонус из таблицы binarybonus</h3>
<?php if ($actualBonus === null): ?>
    <p>Для этой недели записи в binarybonus не найдено.</p>
<?php else: ?>
<table>
    <tr><th>post_date</th><td><?= esc($actualDate) ?></td></tr>
    <tr><th>totalsum (пара QV)</th><td><?= $actualTotalsum ?></td></tr>
    <tr><th>leftsum (хвост после пары)</th><td><?= $actualLeftsum ?></td></tr>
    <tr><th>rightsum (хвост после пары)</th><td><?= $actualRightsum ?></td></tr>
    <tr><th>totalkzt (фактический бонус)</th><td><?= $actualBonus ?></td></tr>
</table>

<p>
    <?php if (abs($actualBonus - $expectedBonus) < 0.0001): ?>
        <span class="ok">OK: фактический бонус совпадает с расчетным.</span>
    <?php else: ?>
        <span class="diff">ОШИБКА: фактический бонус (<?= $actualBonus ?>) отличается от расчетного (<?= $expectedBonus ?>).</span>
    <?php endif; ?>
</p>
<?php endif; ?>

<h3>Детализация – покупки за неделю по левой ветке</h3>
<table>
    <tr>
        <th>User ID</th>
        <th>Логин</th>
        <th>QV за неделю</th>
    </tr>
    <?php foreach ($leftDetails as $d): ?>
    <tr class="left">
        <td><?= (int)$d['user_id'] ?></td>
        <td><?= esc($d['login']) ?></td>
        <td><?= (float)$d['qv'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Детализация – покупки за неделю по правой ветке</h3>
<table>
    <tr>
        <th>User ID</th>
        <th>Логин</th>
        <th>QV за неделю</th>
    </tr>
    <?php foreach ($rightDetails as $d): ?>
    <tr class="right">
        <td><?= (int)$d['user_id'] ?></td>
        <td><?= esc($d['login']) ?></td>
        <td><?= (float)$d['qv'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<p>
    <strong>Важно:</strong> бинарный бонус зависит от <u>покупок в ветках</u>, а не от того, приглашал ли лично этот пользователь кого-то на этой неделе. 
    Здесь вы видите всех людей в его левой/правой ветке, которые покупали на этой неделе, и их QV.
</p>

</body>
</html>
