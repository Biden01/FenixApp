<?php
  include("db_connect.php");
  $skey = "87d1b66f-620e-11eb-8baf-9600007d0e21";
  $order_id = 0;

  function print_answer($result, $description)
  {
    print "RESULT=" . strtoupper($result) . "&";
    print "DESCRIPTION=" .$description;
    exit();
  }
 
  // Проверка наличия необходимых параметров в POST-запросе
 
  if (!isset($_POST["PAYMENT_HASH"]))
    print_answer("Retry", "Отсутствует параметр PAYMENT_HASH");
 
  if (!isset($_POST["PAYMENT_ORDER_ID"]))
    print_answer("Retry", "Отсутствует параметр PAYMENT_ORDER_ID");
  else 
	$order_id = intval($_POST["PAYMENT_ORDER_ID"]);
 
  if (!isset($_POST["PAYMENT_STATUS"]))
    print_answer("Retry", "Отсутствует параметр PAYMENT_STATUS");
 
  foreach($_POST as $name => $value)
  {
    if ($name !== "PAYMENT_HASH") $params[$name] = $value;
  }
 
  // Сортировка массива по именам ключей в порядке возрастания
  // и формирование сообщения, путем объединения значений формы
 
  uksort($params, "strcasecmp"); $values = "";
 
  foreach($params as $name => $value)
  {
 
    $values .= $value;
  }
 
  // Формирование подписи для сравнения ее с параметром WMI_SIGNATURE
 
  $signature = base64_encode(pack("H*", md5($values . $skey)));
 
  //Сравнение полученной подписи с подписью W1
 
  if ($signature == $_POST["PAYMENT_HASH"])
  {
    if (strtoupper($_POST["PAYMENT_STATUS"]) == "PAID")
    {
	  	mysql_query("update orders set status=1, payment_type='".$_POST['PAYMENT_TYPE']."', paid_time='".date("Y-m-d H:i:s")."' where id=".intval($_POST['PAYMENT_ORDER_ID']));
 	  
	  	$res_ord = mysql_query("select * from orders where id=".intval($_POST['PAYMENT_ORDER_ID']));
	  	if (mysql_num_rows($res_ord) > 0) {
			$row_ord = mysql_fetch_array($res_ord);
			$res_user = mysql_query("select * from users where id=".$row_ord['user_id']);
			$row = mysql_fetch_array($res_user);
			$rate = 427;
			$bls = [0, 50, 120, 240, 480, 0, 0, 0, 0, 0];
			$liders = [0, 0, 0, 0, 0, 0, 300, 900, 2700, 5000, 10000];
			$apartments = [0, 0, 0, 0, 0, 0, 200, 300, 500, 0, 0];
			$bonuses = [0, 2000, 4000, 7000, 16000, 0, 0, 0, 0, 0];
			$quickstart = [0, 1000, 3000, 5000, 7000, 0, 0, 0, 0, 0];
			$amounts = [0, 35000, 65000, 135000, 280000, 0, 0, 0, 0, 0];
			$milestones = [0, 0, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
			$statuses = ['Guest', 'Start', 'Basic', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Shareholder'];
			$product_id = $row_ord['product_id'];
			date_default_timezone_set('Asia/Almaty');

			$res = mysql_query("select * from matrix_v where login_id=".$row['sponsor']);
			if (mysql_num_rows($res) > 0) {				
				mysql_query("update users set ref_bon = ref_bon+".$bonuses[$product_id+1].", akwa=akwa+".$bonuses[$product_id+1]." where id=".$row['sponsor']);
				mysql_query("insert into m_transfer ( login_id, amount, line, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".$bonuses[$product_id+1].", '".$bls[$product_id+1]."', '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') ");
				$row2 = mysql_fetch_array($res);
				$x = $row2['login'];
				//$x2 = "admin";
				$id = $row2['user_id'];
				while ($x != "") {
					if ($row['child'] == 1) $id = $id*2; else $id = $id*2+1;
					//$x2 = $x;
					$x = mysql_result(mysql_query("select login from matrix_v where user_id = ".$id), 0);
				}
				if ($product_id > 0) $welcomebonus = 8 * $rate; else $welcomebonus = 0;
				mysql_query("update users set akwa = akwa-".$amount."+".$welcomebonus.", status=".($product_id+1).", status2=".($product_id+1).", paid_time='".date('Y-m-d H:i:s')."', reset_time='".date('Y-m-d', strtotime('+7 days'))."' where login='".$row['login']."'");
				mysql_query("insert into matrix_v (login, login_id, user_id) values ('".$row['login']."', ".$row['id'].", ".$id.")");
				$directs = mysql_result(mysql_query("select count(*) from matrix_s where sponsor=".$row['sponsor']), 0);
				mysql_query("insert into matrix_s (login, login_id, sponsor, status, revenue, post_time) values ('".$_SESSION['login']."', ".$row['id'].", ".$row['sponsor'].", ".($product_id+1).", ".$bls[$product_id+1].", '".date('Y-m-d H:i:s')."')");
				$sponsor = $row['sponsor'];
				$flag_s = true;
				while ($sponsor > 0 && $flag_s) {			
					$res_sponsor = mysql_query("select * from matrix_s where login_id=".$sponsor);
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
							if ($row_sponsor['status'] > 5) mysql_query("update users set akwa=akwa+".($liders[$row_sponsor['status']]*417)." where id=".$sponsor);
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
			else {
				mysql_query("update users set akwa=akwa+".$amounts[$product_id+1]." where id=".$row['id']);
				mysql_query("insert into balance (sender, receiver, amount, sent_time) values ('paybox', ".$row['id'].", ".$amounts[$product_id+1].", '".date('Y-m-d H:i:s')."')");
			}
		}
		
      	print_answer("Ok", "Заказ #" . $_POST["PAYMENT_ORDER_ID"] . " оплачен!");
    }
    else
    {
      print_answer("Retry", "Неверное состояние ". $_POST["PAYMENT_STATUS"]);
    }
  }
  else
  {
    print_answer("Retry", "Неверная подпись " . $_POST["PAYMENT_HASH"]);
  }

?>