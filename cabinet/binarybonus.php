<?php

include("db_connect.php");
date_default_timezone_set('Asia/Almaty');
$date = date("Y-m-d H:i:s");
function nodecount($node)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0;
	$k = -1;
	$arr[0] = $node;
	$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node;
	$execsql = mysql_query($sql);
	if (mysql_num_rows($execsql) > 0) {
	$array = mysql_fetch_array($execsql);
	//$res1 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
	$res1 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1)-1 order by id desc");
	//$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$sum += $row1['total'];
	}
	
	while ($k < $count) {
		
		$k++;
		$node = $arr[$k];
		$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node*2;
		$execsql = mysql_query($sql);
		$array = mysql_fetch_array($execsql);

		if (!empty($array['login']))
		{
		  $count++;
		  $arr[$count] = $node*2;
		  //$res1 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
		  $res1 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1)-1 order by id desc");
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $sum += $row1['total'];
		  }
		} 
		
		$sql2 = "SELECT login, user_id FROM matrix_v WHERE user_id = ".($node*2+1);
		$execsql2 = mysql_query($sql2);
		$array2 = mysql_fetch_array($execsql2);
		if (!empty($array2['login']))
		{
		  $count++;
		  $arr[$count] = $node*2+1;
		  //$res2 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
		  $res2 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1)-1 order by id desc");
		  //$res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row2 = mysql_fetch_array($res2);
			  $l++;
			  $sum += $row2['total'];
		  }
		}
	}
	}
	//echo $count;
    return $sum;
    
  }

$limits = array();
$limits[] = array(0, 12.5, 20, 22.5, 30);
$limits[] = array(0, 25, 30, 45, 60);
$limits[] = array(0, 37.5, 50, 75, 125);
$limits[] = array(0, 50, 75, 100, 250);
$limits[] = array(0, 75, 100, 150, 500);
$limits[] = array(0, 100, 125, 200, 875);
$limits[] = array(0, 125, 150, 250, 1000);
$limits[] = array(0, 150, 175, 375, 2250);
$limits[] = array(0, 175, 200, 500, 3000);
$limits[] = array(0, 200, 250, 750, 3750);
$limits[] = array(0, 250, 500, 1250, 4500);
$limits[] = array(0, 500, 1250, 2500, 5000);
$limits[] = array(0, 1000, 2500, 5000, 10000);
//$limits = array(array(0, 12.5, 20, 22.5, 30), array(0, 25, 30, 45, 60), array(0, 37.5, 50, 75, 125), array(0, 50, 75, 100, 250), array(0, 75, 100, 150, 500), array(0, 100, 125, 200, 875), array(0, 125, 150, 250, 1000), array(0, 150, 175, 375, 2250), array(0, 175, 200, 500, 3000), array(0, 200, 250, 750, 3750), array(0, 250, 500, 1250, 4500), array(0, 500, 1250, 2500, 5000), array(0, 1000, 2500, 5000, 10000));

//$rates = [0, 0.08, 0.08, 0.08, 0.10, 0.10, 0.10, 0.13, 0.15, 0.16, 0.16, 0.17, 0.17, 0.20];
$check = [0, 0.10, 0.10, 0.05, 0.03, 0.02];
$rate = 450;
$qu = [0, 50, 100, 200, 400, 1000, 3000, 10500, 21000, 750000, 290000, 900000, 30000000, 80000000];
$rates = [0, 0.05, 0.08, 0.09, 0.12, 0.12, 0.12, 0, 0, 0, 0, 0, 0, 0];
$bonus_rates = [0, 0.05, 0.10, 0.12, 0.20, 0, 0, 0, 0, 0, 0, 0];
$amounts = [0, 25200, 50400, 108000, 201600, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$milestone = [0, 1000, 3000, 10050, 21000, 75000, 300000, 900000, 3000000, 8000000, 27000000];
$statuses = ['Partner', 'Client', 'Start', 'Business', 'VIP'];
$rangs = ['', 'Manager', 'Director', 'Silver Dirctor', 'Gold Director', 'President', 'Consul', 'Silver Consul', 'Gold Consul', 'Diamond', 'Gold Diamond'];


$totalqv = 0; $totalkzt = 0;
$result = mysql_query("select * from users order by id asc");
while ($row = mysql_fetch_array($result)) {
$user_id = 0;
$resu = mysql_query("select user_id from matrix_v where login_id=".$row['id']);
if (mysql_num_rows($resu) > 0) {
	$user_id = mysql_result($resu, 0);
	//echo $user_id;
	$directs = mysql_result(mysql_query("select count(*) from users where sponsor=".$row['id']." and status>0"), 0);
}

	$left = 0; $right = 0;
	if ($user_id > 0) {
		$left = nodecount($user_id*2)+$row['leftsum'];
		$right = nodecount($user_id*2+1)+$row['rightsum'];
		if (min($left, $right)*$rates[$row['status']] < $limits[$row['rang']][$row['status']]) 
			$kzt = min($left, $right)*$rates[$row['status']]; 
		else $kzt = $limits[$row['rang']][$row['status']];
		//$kzt = nodecount($user_id)*$rates[$row['status']];
		if ($left <= $right) {
			mysql_query("insert into binarybonus (user_id, leftsum, rightsum, totalsum, totalkzt, post_date) values (".$row['id'].", 0, ".($right-$left).", ".$left.", ".$kzt.", '".date("Y-m-d")."')");
			mysql_query("update users set binarybonus=binarybonus+".$kzt.", totalbonus=totalbonus+".($kzt*0.9).", deposit=deposit+".($kzt*0.1).", leftsum=0, rightsum=".($right-$left).", totalsum=totalsum+".$left." where id=".$row['id']);
		}
		else {
			mysql_query("insert into binarybonus (user_id, leftsum, rightsum, totalsum, totalkzt, post_date) values (".$row['id'].", ".($left-$right).", 0, ".$right.", ".$kzt.", '".date("Y-m-d")."')");
			mysql_query("update users set binarybonus=binarybonus+".$kzt.", totalbonus=totalbonus+".($kzt*0.9).", deposit=deposit+".($kzt*0.1).", leftsum=".($left-$right).", rightsum=0, totalsum=totalsum+".$right." where id=".$row['id']);
		}		
		echo $row['id'].' - '.min($left, $right).' QV - '.$kzt.' $<br>';
		/*$i = 0;
		$sponsor_id = $row['sponsor'];
		while ($sponsor_id != 0 && $i < 3) {
			echo $sponsor_id.'--->'.($kzt*0.05).'<br>';
			mysql_query("update users set akwa=akwa+".($kzt*0.05)." where id=".$sponsor_id);
			mysql_query("insert into upline (user_id, amount, sender_id, post_time) values (".$sponsor_id.", ".($kzt*0.05).", ".$row['id'].", '".date("Y-m-d H:i:s")."')");
			$sponsor_id = intval(mysql_result(mysql_query("select sponsor from users where id=".$sponsor_id),0));	
			$i++;
		}*/
		$totalqv += min($left, $right);
		$totalkzt += $kzt;
	}
}

echo $totalqv."<br>".$totalkzt;
?>