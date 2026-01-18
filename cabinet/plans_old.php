<?php

$title = 'Маркет';
include('header.php');

$flag = false;
$message = "";

$flag_c = true;

if (isset($_POST['sub_pay'])) {
	$now = time(); // or your date as well
	$date = date('Y-m-d H:i:s');
	$product_id = intval($_POST['product_id']);

	/*if ($product_id == 0) {
		if (count($choices) != 2) {
			$flag_c = false;
			$message = "Вы должны выбрать две продукции из четырех.";
		}
	}*/
	$amount = $amounts[$product_id+1];
	if ($flag_c) {
		if (($row['akwa'] - $amount)>=0) {
			$res = mysql_query("select * from matrix_v where login_id=".$row['sponsor']);
			$product_sponsor = mysql_result(mysql_query("select status from users where id=".$row['sponsor']),0);
			if (mysql_num_rows($res) > 0) {	
				//if ($product_id > 2 || $product_id == 0) {
					$kk = 0; $k_count = pow(2,$product_id);
					while ($kk < $k_count) {
						$code = rand(100000,999999);
						$res_k = mysql_query("select code from konkurs where code='".$code."'");
						if (mysql_num_rows($res_k) == 0) {
							mysql_query("insert into konkurs (user_id, code, status, post_time) values (".$row['id'].", '".$code."', 0, '".$date."')");
							$kk++;
						}
					}
				//}
				$bonus = ($qu[$product_id+1]*$bonus_rates[$product_sponsor]);
				mysql_query("update users set ref_bon = ref_bon+".$bonus.", totalbonus=totalbonus+".($bonus*0.9).", deposit=deposit+".($bonus*0.1)." where id=".$row['sponsor']);
				mysql_query("insert into m_transfer ( login_id, amount, line, status, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".$bonus.", '".$qu[$product_id+1]."', ".($product_id+1).", '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') ");
				$row2 = mysql_fetch_array($res);
				$x = $row2['login'];
				//$x2 = "admin";
				$id = $row2['user_id'];
				$flag_x = false;
				while (!$flag_x) {
					if ($row['child'] == 1) $id = $id*2; else $id = $id*2+1;
					//$x2 = $x;
					$res_x = mysql_query("select login from matrix_v where user_id = ".$id);
					if (mysql_num_rows($res_x) == 0) $flag_x = true;
				}
				$welcomebonus = 0;
				mysql_query("update users set akwa = akwa-".$amount."+".$welcomebonus.", status=".($product_id+1).", status2=".($product_id+1).", paid_time='".date('Y-m-d H:i:s')."', reset_time='".date('Y-m-d', strtotime('+7 days'))."' where login='".$row['login']."'");
				mysql_query("insert into matrix_v (login, login_id, user_id, amount) values ('".$row['login']."', ".$row['id'].", ".$id.", ".$qu[$product_id+1].")");
				$directs = mysql_result(mysql_query("select count(*) from matrix_s where sponsor=".$row['sponsor']), 0);
				mysql_query("insert into matrix_s (login, login_id, sponsor, status, revenue, post_time) values ('".$_SESSION['login']."', ".$row['id'].", ".$row['sponsor'].", ".($product_id+1).", ".$qu[$product_id+1].", '".date('Y-m-d H:i:s')."')");
				//QuickStart
				/*$res_s = mysql_query("select * from users where id=".$row['sponsor']);
				$row_s = mysql_fetch_array($res_s);
				$totalbbs = 0;
				$weektime = new DateTime($row_s['reset_time']);
				$date = $weektime->add(new DateInterval('P7D'));
				$weektime = $date->format('Y-m-d H:i:s');
				$resw = mysql_query("select distinct user_id, status, user_login from m_transfer where login_id=".$row_s['id']." and sent_time>='".$row_s['reset_prev_time']."' and sent_time<='".$row_s['reset_time']."' order by id desc");
				$partners = mysql_num_rows($resw);
				//echo $partners.' '.$weektime.'<br>';
				if ($partners >= 3) {
					$bbs = 0;
					$n = 3 * intval($partners/3);
					$k = 0;
					while ($roww = mysql_fetch_array($resw)) {
						$k++;
						$bbs += $quickstart[$roww['status']];
						if ($k >= $n) break;
					}
					$totalbbs += $bbs;
					mysql_query("insert into bbs (user_id, amount, partners, post_time) values (".$row_s['id'].", ".$bbs.", ".$n.", '".date("Y-m-d H:i:s")."')");	
					mysql_query("update users set akwa=akwa+".$bbs.", reset_prev_time='".date("Y-m-d H:i:s")."', reset_time='".date("Y-m-d H:i:s", strtotime('+7 days'))."' where id=".$row_s['id']);
				}*/
				//End QuickStart
				$sponsor = $row['sponsor'];
				$flag_s = true;
				while ($sponsor > 0 && $flag_s) {			
					$res_sponsor = mysql_query("select * from users where id=".$sponsor);
					if (mysql_num_rows($res_sponsor) > 0) {
						$row_sponsor = mysql_fetch_array($res_sponsor);
						/*$eligible = 0;
						$resx = mysql_query("select status from users where sponsor=".$sponsor." order by status desc, id asc limit 0,3");
						while ($rowx = mysql_fetch_array($resx)) {
							if ($rowx['status'] >= $row_sponsor['status']) $eligible++;	
						}
						if ($eligible == 3) {// && ($row_sponsor['revenue']+$bls[$product_id+1])>=$milestones[$row_sponsor['status']+1]) {
							mysql_query("update matrix_s set revenue=revenue+".$qu[$product_id+1].", status=status+1 where login_id=".$sponsor);
							mysql_query("update users set revenue=revenue+".$qu[$product_id+1].", status=status+1 where id=".$sponsor);
							mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$sponsor.", ".$row_sponsor['status'].", ".($row_sponsor['status']+1).", '".date('Y-m-d H:i:s')."')");
						}
						else {
							mysql_query("update matrix_s set revenue=revenue+".$qu[$product_id+1]." where login_id=".$sponsor);
							mysql_query("update users set revenue=revenue+".$qu[$product_id+1]." where id=".$sponsor);
						}*/
						$sponsor = $row_sponsor['sponsor'];
					}
					else $flag_s = false;
				}										
						
				//}
				
				/*
				$i = 0; $n = 1; $flag_m = false;
				$sponsor[0] = $row['sponsor'];
				while ($sponsor[$i]!=0 && $i<$n && !$flag_m) {
					$result_x = mysql_query("select login_id from matrix_s where sponsor='".$sponsor[$i]."' order by id asc");
					if (mysql_num_rows($result_x)<3) {	
						$res_xyz = mysql_query("select user_id from matrix_s where login='".$row['login']."'");
						if (mysql_num_rows($res_xyz) == 0) {
							mysql_query("insert into matrix_s (login, login_id, sponsor, post_time) values ('".$_SESSION['login']."', ".$row['id'].", ".$sponsor[$i].", '".date('Y-m-d H:i:s')."')");
							$flag_m = true;
						}
						else {
							$message = 'Вы уже совершали покупку.';
							break;
						}
					}
					else {
						while ($row_x = mysql_fetch_array($result_x)) {
							$sponsor[] = $row_x['login_id'];
							$n++;
						}
					}
					$i++;
				}*/
				$flag = true;
				$row['status'] = ($product_id+1);
				$message = '<div class="alert alert-success">Вы успешно совершили покупку.</div>';
				//header("Location: withdrawn.php");
				//die();
			} 
			else $message = '<div class="alert alert-danger">Ваш спонсор еще не совершил покупку.</div>';
		} 
		else $message = '<div class="alert alert-danger">У Вас недостаточно средств для покупки.</div>';
	}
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
											<h5 class="mb-1 fw-semibold">Client</h5>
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
											<input type="hidden" name="product_id" value="0">
											<input type="submit" name="sub_pay" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 0)?' disabled':'' ?>/>
											<a onclick="pay(25200, 'Client')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 0)?' disabled':'' ?>>Оплатить картой</a>
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін Өйткені товарды сатып алып жатырғанымды растаймын. Жеткізіп беру уақыт талаптарымен толықтай келісемін
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки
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
											<h5 class="mb-1 fw-semibold">Start</h5>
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
										<form method="post" action="plans.php">
										<div class="mt-4">
											<input type="hidden" name="product_id" value="1">
											<input type="submit" name="sub_pay" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 1)?' disabled':'' ?>/>
											<a onclick="pay(50400, 'Start')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 1)?' disabled':'' ?>>Оплатить картой</a>
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін Өйткені товарды сатып алып жатырғанымды растаймын. Жеткізіп беру уақыт талаптарымен толықтай келісемін
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки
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
											<a onclick="pay(100800, 'Business')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 2)?' disabled':'' ?>>Оплатить картой</a>
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін Өйткені товарды сатып алып жатырғанымды растаймын. Жеткізіп беру уақыт талаптарымен толықтай келісемін
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки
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
											<a onclick="pay(201600, 'VIP')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 3)?' disabled':'' ?>>Оплатить картой</a>
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін Өйткені товарды сатып алып жатырғанымды растаймын. Жеткізіп беру уақыт талаптарымен толықтай келісемін
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки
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