<?php
//header('Location: index.php');
//die();
session_start();

include('db_connect.php');
//include("smsc_api.php");
include('header.php');

date_default_timezone_set('Asia/Almaty');
$date = date('Y-m-d H:i:s');

$flag = false;
$message = "";
$rate = 450;

$bls = [0, 12, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0];
$liders = [0, 0, 0, 0, 0, 0, 0, 0, 300, 900, 2700, 8100, 10000, 25000];
$apartments = [0, 0, 0, 0, 0, 0, 0, 0, 200, 300, 500, 0, 0];
$bonus_rates = [0, 0.15, 0.15, 0.15, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20];
$quickstart = [0, 1, 2, 3, 10, 15, 25, 0, 0, 0, 0, 0];
$amounts = [0, 25, 50, 90, 160, 350, 670, 0, 0, 0, 0, 0];
$milestones = [0, 0, 0, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Guest', 'Beginner', 'Consultant', 'Advisor', 'Partner', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Rich Holder'];

$sirop_choice = ['', '1шт Rich Heart', '1шт Zhantaq', '1шт Luxury Lady', '1шт Super Lady', '1шт Strong Man']; 
$goods_choice = ['', '1шт 12 Трав масло полифитовое', '1шт Крем-карандаш АСД-2 Фракция']; 

$flag_c = true;

if (isset($_POST['sub_active'])) {
	$sirop1_choices = $_POST['sirop1_choice'];
	if (count($sirop1_choices) != 2) {
		$flag_c = false;
		$message = "Вы должны выбрать две продукции из четырех.";
	}
	else {
		if (($row['akwa'] - 20)>=0) {
			mysql_query("update users set akwa=akwa-15, active=1, active_time='".$date."' where id=".$row['id']);
			mysql_query("insert into activebonus (user_id, sirop1, sirop2, post_time) values (".$row['id'].", ".$sirop1_choices[0].", ".$sirop1_choices[1].", '".$date."')");
			
			$sponsor = $row['sponsor']; $l = 1;
			while ($sponsor > 1 && $l <= 10) {
				mysql_query("update users set akwa=akwa+1 where id=".$sponsor);
				$sponsor = mysql_result(mysql_query("select sponsor from users where id=".$sponsor),0);
				$l++;
			}
			
			$message = 'Спасибо за активацию!';
		}
		else $message = 'У Вас недостаточно средств для покупки.';
	}
}

if (isset($_POST['sub_pay'])) {
	$now = time(); // or your date as well
	$product_id = intval($_POST['product_id']);
	$sirop_choice = intval($_POST['sirop_choice']);
	$goods_choice = intval($_POST['goods_choice']);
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
				$bonus = ($bls[$product_id+1]*$bonus_rates[$product_sponsor]);
				mysql_query("update users set ref_bon = ref_bon+".$bonus.", akwa=akwa+".$bonus." where id=".$row['sponsor']);
				mysql_query("insert into m_transfer ( login_id, amount, line, status, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".$bonus.", '".$bls[$product_id+1]."', ".($product_id+1).", '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') ");
				$row2 = mysql_fetch_array($res);
				$x = $row2['login'];
				//$x2 = "admin";
				$id = $row2['user_id'];
				while ($x != "") {
					if ($row['child'] == 1) $id = $id*2; else $id = $id*2+1;
					//$x2 = $x;
					$x = mysql_result(mysql_query("select login from matrix_v where user_id = ".$id), 0);
				}
				if ($product_id > 2) $welcomebonus = 8; else $welcomebonus = 0;
				if ($product_id == 0) {
					mysql_query("update users set akwa = akwa-".$amount."+".$welcomebonus.", status=".($product_id+1).", status2=".($product_id+1).", mongol=1, sirop1=".$sirop_choice.", sirop2=".$goods_choice.", paid_time='".date('Y-m-d H:i:s')."', reset_time='".date('Y-m-d', strtotime('+7 days'))."' where login='".$row['login']."'");
				}
				else {
					mysql_query("update users set akwa = akwa-".$amount."+".$welcomebonus.", status=".($product_id+1).", status2=".($product_id+1).", mongol=1, paid_time='".date('Y-m-d H:i:s')."', reset_time='".date('Y-m-d', strtotime('+7 days'))."' where login='".$row['login']."'");
				}
				mysql_query("insert into matrix_v (login, login_id, user_id, amount) values ('".$row['login']."', ".$row['id'].", ".$id.", ".$bls[$product_id+1].")");
				$directs = mysql_result(mysql_query("select count(*) from matrix_s where sponsor=".$row['sponsor']), 0);
				mysql_query("insert into matrix_s (login, login_id, sponsor, status, revenue, post_time) values ('".$_SESSION['login']."', ".$row['id'].", ".$row['sponsor'].", ".($product_id+1).", ".$bls[$product_id+1].", '".date('Y-m-d H:i:s')."')");
				//QuickStart
				$res_s = mysql_query("select * from users where id=".$row['sponsor']);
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
				}
				//End QuickStart
				$sponsor = $row['sponsor'];
				$flag_s = true;
				while ($sponsor > 0 && $flag_s) {			
					$res_sponsor = mysql_query("select * from users where id=".$sponsor);
					if (mysql_num_rows($res_sponsor) > 0) {
						$row_sponsor = mysql_fetch_array($res_sponsor);
						$eligible = 0;
						$resx = mysql_query("select status from users where sponsor=".$sponsor." order by status desc, id asc limit 0,3");
						while ($rowx = mysql_fetch_array($resx)) {
							if ($rowx['status'] >= $row_sponsor['status']) $eligible++;	
						}
						if ($eligible == 3) {// && ($row_sponsor['revenue']+$bls[$product_id+1])>=$milestones[$row_sponsor['status']+1]) {
							mysql_query("update matrix_s set revenue=revenue+".$bls[$product_id+1].", status=status+1 where login_id=".$sponsor);
							mysql_query("update users set revenue=revenue+".$bls[$product_id+1].", status=status+1 where id=".$sponsor);
							if ($row_sponsor['status'] > 7) mysql_query("update users set akwa=akwa+".($liders[$row_sponsor['status']])." where id=".$sponsor);
							mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$sponsor.", ".$row_sponsor['status'].", ".($row_sponsor['status']+1).", '".date('Y-m-d H:i:s')."')");
						}
						else {
							mysql_query("update matrix_s set revenue=revenue+".$bls[$product_id+1]." where login_id=".$sponsor);
							mysql_query("update users set revenue=revenue+".$bls[$product_id+1]." where id=".$sponsor);
						}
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
				//header("Location: withdrawn.php");
				//die();
			} 
			else $message = 'Ваш спонсор еще не совершил покупку.';
		} 
		else $message = 'У Вас недостаточно средств для покупки.';
	}
}
?>

        <div class="content-page">

            <!-- Start content -->
            <div class="content">

                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Виды оптовых корзин</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Виды оптовых корзин</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->


                    <div class="row">
						
                        <div class="col-12">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3>
                                        <i class="fas fa-table"></i> Оптовые корзины - Mongolia</h3>
                                </div>

                                <div class="card-body">

                                    <div class="row">
										
										<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                                            <!-- Price Table Item -->
                                            <div class="price-table price-table1 text-center">
                                                <div class="price-table-heading">
                                                    <h4 class="title"><?= $statuses[1] ?></h4>
                                                </div>
                                                <div class="price-table-body">
                                                    <p class="value">$25
                                                    </p>
                                                </div>
												<?php
												echo '<form method="post" action="plans2.php">';
												?>
                                                <ul class="list-group">
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>
														<select name="sirop_choice" class="form_control">
															<option value="1">1шт Rich Heart</option>
															<option value="2">1шт Zhantaq</option>
															<option value="3">1шт Luxury Lady</option>
															<option value="4">1шт Super Lady</option>
															<option value="5">1шт Strong Man</option>
														</select>
														</li>
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 
														<select name="goods_choice" class="form_control">
															<option value="1">1шт 12 Трав масло полифитовое</option>
															<option value="2">1шт Крем-карандаш АСД-2 Фракция</option>
														</select>
														</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>&nbsp;</li>
                                                </ul>
                                                <div class="price-table-footer">
					<?php
					if ($row['status'] == 0) {
					?>
						<input type="hidden" name="product_id" value="0">
						<input type="submit" name="sub_pay" class="btn btn-lg btn-warning" value="КУПИТЬ" />
					</form>
					<?php
					}
					else {
						echo '<input type="submit" class="btn btn-lg btn-warning" href="#" value="КУПИТЬ" disabled />';
						echo '</form>';
					}
					?>
                                                </div>
                                            </div>
                                            <!-- END Price Table Item -->

                                            <!-- START: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                            <div class="col-xs-12 col-sm-12 mb-5"></div>
                                            <!-- END: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                        </div>
										<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                                            <!-- Price Table Item -->
                                            <div class="price-table price-table2 text-center">
                                                <div class="price-table-heading">
                                                    <h4 class="title"><?= $statuses[2] ?></h4>
                                                </div>
                                                <div class="price-table-body">
                                                    <p class="value">$50
                                                    </p>
                                                </div>
												<form method="post" action="plans2.php">
                                                <ul class="list-group">
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 
														<select name="sirop_choice" class="form_control">
															<option value="1">1шт Rich Heart</option>
															<option value="2">1шт Zhantaq</option>
															<option value="3">1шт Luxury Lady</option>
															<option value="4">1шт Super Lady</option>
															<option value="5">1шт Strong Man</option>
														</select>
													</li>
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 2шт Крем-карандаш АСД-2 Фракция</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт 12 Трав масло полифитовое</li>
                                                </ul>
                                                <div class="price-table-footer">
					<?php
					if ($row['status'] == 0) {
					if ($row['akwa'] >= 50) {
					?>
					
						<input type="hidden" name="product_id" value="1">
						<input type="submit" name="sub_pay" class="btn btn-lg btn-warning" value="КУПИТЬ" />
					</form>
					<?php
					}
					else {
						echo '<form method="post" action="order_pay.php">';
						echo '<input type="hidden" name="product_id" value="1">';
						echo '<input type="submit" value="КУПИТЬ" name="sub_card" class="btn btn-lg btn-warning">';
						echo '</form>';
					}
					}
					else echo '<input type="submit" class="btn btn-lg btn-warning" href="#" value="КУПИТЬ" disabled />';
					?>
                                                </div>
                                            </div>
                                            <!-- END Price Table Item -->

                                            <!-- START: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                            <div class="col-xs-12 col-sm-12 mb-5"></div>
                                            <!-- END: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                        </div>
										
                                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                                            <!-- Price Table Item -->
                                            <div class="price-table price-table3 text-center">
                                                <div class="price-table-heading">
                                                    <h4 class="title"><?= $statuses[3] ?></h4>
                                                </div>
                                                <div class="price-table-body">
                                                    <p class="value">$90
                                                    </p>
                                                </div>
												<form method="post" action="plans2.php">
                                                <ul class="list-group">
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 
														<select name="sirop_choice" class="form_control">
															<option value="1">2шт Rich Heart</option>
															<option value="2">2шт Zhantaq</option>
															<option value="3">2шт Luxury Lady</option>
															<option value="4">2шт Super Lady</option>
															<option value="5">2шт Strong Man</option>
														</select>
													</li>
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 2шт Крем-карандаш АСД-2 Фракция</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 2шт 12 Трав масло полифитовое</li>
                                                </ul>
                                                <div class="price-table-footer">
					<?php
					if ($row['status'] == 0) {
					?>
						<input type="hidden" name="product_id" value="2">
						<input type="submit" name="sub_pay" class="btn btn-lg btn-warning" value="КУПИТЬ" />
					</form>
					<?php
					}
					else echo '<input type="submit" class="btn btn-lg btn-warning" href="#" value="КУПИТЬ" disabled />';
					?>
                                                </div>
                                            </div>
                                            <!-- END Price Table Item -->

                                            <!-- START: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                            <div class="col-xs-12 col-sm-12 mb-5"></div>
                                            <!-- END: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                        </div>
										
										<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                                            <!-- Price Table Item -->
                                            <div class="price-table price-table4 text-center">
                                                <div class="price-table-heading">
                                                    <h4 class="title"><?= $statuses[4] ?></h4>
                                                </div>
                                                <div class="price-table-body">
                                                    <p class="value">$160
                                                    </p>
                                                </div>
                                                <ul class="list-group">
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 3шт Крем-карандаш АСД-2 Фракция</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 3шт 12 Трав масло полифитовое</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Lion Man</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Rich Heart</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Super Lady</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Strong Man</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>&nbsp;</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>&nbsp;</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>&nbsp;</li>
                                                </ul>
                                                <div class="price-table-footer">
					<?php
					if ($row['status'] == 0) {
					?>
					<form method="post" action="plans2.php">
						<input type="hidden" name="product_id" value="3">
						<input type="submit" name="sub_pay" class="btn btn-lg btn-warning" value="КУПИТЬ" />
					</form>
					<?php
					}
					else echo '<input type="submit" class="btn btn-lg btn-warning" href="#" value="КУПИТЬ" disabled />';
					?>
                                                </div>
                                            </div>
                                            <!-- END Price Table Item -->

                                            <!-- START: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                            <div class="col-xs-12 col-sm-12 mb-5"></div>
                                            <!-- END: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                        </div>

                                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                                            <!-- Price Table Item -->
                                            <div class="price-table price-table5 text-center">
                                                <div class="price-table-heading">
                                                    <h4 class="title"><?= $statuses[5] ?></h4>
                                                </div>
                                                <div class="price-table-body">
                                                    <p class="value">$350
                                                    </p>
                                                </div>
                                                <ul class="list-group">
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 4шт Крем-карандаш АСД-2 Фракция</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 4шт 12 Трав масло полифитовое</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Lion Man</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Red Star</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Rich Heart</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Zhantaq</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Super Lady</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Strong Man</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>&nbsp;</li>
                                                </ul>
                                                <div class="price-table-footer">
                    <?php
					if ($row['status'] == 0) {
					?>
					<form method="post" action="plans2.php">
						<input type="hidden" name="product_id" value="4">
						<input type="submit" name="sub_pay" class="btn btn-lg btn-warning" value="КУПИТЬ" />
					</form>
					<?php
					}
					else echo '<input type="submit" class="btn btn-lg btn-warning" href="#" value="КУПИТЬ" disabled />';
					?>
                                                </div>
                                            </div>
                                            <!-- END Price Table Item -->

                                            <!-- START: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                            <div class="col-xs-12 col-sm-12 mb-5"></div>
                                            <!-- END: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                        </div>

                                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                                            <!-- Price Table Item -->
                                            <div class="price-table price-table6 text-center">
                                                <div class="price-table-heading">
                                                    <h4 class="title"><?= $statuses[6] ?></h4>
                                                </div>
                                                <div class="price-table-body">
                                                    <p class="value">$670
                                                    </p>
                                                </div>
                                                <ul class="list-group">
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 5шт Крем-карандаш АСД-2 Фракция</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 4шт 12 Трав масло полифитовое</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 2шт Lion Man</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 2шт Red Star</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Rich Heart</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Zhantaq</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Luxury Lady</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Super Lady</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i> 1шт Strong Man</li>
                                                </ul>
                                                <div class="price-table-footer">
                    <?php
					if ($row['status'] == 0) {
					?>
					<form method="post" action="plans2.php">
						<input type="hidden" name="product_id" value="5">
						<input type="submit" name="sub_pay" class="btn btn-lg btn-warning" value="КУПИТЬ" />
					</form>
					<?php
					}
					else echo '<input type="submit" class="btn btn-lg btn-warning" href="#" value="КУПИТЬ" disabled />';
					?>
                                                </div>
                                            </div>
                                            <!-- END Price Table Item -->

                                            <!-- START: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                            <div class="col-xs-12 col-sm-12 mb-5"></div>
                                            <!-- END: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                        </div>
									
										<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                                            <!-- Price Table Item -->
                                            <div class="price-table price-table1 text-center">
                                                <div class="price-table-heading">
                                                    <h4 class="title">Active Bonus </h4>
                                                </div>
                                                <div class="price-table-body">
                                                    <p class="value">20$
                                                    </p>
                                                </div>
												<form method="post" action="plans2.php">
                                                <ul class="list-group">
                                                    <li class="list-group-item">
                                                        <i class="icon-ok text-success"></i><input type="checkbox" name="sirop1_choice[]" value="1"> 1шт Rich Heart</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i><input type="checkbox" name="sirop1_choice[]" value="2"> 1шт Zhantaq</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i><input type="checkbox" name="sirop1_choice[]" value="3"> 1шт Luxury Lady</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i><input type="checkbox" name="sirop1_choice[]" value="4"> 1шт Super Lady</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i><input type="checkbox" name="sirop1_choice[]" value="4"> 1шт Strong Man</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i><input type="checkbox" name="sirop1_choice[]" value="4"> 1шт Крем-карандаш АСД-2 Фракция</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>&nbsp;</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>&nbsp;</li>
													<li class="list-group-item">
                                                        <i class="icon-ok text-success"></i>&nbsp;</li>
                                                </ul>
                                                <div class="price-table-footer">
					<?php
					if ($row['active'] == 0) {
					?>
						<input type="submit" name="sub_active" class="btn btn-lg btn-warning text-white" value="КУПИТЬ" />
					<?php
					}
					else echo '<input type="submit" class="btn btn-lg btn-warning text-white" href="#" value="КУПИТЬ" disabled />';
					?>
													</div>
													</form>
                                                </div>
											</div>
                                            <!-- END Price Table Item -->

                                            <!-- START: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                            <div class="col-xs-12 col-sm-12 mb-5"></div>
                                            <!-- END: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                        </div>
                                            </div>
                                            <!-- END Price Table Item -->

                                            <!-- START: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                            <div class="col-xs-12 col-sm-12 mb-5"></div>
                                            <!-- END: Will be visible in tablet and mobile devices to make gap between tow price items -->
                                        </div>

                                    </div>
                                    <!-- end row-->

                                </div>
                                <!-- end card body-->

                            </div>
                            <!-- end card-->

                        </div>
                        <!-- end col-->

                    </div>
                    <!-- end row-->

                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->

		<footer class="footer">
            <span class="text-right">                
                Все права защищены <a target="_blank" href="#">RichStar</a>
            </span>
            <span class="float-right" style="color: white">
                <!-- Copyright footer link MUST remain intact if you download free version. -->
                <!-- You can delete the links only if you purchased the pro or extended version. -->
                <!-- Purchase the pro or extended version with PHP version of this template: https://bootstrap24.com/template/nura-admin-4-free-bootstrap-admin-template -->
                Powered by <a target="_blank" style="color: white" href="https://bootstrap24.com" title="Download free Bootstrap templates"><b>Bootstrap24.com</b></a>
            </span>
        </footer>

        <script src="assets/js/modernizr.min.js"></script>
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/moment.min.js"></script>

        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>

        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/jquery.nicescroll.js"></script>

        <!-- App js -->
        <script src="assets/js/admin.js"></script>

    </div>
    <!-- END main -->

    <!-- BEGIN Java Script for this page -->
    <script src="assets/plugins/chart.js/Chart.min.js"></script>
    <script src="assets/plugins/datatables/datatables.min.js"></script>

    <!-- Counter-Up-->
    <script src="assets/plugins/waypoints/lib/jquery.waypoints.min.js"></script>
    <script src="assets/plugins/counterup/jquery.counterup.min.js"></script>

    <!-- dataTabled data -->
    <script src="assets/data/data_datatables.js"></script>

    <!-- Charts data -->
    <script src="assets/data/data_charts_dashboard.js"></script>
    <script>
        $(document).on('ready', function() {
            // data-tables
            $('#dataTable').DataTable({
                data: dataSet,
                columns: [{
                    title: "Name"
                }, {
                    title: "Position"
                }, {
                    title: "Office"
                }, {
                    title: "Extn."
                }, {
                    title: "Date"
                }, {
                    title: "Salary"
                }]
            });

            // counter-up
            $('.counter').counterUp({
                delay: 10,
                time: 600
            });
        });
    </script>
    <!-- END Java Script for this page -->
	<script src="assets/plugins/sweetalert/sweetalert.min.js"></script>
	<script>
    $(document).on('ready',function() {

        $(document).on( "click", "#example1", function() {
            swal("Hello world!");
        });

        $(document).on( "click", "#example2", function() {
            swal("Here's the title!", "...and here's the text!")       
        });

        $(document).on( "click", "#example3", function() {
            swal("Good job!", "You clicked the button!", "success")      
        });
	});
	
	<?php
	$st = '';
	if ($product_id > 2) $st = 'Welcome Bonus 8$';
	if ($flag) echo 'swal({
						title: "Поздравляем! '.$st.'", 
						text: "Спасибо за доверие Rich Star!", 
						type: "success"
					}).then(function() {
						window.location.href = "https://rstar.kz/main";
					});';
	if ($message != "") echo 'swal({
							title: "Внимание",
							text: "'.$message.'",
							icon: "warning",
							dangerMode: true,
						})';
	?>
	</script>

</body>

</html>
		