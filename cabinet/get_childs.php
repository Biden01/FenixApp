<?php
include "db_connect.php";
session_start();

 // should set up mysql_* connection and charset
include "binary_helpers.php";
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

if ($_SESSION['login'] != "") {

        $userId = (int)$_SESSION['login'];
        $resU = q("SELECT * FROM users WHERE id=".$userId." LIMIT 1");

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
                   COALESCE(max(t.line),0) AS lifetime_qv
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
		$resInv = q("
            SELECT u.id, u.login, u.fio, u.child as leg,
                   0 AS lifetime_qv
            FROM users u
            WHERE u.sponsor = ".$userId." and status=0
            GROUP BY u.id, u.login, u.fio
            ORDER BY u.child ASC, u.id ASC
        ");
		while ($rowInv = mysql_fetch_assoc($resInv)) {
            $invites[] = $rowInv;
        }
    }
}

?>

    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #eee; }
        .left { background: #e8f5e9; }
        .right { background: #e3f2fd; }
        .error { color: red; margin-top: 10px; }
        .box { border:1px solid #ccc; padding:10px; margin-bottom:20px; }
        .title { font-weight:bold; margin-bottom:5px; }
        .mono { font-family: monospace; }
    </style>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Мои личники</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Моя личники</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->
					
					<div class="row justify-content-md-center">
						
						<div class="box">
    <div class="title">Личники</div>
    <table>
        <tr>
            <th>ID</th>
            <th>Логин</th>
            <th>ФИО</th>
            <th>Ветка</th>
            <th>Личный объем QV </th>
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
	</div>
						
					</div>
				
                    <!-- end row-->

                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->
<?php
include('footer.php');
?>