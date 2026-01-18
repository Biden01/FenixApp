<?php
session_start();
/*if (!isset($_SESSION['phone'])) {
	echo '<script>alert("Перед покупкой нужно авторизоваться");</script>';
	header("Location: admin/login.php");
	die();
}*/

include("header.php");

$flag = false;
$res = mysql_query("select * from users where login='".$_SESSION['login']."'");
$row = mysql_fetch_array($res);

if (isset($_POST['sub_btn'])) {
	if ($_POST['r_fio']!="" && $_POST['r_phone']!="" && $_POST['r_address']!="" && $_POST['r_city']!="") {
		$fio = mysql_real_escape_string($_POST['r_fio']);
		$phone = mysql_real_escape_string($_POST['r_phone']);
		$address = mysql_real_escape_string($_POST['r_address']);
		$city = mysql_real_escape_string($_POST['r_city']);
		$country = mysql_real_escape_string($_POST['r_country']);
		$zipcode = mysql_real_escape_string($_POST['r_zipcode']);
		
		$flag = false;
		$message = "";

		$flag_c = true;

		$now = time(); // or your date as well
		$date = date('Y-m-d H:i:s');
		$product_id = intval($_POST['product_id']);
		if ($row['status'] > 0) {
				$status = intval($product_id+1);
				if ($row['status'] < $status) {
					$amount = $amounts[$status] - $amounts[$row['status']];
					$bls = $qu[$status] - $qu[$row['status']];
					if ($row['akwa'] - $amount >= 0) {
						//if ($status > 3) {
							$kk = 0; $k_count = pow(2,$product_id)-pow(2,$row['status']-1);
							while ($kk < $k_count) {
								$code = rand(100000,999999);
								$res_k = mysql_query("select code from konkurs where code='".$code."'");
								if (mysql_num_rows($res_k) == 0) {
									mysql_query("insert into konkurs (user_id, code, status, post_time) values (".$row['id'].", '".$code."', 0, '".$date."')");
									$kk++;
								}
							}
						//}
						$product_sponsor = mysql_result(mysql_query("select status from users where id=".$row['sponsor']),0);
						mysql_query("update users set ref_bon = ref_bon+".($bls*$bonus_rates[$product_sponsor]).", totalbonus=totalbonus+".($bls*$bonus_rates[$product_sponsor]*0.9).", deposit=deposit+".($bls*$bonus_rates[$product_sponsor]*0.1)." where id=".$row['sponsor']);
						mysql_query("update users set akwa=akwa-".$amount.", status=".$status.", status2=".$status." where id='".$row['id']."'");
						//mysql_query("update users set akwa=akwa+".$bonus.", ref_bon = ref_bon+".$bonus." where id=".$row['sponsor']);
						//mysql_query("update m_transfer set amount=".$bonuses[$status].", line=".$bls[$status].", status=".$status." where user_id=".$row['id']);
						mysql_query("insert into m_transfer ( login_id, amount, line, status, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".($bls*$bonus_rates[$product_sponsor]).", '".($qu[$status] - $qu[$row['status']])."', ".$status.", '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') ");
						mysql_query("update matrix_s set status=".$status.", revenue=revenue+".($qu[$status]-$qu[$row['status']])." where login_id=".$row['id']);
						mysql_query("insert into upgrades (user_id, old_status, new_status, post_time) values (".$row['id'].", ".$row['status'].", ".$status.", '".date('Y-m-d H:i:s')."')");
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
									mysql_query("update matrix_s set revenue=revenue+".($qu[$status]-$qu[$row['status']]).", status=status+1 where login_id=".$sponsor);
									mysql_query("update users set revenue=revenue+".($qu[$status]-$qu[$row['status']]).", status=status+1 where id=".$sponsor);
									mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$sponsor.", ".$row_sponsor['status'].", ".($row_sponsor['status']+1).", '".date('Y-m-d H:i:s')."')");
								}
								else {*/
									mysql_query("update matrix_s set revenue=revenue+".($qu[$status]-$qu[$row['status']])." where login_id=".$sponsor);
									mysql_query("update users set revenue=revenue+".($qu[$status]-$qu[$row['status']])." where id=".$sponsor);
								//}
								$sponsor = $row_sponsor['sponsor'];
							}
							else $flag_s = false;
						}
						$message = '<div class="alert alert-success" role="alert">
														Вы успешно обновили статус.
													</div>';				
					}
					else {
						$message = '<div class="alert alert-danger" role="alert">
														Недостаточно средств.
													</div>';
					}
				}
				else {
						$message = '<div class="alert alert-danger" role="alert">
														Выбранный статус должен быть выше текущего статуса.
													</div>';
					}
		}
		else {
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
					$tr_id = mysql_insert_id();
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
					$order_id = $row['login']."-".$tr_id."-".rand(1000,9999);
					mysql_query("insert into goods (order_id, login, fio, phone, address, city, country, zipcode, post_time) values (".$order_id.", '".$row['login']."', '".$fio."', '".$phone."', '".$address."', '".$city."', '".$country."', '".$zipcode."', '".date("Y-m-d H:i:s")."')");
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
	}
	else $message = '<div class="alert alert-danger">Пожалуйста, заполните все поля.</div>';
}

if ($flag3) {
	$i = 1;
	$sponsor = $row['sponsor'];
	$total = $_SESSION['total_amount'];
	while ($sponsor>0 && $i <= 3) {
		$result_x = mysql_query("select sponsor from users where id=".$sponsor);
		if (mysql_num_rows($result_x)>0) {
			$row_x = mysql_fetch_array($result_x);			
			if ($i == 1) $amount = $total*0.10; else $amount = $total*0.05;
			mysql_query("update users set akwa=akwa+".$amount.", bonus=bonus+".$amount." where id=".$sponsor);
			mysql_query("insert into transfer ( u_id, amount, line, user_id, product, sent_time ) values ( ".$sponsor.", ".$amount.", ".$i.", ".$row["id"].", ".$order_id.", '".date('Y-m-d H:i:s')."') ");
			$sponsor = $row_x['sponsor'];
		}
		$i++;
	}
}
?>
      <div class="body-wrapper">
        <div class="container-fluid">
          <div class="font-weight-medium shadow-none position-relative overflow-hidden mb-7">
            <div class="card-body px-0">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-medium  mb-0">Оплата</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="">Главная
                        </a>
                      </li>
                      <li class="breadcrumb-item text-muted" aria-current="page">Оплата</li>
                    </ol>
                  </nav>
                </div>
				
              </div>
            </div>
          </div>
					
                    <div class="row">


    <!-- Checkout Start -->
    <div class="container-fluid">
		<form method="post" action="checkout.php">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3 p-2 rounded">Информация о покупателе</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>ФИО</label>
                            <input name="r_fio" value="<?= $fio ?>" class="form-control" type="text" placeholder="Марат Маратов">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Телефон</label>
                            <input name="r_phone" value="<?= $phone ?>" class="form-control" type="text" placeholder="+7 777 777 7777">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Адрес</label>
                            <input name="r_address" value="<?= $address ?>" class="form-control" type="text" placeholder="123 улица">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Город</label>
                            <input name="r_city" value="<?= $city ?>" class="form-control" type="text" placeholder="Алматы">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Страна</label>
                            <input name="r_country" value="<?= $country ?>" class="form-control" type="text" placeholder="Казахстан">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Почтовый индекс</label>
                            <input name="r_zipcode" value="<?= $zipcode ?>" class="form-control" type="text" placeholder="060000">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3 p-2 rounded">Итого</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom">
                        <h6 class="mb-3">Товары</h6>
						<?php
						$total = 0;
						foreach ($_SESSION['cart_item'] as $item) {
						$total += $item['price']*$item['quantity'];
						?>
                        <div class="d-flex justify-content-between">
                            <p><?= $item['name'] ?> - <?= $item['quantity'] ?> шт</p>
                            <p><span class="badge badge-primary"><?= $item['price']*$item['quantity'] ?> тг</span></p>
                        </div>
						<?php } ?>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Всего</h5>
                            <h5><?= $total ?> тг</h5>
                        </div>
						<div class="d-flex justify-content-between mt-2">
                            <h5>На балансе</h5>
                            <h5><?= $row['akwa'] ?> тг</h5>
                        </div>
                    </div>
                </div>
                <div class="mb-5">
                    <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3 p-2 rounded">Способы оплаты</span></h5>
                    <div class="bg-light p-30">
                        <input type="submit" name="sub_btn" class="btn btn-block btn-success font-weight-bold py-3" value="Оплатить с баланса" /><br>
						<a onclick="pay(<?= $total ?>, 'Товары')" name="sub_btn" class="btn btn-block btn-warning font-weight-bold py-3" >Оплатить картой</a>
                    </div>
					<?= $message ?>
                </div>
            </div>
        </div>
		</form>
    </div>
    <!-- Checkout End -->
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
            description: plan+' в Fenix International', //назначение
            amount: 100, //сумма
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