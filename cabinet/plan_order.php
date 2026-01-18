<?php
$title = 'Маркет';
include('header.php');
require_once 'constants.php';
require_once 'binary_helpers.php';

function get_week_monday($datetime) {
    $ts = strtotime($datetime);
    $dow = date('N', $ts); // 1 = Monday, ... 7 = Sunday
    $monday_ts = strtotime('-'.($dow-1).' days', $ts);
    return date('Y-m-d', $monday_ts);
}

function update_binary_stats_on_purchase($buyerUserId, $volume_qv, $sent_time) {
    $buyerUserId = intval($buyerUserId);
    $volume_qv   = intval($volume_qv);
    $sent_time   = $sent_time ?: date('Y-m-d H:i:s');
    $week_start  = get_week_monday($sent_time);

    // 1) Load buyer info (login & sponsor)
    $resBuyer = mysql_query("SELECT id, login, sponsor FROM users WHERE id=".$buyerUserId." LIMIT 1");
    if (!$resBuyer || mysql_num_rows($resBuyer) == 0) {
        return; // buyer not found, nothing to do
    }
    $buyerRow     = mysql_fetch_assoc($resBuyer);
    $buyerLogin   = $buyerRow['login'];
    $buyerSponsor = intval($buyerRow['sponsor']);

    // 2) Walk up the binary tree via matrix_0, using login
    $currentLogin = $buyerLogin;
    $visited      = [];
    $depth        = 0;
    $maxDepth     = 100; // just in case

    while (true) {
        $depth++;
        if ($depth > $maxDepth) {
            // fail-safe
            // error_log("update_binary_stats_on_purchase: maxDepth reached for buyer ".$buyerUserId);
            break;
        }

        if (isset($visited[$currentLogin])) {
            // cycle protection
            // error_log("update_binary_stats_on_purchase: cycle detected at login ".$currentLogin." for buyer ".$buyerUserId);
            break;
        }
        $visited[$currentLogin] = true;

        // Find this node in matrix_0 to get its parent and leg
        $safeLogin = mysql_real_escape_string($currentLogin);
        $resNode = mysql_query("SELECT sponsor, type FROM matrix_0 WHERE login='".$safeLogin."' LIMIT 1");
        if (!$resNode || mysql_num_rows($resNode) == 0) {
            // no binary parent -> reached root
            break;
        }
        $nodeRow   = mysql_fetch_assoc($resNode);
        $sponsorId = intval($nodeRow['sponsor']); // parent user.id
        $type      = intval($nodeRow['type']);    // 1 = left, 2 = right

        if ($sponsorId <= 0) {
            // reached top
            break;
        }

        // Load sponsor data (login + rang_time)
        $resSponsor = mysql_query("SELECT login, rang_time FROM users WHERE id=".$sponsorId." LIMIT 1");
        if (!$resSponsor || mysql_num_rows($resSponsor) == 0) {
            break; // broken link
        }
        $sRow     = mysql_fetch_assoc($resSponsor);
        $sLogin   = $sRow['login'];
        $rangTime = $sRow['rang_time'];

        $leg = ($type == 1) ? 'L' : 'R';

        // Determine if this volume counts "since rank" for this sponsor
        $sinceRankVol = 0;
        if (!empty($rangTime) && $rangTime != '0000-00-00 00:00:00') {
            if (strtotime($sent_time) >= strtotime($rangTime)) {
                $sinceRankVol = $volume_qv;
            }
        } else {
            // no rang_time yet -> treat like before 1st rank, you can decide:
            // either 0, or full volume. I'll use full volume here:
            $sinceRankVol = $volume_qv;
        }

        // 3) Update team volume stats for this sponsor & leg
        $sqlTeam = "
            INSERT INTO user_leg_stats
                (user_id, leg,
                 total_volume_qv_all,
                 total_volume_qv_since_rank,
                 last_purchase_at)
            VALUES
                ($sponsorId, '$leg', $volume_qv, $sinceRankVol, '".$sent_time."')
            ON DUPLICATE KEY UPDATE
                total_volume_qv_all        = total_volume_qv_all + VALUES(total_volume_qv_all),
                total_volume_qv_since_rank = total_volume_qv_since_rank + VALUES(total_volume_qv_since_rank),
                last_purchase_at           = GREATEST(IFNULL(last_purchase_at,'1970-01-01'), VALUES(last_purchase_at))
        ";
        mysql_query($sqlTeam);

        // 4) If this sponsor is *direct* sponsor of the buyer, update invitee stats (only once)
        if ($sponsorId === $buyerSponsor) {
            $sqlInv = "
                UPDATE user_leg_stats
                SET invitee_volume_qv_all        = invitee_volume_qv_all + ".$volume_qv.",
                    invitee_volume_qv_since_rank = invitee_volume_qv_since_rank + ".$sinceRankVol.",
                    invitee_count_all            = invitee_count_all + 1,
                    invitee_count_since_rank     = invitee_count_since_rank + 1
                WHERE user_id=".$sponsorId." AND leg='".$leg."'
            ";
            mysql_query($sqlInv);
        }

        // 5) Update weekly binary volume
        $sqlWeek = "
            INSERT INTO binary_weekly_volume
                (user_id, week_start_date, leg, volume_qv)
            VALUES
                ($sponsorId, '".$week_start."', '".$leg."', $volume_qv)
            ON DUPLICATE KEY UPDATE
                volume_qv = volume_qv + VALUES(volume_qv)
        ";
        mysql_query($sqlWeek);

        // 6) Move up
        $currentLogin = $sLogin;
    }
}

$flag = false;
$message = "";

$flag_c = true;

if (isset($_POST['sub_pay'])) {
    $datetime   = date('Y-m-d H:i:s');
    $product_id = intval($_POST['product_id']); // 0-based index (0..3 for 4 products)
    $flag_c     = true;
    $message    = '';

	$plan_id = $product_id + 1;
	$plan_product_choices = [
		1 => 1,
		2 => 2,
		3 => 4,
		4 => 8,
	];
	$choices_required = isset($plan_product_choices[$plan_id]) ? $plan_product_choices[$plan_id] : 0;

	$warehouse_id = intval($_POST['warehouse_id']);
	$product_ids  = isset($_POST['product_ids']) ? $_POST['product_ids'] : [];
	$product_ids  = array_filter(array_map('intval', $product_ids));

	if ($choices_required <= 0) {
		$flag_c = false;
		$message = "Неверный план.";
	}

	// validate number of chosen products
	if ($flag_c && count($product_ids) != $choices_required) {
		$flag_c = false;
		$message = "Вы должны выбрать ".$choices_required." товара(ов) для этого плана.";
	}

	// validate warehouse
	if ($flag_c && $warehouse_id <= 0) {
		$flag_c = false;
		$message = "Выберите склад.";
	}

	// check stock in chosen warehouse
	if ($flag_c) {
		foreach ($product_ids as $pid) {
			$resStock = mysql_query("
				SELECT quantity
				FROM warehouse_stock
				WHERE warehouse_id = ".$warehouse_id."
				  AND product_id = ".$pid."
				LIMIT 1
			");
			$qty = 0;
			if ($resStock && mysql_num_rows($resStock) > 0) {
				$qty = intval(mysql_result($resStock, 0, 'quantity'));
			}

			if ($qty < 1) {
				$flag_c = false;
				$message = "Недостаточно товара на складе для продукта ID ".$pid;
				break;
			}
		}
	}
    $amount = $amounts[$product_id+1];

    if ($flag_c) {
        if (($row['akwa'] - $amount) >= 0) {

            // Check that sponsor is in matrix_0 (active)
            $resSponsorMatrix = mysql_query("SELECT * FROM matrix_0 WHERE login = ".$row['sponsor']);
            $product_sponsor  = mysql_result(mysql_query("SELECT status FROM users WHERE id=".$row['sponsor']),0);

            if (mysql_num_rows($resSponsorMatrix) > 0) {

                // 1) REFERRAL BONUS for sponsor
                $qv = $qu[$product_id+1];
                $bonus = ($qv * $bonus_rates[$product_sponsor]);

                mysql_query("
                    UPDATE users
                    SET ref_bon   = ref_bon + $bonus,
                        totalbonus = totalbonus + ".($bonus*0.9).",
                        deposit    = deposit    + ".($bonus*0.1)."
                    WHERE id = ".$row['sponsor']."
                ");

                mysql_query("
                    INSERT INTO m_transfer (login_id, amount, line, status, user_login, user_id, product, sent_time)
                    VALUES (".$row['sponsor'].", $bonus, '".$qv."', ".($product_id+1).", '".$row['login']."', ".$row['id'].", 'реферальный', '$datetime')
                ");

                // 2) BINARY PLACEMENT (find place under sponsor in matrix_0)
                $child = ($row['child'] == 1) ? 1 : 2;
                $sponsorLogin = $row['sponsor'];
                $flag_x = false;

                while (!$flag_x) {
                    $res_x = mysql_query("SELECT login FROM matrix_0 WHERE type = ".$child." AND sponsor = ".$sponsorLogin);
                    if (mysql_num_rows($res_x) == 0) {
                        $flag_x = true;
                    } else {
                        $sponsorLogin = intval(mysql_result($res_x, 0));
                    }
                }

                $welcomebonus = 0;

                mysql_query("
                    UPDATE users
                    SET akwa      = akwa - $amount + $welcomebonus,
                        status    = ".($product_id+1).",
                        status2   = ".($product_id+1).",
                        paid_time = '$datetime',
                        reset_time= '".date('Y-m-d', strtotime('+7 days'))."'
                    WHERE login = '".$row['login']."'
                ");

                mysql_query("
                    INSERT INTO matrix_0 (login, sponsor, type, amount)
                    VALUES ('".$row['login']."', ".$sponsorLogin.", $child, $qv)
                ");

                // 3) Line matrix record (matrix_s)
                mysql_query("
                    INSERT INTO matrix_s (login, login_id, sponsor, status, revenue, post_time)
                    VALUES ('".$_SESSION['login']."', ".$row['id'].", ".$row['sponsor'].", ".($product_id+1).", $qv, '$datetime')
                ");

                // 4) NEW: event-based binary volume + rank + weekly stats
				update_binary_stats_on_purchase($row['id'], $qv, $datetime);
                //processPurchaseEvent($row['id'], $row['login'], $qv, $datetime);

                $message = '<div class="alert alert-success">Вы успешно совершили покупку.</div>';
            } else {
                $message = '<div class="alert alert-danger">Ваш спонсор еще не совершил покупку.</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">У Вас недостаточно средств для покупки.</div>';
        }
    }

    if ($flag_c) {
		mysql_query("START TRANSACTION");

		$user_id = intval($row['id']);
		$now     = date('Y-m-d H:i:s');
		$plan_qv = $qu[$plan_id];

		// create order header
		mysql_query("
			INSERT INTO orders (user_id, warehouse_id, plan_id, total_qv, created_at)
			VALUES (".$user_id.", ".$warehouse_id.", ".$plan_id.", ".$plan_qv.", '".$now."')
		");
		$order_id = mysql_insert_id();

		foreach ($product_ids as $pid) {
			// 1 unit each product
			mysql_query("
				INSERT INTO order_items (order_id, product_id, quantity)
				VALUES (".$order_id.", ".$pid.", 1)
			");

			// decrease stock - reserve 1 unit in this warehouse for this product
			mysql_query("
				INSERT INTO warehouse_stock (warehouse_id, product_id, quantity, reserved)
				VALUES (".$warehouse_id.", ".$pid.", 0, 1)
				ON DUPLICATE KEY UPDATE reserved = reserved + 1;
			");

			// log stock movement
			mysql_query("
				INSERT INTO stock_movements
					(product_id, warehouse_id, qty_change, movement_type, ref_type, ref_id, note, created_at)
				VALUES (
					".$pid.",
					".$warehouse_id.",
					-1,
					'reserve',
					'purchase',
					'".$user_id."',
					'Plan ".$plan_id." purchase',
					'".$now."'
				)
			");
		}

		mysql_query("COMMIT");
	}
}

$product_id = intval($_POST['product_id']); // 0-based index (0..3 for 4 products)
$plan_id = $product_id + 1;
$plan_product_choices = [
    1 => 1,
    2 => 2,
    3 => 4,
    4 => 8,
];
$choices_required = $plan_product_choices[$plan_id];

// get all active warehouses to choose from
$resWh = mysql_query("SELECT id, name FROM warehouses ORDER BY name ASC");
$warehouses = [];
while ($w = mysql_fetch_assoc($resWh)) {
    $warehouses[] = $w;
}
?>

       <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
					<div class="row">
						<div class="col-12">
							<div class="page-title-box d-sm-flex align-items-center justify-content-between">
								<h4 class="mb-sm-0">Выбор товаров</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Выбор товаров</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->

                <div class="row">

                     <div class="col-lg-12">
                        <div class="card mt-5">
                            <div class="card-header bg-success-subtle">
                                <strong class="card-title">Выбор товаров</strong>
                            </div>
                            <div class="card-body">

				<form method="post" action="plan_order.php">
					<!-- your existing plan selection stuff -->

					<input type="hidden" name="plan_id" value="<?= $plan_id ?>">

					<h4>Выберите склад</h4>
					<select name="warehouse_id" class="form-control" required>
						<option value="">-- Выберите склад --</option>
						<?php foreach ($warehouses as $w) { ?>
							<option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option>
						<?php } ?>
					</select>

					<h4>Выберите товары (<?= $choices_required ?> шт.)</h4>
					<?php
					// products are loaded AFTER warehouse is chosen via JS in a perfect world,
					// but to keep it simple we can load all products here or filter later.
					$resProd = mysql_query("
						SELECT p.id, p.name, p.sku
						FROM products p
						WHERE p.is_active = 1
						ORDER BY p.name ASC
					");
					$products = [];
					while ($p = mysql_fetch_assoc($resProd)) {
						$products[] = $p;
					}

					for ($i = 0; $i < $choices_required; $i++) { ?>
						<select name="product_ids[]"  class="form-control" required>
							<option value="">-- Выберите товар --</option>
							<?php foreach ($products as $p) { ?>
								<option value="<?= $p['id'] ?>">
									<?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['sku']) ?>)
								</option>
							<?php } ?>
						</select><br>
					<?php } ?>

					<button type="submit" name="sub_pay" class="btn btn-warning">Купить</button>
				</form>
								
						</div>
					</div>
				</div>
			</div>
					
<?php
	include("footer.php");				
?>
