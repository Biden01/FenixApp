<?php
// verify_user_volumes.php
// Admin/debug tool to verify invitees & volumes for a user
include "db_connect.php";
session_start();

if ($_SESSION['login'] != '1') {
		header("Location: ../index.php");
		die();
	}

 // should set up mysql_* connection and charset
include "binary_helpers.php";
$tablePageLayout = true;
include("header.php");

function q($sql) {
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$sql."\n");
    }
    return $res;
}

// Simple helper to escape
function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Load full binary children structure (for leg volume recompute)
$children = [];            // $children[parent_id] = [child_id,...]
$rootLegs = [];            // only useful for direct children of root user
$resBT = q("SELECT user_id, parent_id, leg FROM binary_tree");
while ($row = mysql_fetch_assoc($resBT)) {
    $uid  = (int)$row['user_id'];
    $pid  = (int)$row['parent_id'];
    $leg  = (int)$row['leg'];

    if (!isset($children[$pid])) {
        $children[$pid] = [];
    }
    $children[$pid][] = $uid;

    // we will also use this later to get direct children with leg for any root
    if (!isset($rootLegs[$pid])) {
        $rootLegs[$pid] = [];
    }
    $rootLegs[$pid][$leg] = $uid;
}

// Preload lifetime QV per user (own purchases only)
$userQv = [];  // user_id => total QV of product='покупка'
$resQv = q("
    SELECT user_id, SUM(line) AS total_qv
    FROM m_transfer
    GROUP BY user_id
");
while ($row = mysql_fetch_assoc($resQv)) {
    $userQv[(int)$row['user_id']] = (float)$row['total_qv'];
}

/**
 * Compute lifetime leg volumes for a user from binary_tree + m_transfer.
 * Returns ['left_leg_qv' => ..., 'right_leg_qv' => ...]
 */
function computeLegVolumesLifetime($user_id, $children, $rootLegs, $userQv) {
    $user_id = (int)$user_id;
    $result = [
        'left_leg_qv'  => 0.0,
        'right_leg_qv' => 0.0,
    ];

    if (!isset($rootLegs[$user_id])) {
        return $result; // no children in binary tree
    }

    // LEFT LEG
    if (isset($rootLegs[$user_id][1])) {
        $leftRoot = $rootLegs[$user_id][1];
        $sum = 0.0;

        $queue = [$leftRoot];
        while (!empty($queue)) {
            $node = array_pop($queue);
            if (isset($userQv[$node])) {
                $sum += $userQv[$node];
            }
            if (isset($children[$node])) {
                foreach ($children[$node] as $ch) {
                    $queue[] = $ch;
                }
            }
        }
        $result['left_leg_qv'] = $sum;
    }

    // RIGHT LEG
    if (isset($rootLegs[$user_id][2])) {
        $rightRoot = $rootLegs[$user_id][2];
        $sum = 0.0;

        $queue = [$rightRoot];
        while (!empty($queue)) {
            $node = array_pop($queue);
            if (isset($userQv[$node])) {
                $sum += $userQv[$node];
            }
            if (isset($children[$node])) {
                foreach ($children[$node] as $ch) {
                    $queue[] = $ch;
                }
            }
        }
        $result['right_leg_qv'] = $sum;
    }

    return $result;
}


// ------------- find target user (by id or login) --------------

$user     = null;
$userId   = null;
$userErr  = '';
$summary  = null;
$legCheck = null;
$invites  = [];

if (!empty($_GET['user_id']) || !empty($_GET['login'])) {

    if (!empty($_GET['user_id'])) {
        $userId = (int)$_GET['user_id'];
        $resU = q("SELECT * FROM users WHERE id=".$userId." LIMIT 1");
    } else {
        $login = mysql_real_escape_string($_GET['login']);
        $resU  = q("SELECT * FROM users WHERE login='".$login."' LIMIT 1");
    }

    if (mysql_num_rows($resU) == 0) {
        $userErr = 'User not found';
    } else {
        $user = mysql_fetch_assoc($resU);
        $userId = (int)$user['id'];

        // --- load rank progress snapshot ---
        $resRP = q("
            SELECT *
            FROM user_rank_progress
            WHERE user_id=".$userId."
            ORDER BY user_id DESC
            LIMIT 1
        ");
        if (mysql_num_rows($resRP) > 0) {
            $summary = mysql_fetch_assoc($resRP);
        }
		
		//$new_rank = compute_new_rank(get_user_progress($userId));

        // --- recompute leg volumes lifetime from base tables ---
        $legCheck = computeLegVolumesLifetime($userId, $children, $rootLegs, $userQv);

        // --- list direct invitees with leg and lifetime QV ---
        $resInv = q("
            SELECT u.id, u.login, u.fio, bt.leg,
                   COALESCE(SUM(t.line),0) AS lifetime_qv
            FROM users u
            JOIN binary_tree bt ON bt.user_id = u.id
            LEFT JOIN m_transfer t 
                ON t.user_id = u.id
            WHERE u.sponsor = ".$userId."
            GROUP BY u.id, u.login, u.fio, bt.leg
            ORDER BY bt.leg ASC, u.id ASC
        ");
        while ($rowInv = mysql_fetch_assoc($resInv)) {
            $invites[] = $rowInv;
        }
    }
}

?>



<div class="body-wrapper">
        <div class="container-fluid">
          <div class="font-weight-medium shadow-none position-relative overflow-hidden mb-7">
            <div class="card-body px-0">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-medium  mb-0">Статистика</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="">Главная
                        </a>
                      </li>
                      <li class="breadcrumb-item text-muted" aria-current="page">Статистика</li>
                    </ol>
                  </nav>
                </div>
                <div>
              </div>
            </div>
          </div>

          <div class="row p-2">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title mb-4">Проверка личников и объемов</h2>

            <form method="get" class="row gap-3 align-items-end">
                <div class="col-auto">
                    <label class="form-label">ID пользователя:</label>
                    <input type="text" name="user_id" class="form-control" value="<?= isset($_GET['user_id']) ? esc($_GET['user_id']) : '' ?>">
                </div>
                <div class="col-auto pb-2">
                    <span>или</span>
                </div>
                <div class="col-auto">
                    <label class="form-label">Логин:</label>
                    <input type="text" name="login" class="form-control" value="<?= isset($_GET['login']) ? esc($_GET['login']) : '' ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Показать</button>
                </div>
            </form>
        </div>
    </div>

<?php if ($userErr): ?>
    <div class="error"><?= esc($userErr) ?></div>
<?php endif; ?>

<?php if ($user): ?>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="card-title text-primary">Пользователь</h5>
    <div>ID: <span class="badge bg-light text-dark border"><?= (int)$user['id'] ?></span></div>
    <div>Логин: <span class="badge bg-light text-dark border"><?= esc($user['login']) ?></span></div>
    <div>ФИО: <?= esc($user['fio']) ?></div>
    <div>Спонсор ID: <?= (int)$user['sponsor'] ?></div>
    <div>Ранг: <?= (int)$user['rang'] ?></div>
    <div>Статус: <?= (int)$user['status'] ?> / План: <?= (int)$user['status2'] ?></div>
    </div>
</div>

<?php if ($summary): ?>
<div class="card mb-3">
    <div class="card-body">
    <h5 class="card-title text-primary">Сводка user_rank_progress</h5>
    <div class="table-responsive">
	<table class="table table-striped table-hover border mb-0">
        <tr>
            <th>Ранг</th>
            <th>Время</th>
            <th>Левый обьем</th>
            <th>Правый обьем</th>
            <th>Левый обьем личников (текущий)</th>
            <th>Правый обьем личников (текущий)</th>
            <th>Общий левый обьем личников</th>
            <th>Общий правый обьем личников</th>
            <th>Личники слева</th>
            <th>Личники справа</th>
        </tr>
        <tr>
            <td><?= (int)$summary['current_rank'] ?></td>
            <td><?= esc($summary['rank_time']) ?></td>
            <td><?= (float)$summary['left_total_qv'] ?></td>
            <td><?= (float)$summary['right_total_qv'] ?></td>
            <td><?= (float)$summary['left_ref_qv'] ?></td>
            <td><?= (float)$summary['right_ref_qv'] ?></td>
            <td><?= isset($summary['left_inv_total_qv']) ? (float)$summary['left_inv_total_qv'] : 0 ?></td>
            <td><?= isset($summary['right_inv_total_qv']) ? (float)$summary['right_inv_total_qv'] : 0 ?></td>
            <td><?= (int)$summary['left_ref_count'] ?></td>
            <td><?= (int)$summary['right_ref_count'] ?></td>
        </tr>
    </table>
	</div>
</div>
<?php endif; ?>

<?php if ($legCheck): ?>
<div class="card mb-3">
    <div class="card-body">
    <h5 class="card-title text-primary">Проверка объемов веток (lifetime, из binary_tree + m_transfer)</h5>
    <div class="table-responsive">
    <table class="table table-bordered">
        <tr>
            <th></th>
            <th>Расчитано (эта стр.)</th>
            <th>Из user_rank_progress</th>
        </tr>
        <tr>
            <td>Левая ветка, QV (lifetime)</td>
            <td><?= (float)$legCheck['left_leg_qv'] ?></td>
            <td><?= $summary ? (float)$summary['left_total_qv'] : '-' ?></td>
        </tr>
        <tr>
            <td>Правая ветка, QV (lifetime)</td>
            <td><?= (float)$legCheck['right_leg_qv'] ?></td>
            <td><?= $summary ? (float)$summary['right_total_qv'] : '-' ?></td>
        </tr>
    </table>
    </div>
    <small class="text-muted">
        Если цифры слева и справа совпадают (или почти, если были старые ошибки),
        значит структура и user_rank_progress согласованы.
    </small>
    </div>
</div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="card-title text-primary">Личники (direct invitees) с разбивкой по веткам</h5>
    <div class="table-responsive">
    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <th>Логин</th>
            <th>ФИО</th>
            <th>Ветка</th>
            <th>Личный объем QV (покупка, lifetime)</th>
        </tr>
        <?php
        $sumLeftInvQv  = 0.0;
        $sumRightInvQv = 0.0;
        $cntLeftInv    = 0;
        $cntRightInv   = 0;
        foreach ($invites as $inv) {
            $cls = ($inv['leg'] == 1) ? 'left' : 'right';
            $qv  = (float)$inv['lifetime_qv'];
            if ($inv['leg'] == 1) {
                $sumLeftInvQv += $qv;
                $cntLeftInv++;
            } elseif ($inv['leg'] == 2) {
                $sumRightInvQv += $qv;
                $cntRightInv++;
            }
            echo "<tr class='".$cls."'>";
            echo "<td>".(int)$inv['id']."</td>";
            echo "<td>".esc($inv['login'])."</td>";
            echo "<td>".esc($inv['fio'])."</td>";
            echo "<td>".($inv['leg'] == 1 ? 'левая' : 'правая')."</td>";
            echo "<td>".$qv."</td>";
            echo "</tr>";
        }
        ?>
        <tr>
            <th colspan="3">Итого по личникам</th>
            <th>Левая / Правая</th>
            <th>
                Левая: <?= $sumLeftInvQv ?> QV (<?= $cntLeftInv ?> чел.)<br>
                Правая: <?= $sumRightInvQv ?> QV (<?= $cntRightInv ?> чел.)
            </th>
        </tr>
        <?php if ($summary): ?>
        <tr>
            <th colspan="4">Из user_rank_progress (lifetime invitee QV)</th>
            <th>
                Левая: <?= isset($summary['left_inv_total_qv']) ? (float)$summary['left_inv_total_qv'] : 0 ?> QV (<?= (int)$summary['left_ref_count'] ?> чел.)<br>
                Правая: <?= isset($summary['right_inv_total_qv']) ? (float)$summary['right_inv_total_qv'] : 0 ?> QV (<?= (int)$summary['right_ref_count'] ?> чел.)
            </th>
        </tr>
        <?php endif; ?>
    </table>
    </div>
    <small class="text-muted">
        Здесь вы видите всех личников пользователя, к какой ветке они относятся,
        и сколько QV они лично сделали (по product='покупка').
        Итоги по QV и количеству можно сравнить с значениями из user_rank_progress.
    </small>
    </div>
</div>

<?php endif; // if $user ?>

<?php 
	include("footer.php");
?>
