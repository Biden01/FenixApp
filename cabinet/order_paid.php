<?php
include("db_connect.php");

$plan = intval($_POST['plan']);
$user_id = mysql_real_escape_string($_POST['user_id']);
$amount = intval($_POST['amount']);

$result = mysql_query("select * from users where login='".$user_id."'");
if (mysql_num_rows($result) > 0) {
$row = mysql_fetch_array($result);

switch ($plan) {
	case 'Client':
		$product_id = 0;
		break;
	case 'Start':
		$product_id = 1;
		break;
	case 'Business':
		$product_id = 2;
		break;
	case 'VIP':
		$product_id = 3;
		break;
	default:
		$product_id = 0;
}

$rate = 450;
$qu = [0, 50, 100, 200, 400, 1000, 3000, 10500, 21000, 750000, 290000, 900000, 30000000, 80000000];
$rates = [0, 0.05, 0.08, 0.09, 0.12, 0.12, 0.12, 0, 0, 0, 0, 0, 0, 0];
$bonus_rates = [0, 0.05, 0.10, 0.12, 0.20, 0.20, 0.20, 0, 0, 0, 0, 0];
$amounts = [0, 25200, 50400, 100800, 201600, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$milestone = [0, 1000, 3000, 10500, 25000, 90000, 290000, 900000, 3000000, 8000000, 24000000];
$statuses = ['Partner', 'Client', 'Start', 'Business', 'VIP'];
$rangs = ['', 'Manager', 'Director', 'Silver Director', 'Gold Director', 'President', 'Consul', 'Silver Consul', 'Gold Consul', 'Diamond', 'Gold Diamond'];

date_default_timezone_set('Asia/Almaty');
$date = date('Y-m-d H:i:s');

	if ($row['status'] > 0) {
			$status = intval($product_id+1);
			if ($row['status'] < $status) {
				$amount = $amounts[$status] - $amounts[$row['status']];
				$bls = $qu[$status] - $qu[$row['status']];
				//if ($row['akwa'] - $amount >= 0) {
					//if ($status > 3) {
						/*$kk = 0; $k_count = pow(2,$product_id)-pow(2,$row['status']-1);
						while ($kk < $k_count) {
							$code = rand(100000,999999);
							$res_k = mysql_query("select code from konkurs where code='".$code."'");
							if (mysql_num_rows($res_k) == 0) {
								mysql_query("insert into konkurs (user_id, code, status, post_time) values (".$row['id'].", '".$code."', 0, '".$date."')");
								$kk++;
							}
						}*/
					//}
					$product_sponsor = mysql_result(mysql_query("select status from users where id=".$row['sponsor']),0);
					mysql_query("update users set ref_bon = ref_bon+".($bls*$bonus_rates[$product_sponsor]).", totalbonus=totalbonus+".($bls*$bonus_rates[$product_sponsor]*0.9).", deposit=deposit+".($bls*$bonus_rates[$product_sponsor]*0.1)." where id=".$row['sponsor']);
					mysql_query("update users set status=".$status.", status2=".$status." where id='".$row['id']."'");
					//mysql_query("update users set akwa=akwa+".$bonus.", ref_bon = ref_bon+".$bonus." where id=".$row['sponsor']);
					//mysql_query("update m_transfer set amount=".$bonuses[$status].", line=".$bls[$status].", status=".$status." where user_id=".$row['id']);
					mysql_query("insert into m_transfer ( login_id, amount, line, status, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".($bls*$bonus_rates[$product_sponsor]).", '".($qu[$status] - $qu[$row['status']])."', ".$status.", '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') ");
					mysql_query("update matrix_s set status=".$status.", revenue=revenue+".($qu[$status]-$qu[$row['status']])." where login_id=".$row['id']);
					mysql_query("insert into orders (user_id, amount, plan, paid_time) values (".$row['id'].", ".$amount.", ".$statuses[$status].", '".date('Y-m-d H:i:s')."')");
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
				/*}
				else {
					$message = '<div class="alert alert-danger" role="alert">
													Недостаточно средств.
												</div>';
				}*/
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
	//if ($flag_c) {
		//if (($row['akwa'] - $amount)>=0) {
			$res = mysql_query("select * from matrix_v where login_id=".$row['sponsor']);
			$product_sponsor = mysql_result(mysql_query("select status from users where id=".$row['sponsor']),0);
			if (mysql_num_rows($res) > 0) {	
				//if ($product_id > 2 || $product_id == 0) {
					/*$kk = 0; $k_count = pow(2,$product_id);
					while ($kk < $k_count) {
						$code = rand(100000,999999);
						$res_k = mysql_query("select code from konkurs where code='".$code."'");
						if (mysql_num_rows($res_k) == 0) {
							mysql_query("insert into konkurs (user_id, code, status, post_time) values (".$row['id'].", '".$code."', 0, '".$date."')");
							$kk++;
						}
					}*/
				//}
				$bonus = ($qu[$product_id+1]*$bonus_rates[$product_sponsor]);
				mysql_query("update users set ref_bon = ref_bon+".$bonus.", totalbonus=totalbonus+".($bonus*0.9).", deposit=deposit+".($bonus*0.1)." where id=".$row['sponsor']);
				mysql_query("insert into m_transfer ( login_id, amount, line, status, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".$bonus.", '".$qu[$product_id+1]."', ".($product_id+1).", '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') ");
				
				mysql_query("insert into orders (user_id, amount, plan, paid_time) values (".$row['id'].", ".$amount.", ".$statuses[$status].", '".date('Y-m-d H:i:s')."')");
				$row2 = mysql_fetch_array($res);
				$x = $row2['login'];
				//$x2 = "admin";
				if ($row['child'] == 1) $child = 1; else $child = 2;
				$sponsor = $row['sponsor'];
				$flag_x = false;
				while (!$flag_x) {
					$res_x = mysql_query("select login from matrix_0 where type=".$child." and sponsor = ".$sponsor);
					if (mysql_num_rows($res_x) == 0) $flag_x = true;
					else {
						$sponsor = mysql_result($resx, 0);
					}
				}
				$welcomebonus = 0;
				mysql_query("update users set akwa = akwa-".$amount."+".$welcomebonus.", status=".($product_id+1).", status2=".($product_id+1).", paid_time='".date('Y-m-d H:i:s')."', reset_time='".date('Y-m-d', strtotime('+7 days'))."' where login='".$row['login']."'");
				mysql_query("insert into matrix_0 (login, sponsor, type, amount) values ('".$row['login']."', ".$sponsor.", ".$child.", ".$qu[$product_id+1].")");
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
		//} 
		//else $message = '<div class="alert alert-danger">У Вас недостаточно средств для покупки.</div>';
	//}
}
}

echo $message;

?>