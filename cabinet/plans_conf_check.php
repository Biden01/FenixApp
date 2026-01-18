<?php

$title = 'Маркет';
include('header.php');
require_once 'constants.php';
require_once 'binary_helpers.php';
include_once 'rank_helpers.php';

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
        $safeLogin = intval(mysql_real_escape_string($currentLogin));
        $resNode = mysql_query("SELECT parent_id, leg FROM binary_tree WHERE user_id=".$safeLogin." LIMIT 1");
        if (!$resNode || mysql_num_rows($resNode) == 0) {
            // no binary parent -> reached root
            break;
        }
        $nodeRow   = mysql_fetch_assoc($resNode);
        $sponsorId = intval($nodeRow['parent_id']); // parent user.id
        $type      = intval($nodeRow['leg']);    // 1 = left, 2 = right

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

    $amount = $amounts[$product_id+1];

    if ($flag_c) {
        if (($row['akwa'] - $amount) >= 0) {

            $sponsor_id = intval($row['sponsor']);   // users.id
			$product_sponsor = mysql_result(mysql_query("select status from users where id=".$sponsor_id),0);
            $resSponsorNode = mysql_query("SELECT * FROM binary_tree WHERE user_id=".$sponsor_id." LIMIT 1");
            if (mysql_num_rows($resSponsorNode) == 0) {
                $message = '<div class="alert alert-danger">Ваш спонсор еще не совершил покупку.</div>';
            } else {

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

                // 2) Place buyer into binary_tree (if not already there)
                //    preferred leg comes from users.child: 1 = left, 2 = right
                $preferred_leg = ($row['child'] == 1) ? 1 : 2;
                $buyer_id      = intval($row['id']);
                $initial_qv    = $qu[$product_id+1];  // plan QV

				/*$sponsorId = (int)$row['sponsor'];

				$posInfo = find_free_position_strict_leg($sponsorId, $preferred_leg);
				if ($posInfo === false) {
					// handle error
				} else {
					$parentId = (int)$posInfo['parent_id'];
					$position = $posInfo['position']; // 'L' or 'R'

					mysql_query("
						INSERT INTO binary_tree (user_id, parent_id, position)
						VALUES (".$buyer_id.", ".$parentId.", '".$position."')
					");
				}*/
                ensure_binary_node_for_user($buyer_id, $sponsor_id, $preferred_leg, $initial_qv);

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

                // 3) Line matrix record (matrix_s)
                mysql_query("
                    INSERT INTO matrix_s (login, login_id, sponsor, status, revenue, post_time)
                    VALUES ('".$_SESSION['login']."', ".$row['id'].", ".$row['sponsor'].", ".($product_id+1).", $qv, '$datetime')
                ");
				
                // 4) NEW: event-based binary volume + rank + weekly stats
				update_ranks_for_purchase($buyer_id, $qv, $sent_time);
				update_binary_stats_on_purchase($row['id'], $qv, $datetime);
                //processPurchaseEvent($row['id'], $row['login'], $qv, $datetime);

                $message = '<div class="alert alert-success">Вы успешно совершили покупку.</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">У Вас недостаточно средств для покупки.</div>';
        }
    }

    echo $message;
}
?>

?>

<script>
	
function confirmPurchase() {
  swal.fire({
                        title: "Вы уверены, что хотите заказать данный пакет?\n\n" +
    "После заказа возврат денежных средств невозможен.\n" +
    "Вы подтверждаете покупку товара и согласие со сроками поставки.",
                        type: "warning",
                        showCancelButton: false,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Да, подтверждаю!",
                        closeOnConfirm: false,
	  					timer: 10000
                    },
function(){
  swal("Deleted!", "Your imaginary file has been deleted.", "success");
});
  /*return confirm(
    "Вы уверены, что хотите заказать данный пакет?\n\n" +
    "После заказа возврат денежных средств невозможен.\n" +
    "Вы подтверждаете покупку товара и согласие со сроками поставки."
  );*/
}

$('#sa-payconfirm').on('click',function(e){
                    e.preventDefault();
                    var form = $('.form1');
                    swal.fire({
                        title: "Are you sure?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, submit it!",
                        closeOnConfirm: false
                    }, function(isConfirm){
                    		console.log("sdfsf");
                        if (isConfirm) form.submit();
                    });
                });
</script>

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
								<h4 class="mb-sm-0">Маркет</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Маркет</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->

					<div class="row justify-content-center mt-4">
                        <div class="col-lg-5">
                            <div class="text-center mb-4 mt-5">
                                <h4 class="fw-semibold fs-22">Маркет</h4>
								<?= $message ?>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->

                    <div class="row">
						<div class="col-xxl-3 col-lg-6">
							<div class="card pricing-box">
								<div class="card-body p-4 m-2">
									<div class="d-flex align-items-center">
										<div class="flex-grow-1">
											<h5 class="mb-1 fw-semibold">Start</h5>
										</div>
										<div class="avatar-sm">
											<div class="avatar-title bg-light rounded-circle text-primary">
												<i class="ri-book-mark-fill fs-20"></i>
											</div>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<div class="pt-4">
											<h2>25200 <sup><small>тг</small></sup></h2>
										</div>
										<div class="pt-4 ms-3">
											<h4><span class="badge bg-success"><?= $qu[1] ?> QV</span></h4>
										</div>
									</div>
									<hr class="my-4 text-muted">
									<div>
										<ul class="list-unstyled text-muted vstack gap-3">
											<li>
												<div class="d-flex">
													<div class="flex-shrink-0 text-success me-1">
														<i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
													</div>
													<div class="flex-grow-1">
														<b>1</b> упаковка на выбор
													</div>
												</div>
											</li>
										</ul>
										<form method="post" action="plans.php">
										<div class="mt-4">
											<div class="card-body p-3">
                  <img src="../assets/images/alert/model.png" alt="alert" class="img-fluid model_img" id="sa-confirm" />
                </div>
											<input type="hidden" name="product_id" value="0">
											<input type="button" name="sub_pay" onclick="return confirmPurchase();" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 0)?' disabled':'' ?>/>
											<!--<a onclick="pay(25200, 'Client')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 0)?' disabled':'' ?>>Оплатить картой</a>-->
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін!
 Өйткені товарды сатып алып жатырғанымды растаймын!
Жеткізіп беру уақыт талаптарымен толықтай келісемін!<br/>
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки!
											</div>
										</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!--end col-->
						<div class="col-xxl-3 col-lg-6">
							<div class="card pricing-box">
								<div class="card-body p-4 m-2">
									<div class="d-flex align-items-center">
										<div class="flex-grow-1">
											<h5 class="mb-1 fw-semibold">Standard</h5>
										</div>
										<div class="avatar-sm">
											<div class="avatar-title bg-light rounded-circle text-primary">
												<i class="ri-bookmark-3-fill fs-20"></i>
											</div>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<div class="pt-4">
											<h2>50400 <sup><small>тг</small></sup></h2>
										</div>
										<div class="pt-4 ms-3">
											<h4><span class="badge bg-success"><?= $qu[2] ?> QV</span></h4>
										</div>
									</div>
									<hr class="my-4 text-muted">
									<div>
										<ul class="list-unstyled text-muted vstack gap-3">
											<li>
												<div class="d-flex">
													<div class="flex-shrink-0 text-success me-1">
														<i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
													</div>
													<div class="flex-grow-1">
														<b>2</b> упаковки на выбор
													</div>
												</div>
											</li>
										</ul>
										<form method="post" action="plans.php" id="form1">
										<div class="mt-4">
											<input type="hidden" name="product_id" value="1">
											<input type="submit" name="sub_pay" onclick="return confirmPurchase();" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 1)?' disabled':'' ?>/>
											<!--<a onclick="pay(50400, 'Start')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 1)?' disabled':'' ?>>Оплатить картой</a>-->
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін!
 Өйткені товарды сатып алып жатырғанымды растаймын!
Жеткізіп беру уақыт талаптарымен толықтай келісемін!<br/>
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки!
											</div>
										</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!--end col-->
						<div class="col-xxl-3 col-lg-6">
							<div class="card pricing-box">
								<div class="card-body p-4 m-2">
									<div class="d-flex align-items-center">
										<div class="flex-grow-1">
											<h5 class="mb-1 fw-semibold">Business</h5>
										</div>
										<div class="avatar-sm">
											<div class="avatar-title bg-light rounded-circle text-primary">
												<i class="ri-price-tag-2-fill fs-20"></i>
											</div>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<div class="pt-4">
											<h2>100800 <sup><small>тг</small></sup></h2>
										</div>
										<div class="pt-4 ms-3">
											<h4><span class="badge bg-success"><?= $qu[3] ?> QV</span></h4>
										</div>
									</div>
									<hr class="my-4 text-muted">
									<div>
										<ul class="list-unstyled text-muted vstack gap-3">
											<li>
												<div class="d-flex">
													<div class="flex-shrink-0 text-success me-1">
														<i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
													</div>
													<div class="flex-grow-1">
														<b>4</b> упаковки на выбор
													</div>
												</div>
											</li>
										</ul>
										<form method="post" action="plans.php">
										<div class="mt-4">
											<input type="hidden" name="product_id" value="2">
											<input type="submit" name="sub_pay" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 2)?' disabled':'' ?>/>
											<!--<a onclick="pay(100800, 'Business')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 2)?' disabled':'' ?>>Оплатить картой</a>-->
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін!
 Өйткені товарды сатып алып жатырғанымды растаймын!
Жеткізіп беру уақыт талаптарымен толықтай келісемін!<br/>
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки!
											</div>
										</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!--end col-->
						<div class="col-xxl-3 col-lg-6">
							<div class="card pricing-box">
								<div class="card-body p-4 m-2">
									<div class="d-flex align-items-center">
										<div class="flex-grow-1">
											<h5 class="mb-1 fw-semibold">VIP</h5>
										</div>
										<div class="avatar-sm">
											<div class="avatar-title bg-light rounded-circle text-primary">
												<i class="ri-medal-fill fs-20"></i>
											</div>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<div class="pt-4">
											<h2>201600 <sup><small>тг</small></sup></h2>
										</div>
										<div class="pt-4 ms-3">
											<h4><span class="badge bg-success"><?= $qu[4] ?> QV</span></h4>
										</div>
									</div>
									<hr class="my-4 text-muted">
									<div>
										<ul class="list-unstyled text-muted vstack gap-3">
											<li>
												<div class="d-flex">
													<div class="flex-shrink-0 text-success me-1">
														<i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
													</div>
													<div class="flex-grow-1">
														<b>8</b> упаковки на выбор
													</div>
												</div>
											</li>
										</ul>
										<form method="post" action="plans.php">
										<div class="mt-4">
											<input type="hidden" name="product_id" value="3">
											<input type="submit" name="sub_pay" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 3)?' disabled':'' ?>/>
											<!--<a onclick="pay(201600, 'VIP')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 3)?' disabled':'' ?>>Оплатить картой</a>-->
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін!
 Өйткені товарды сатып алып жатырғанымды растаймын!
Жеткізіп беру уақыт талаптарымен толықтай келісемін!<br/>
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки!
											</div>
										</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!--end col-->
					</div>

                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->
<script src="https://widget.tiptoppay.kz/bundles/widget.js"></script>
<script
  src="https://code.jquery.com/jquery-3.7.0.min.js"
  integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g="
  crossorigin="anonymous"></script>
<script>
 this.pay = function (amount, plan) {
 var widget = new tiptop.Widget();
    widget.pay('auth', // или 'charge
        { //options
            publicId: 'pk_dd94d728cd436960df4ddb13935f6', //id из личного кабинета
            description: 'Пакет '+plan+' в Fenix International', //назначение
            amount: amount, //сумма
            currency: 'KZT', //валюта
            accountId: '<?= $row['login'] ?>', //идентификатор плательщика (необязательно)
            email: '<?= $row['email'] ?>', //email плательщика (необязательно)
            skin: "mini", //дизайн виджета (необязательно),
			autoClose: 3,
			data: {
				plan: plan
			}
        },
        {
            onSuccess: function (options) { // success
                //действие при успешной оплате
				$.ajax({
					type: "POST",
					url: "order_paid.php",
					data: { 
						amount: options.amount, 
						user_id: options.accountId, 
						plan: options.plan
					},
					success: function(result) {
						console.log("success payment");
					},
					error: function(result) {
						console.log("internal error in processing the payment");
					}
				});
            },
            onFail: function (reason, options) { // fail
                //действие при неуспешной оплате
            },
            onComplete: function (paymentResult, options) { //Вызывается как только виджет получает от api.cloudpayments ответ с результатом транзакции.
                //например вызов вашей аналитики
            }
        }
    );
};
	
</script>
<?php
include("footer.php");
?>