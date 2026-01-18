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
	$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
	//$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1)-1 order by id desc limit 0, 1");
	//$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$sum += $row1['line'];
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
		  $res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1)-1 order by id desc limit 0, 1");
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $sum += $row1['line'];
		  }
		} 
		
		$sql2 = "SELECT login, user_id FROM matrix_v WHERE user_id = ".($node*2+1);
		$execsql2 = mysql_query($sql2);
		$array2 = mysql_fetch_array($execsql2);
		if (!empty($array2['login']))
		{
		  $count++;
		  $arr[$count] = $node*2+1;
		  $res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
		  //$res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1)-1 order by id desc limit 0, 1");
		  //$res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row2 = mysql_fetch_array($res2);
			  $l++;
			  $sum += $row2['line'];
		  }
		}
	}
	}
	//echo $count;
    return $sum;
    
  }

$limits = [0, 75, 150, 300, 500, 1500, 2500, 3000, 3500, 4500, 5000, 6000, 8000, 10000];
$bls = [0, 12, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0, 0];
$rates = [0, 0.08, 0.08, 0.08, 0.10, 0.10, 0.10, 0.13, 0.15, 0.16, 0.16, 0.17, 0.17, 0.20];
$liders = [0, 0, 0, 0, 0, 0, 0, 0, 300, 800, 1000, 5000, 10000];
$apartments = [0, 0, 0, 0, 0, 0, 0, 0, 200, 300, 500, 0, 0];
$bonuses = [0, 1.8, 3.75, 7.5, 24, 48, 96, 0, 0, 0, 0, 0];
$quickstart = [0, 0, 3.75, 7.5, 24, 48, 96, 0, 0, 0, 0, 0];
$amounts = [0, 25, 50, 90, 160, 350, 670, 0, 0, 0, 0, 0];
$milestones = [0, 150, 300, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$check = [0, 0.10, 0.10, 0.05, 0.03, 0.02];
$statuses = ['Guest', 'Beginner', 'Consultant', 'Advisor', 'Partner', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Rich Holder'];

$totalbl = 0; $totalkzt = 0;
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
		$left = nodecount($user_id*2) + $row['leftsum'];
		$right = nodecount($user_id*2+1) + $row['rightsum'];
		if (min($left, $right)*$rates[$row['status']] < $limits[$row['status']]) $kzt = min($left, $right)*$rates[$row['status']]; else $kzt = $limits[$row['status']];
		if ($left <= $right) {
			mysql_query("insert into binarybonus (user_id, leftsum, rightsum, totalsum, totalkzt, post_date) values (".$row['id'].", 0, ".($right-$left).", ".$left.", ".$kzt.", '".date("Y-m-d")."')");
			mysql_query("update users set akwa=akwa+".$kzt.", leftsum=0, rightsum=".($right-$left).", totalsum=totalsum+".$left." where id=".$row['id']);
		}
		else {
			mysql_query("insert into binarybonus (user_id, leftsum, rightsum, totalsum, totalkzt, post_date) values (".$row['id'].", ".($left-$right).", 0, ".$right.", ".$kzt.", '".date("Y-m-d")."')");
			mysql_query("update users set akwa=akwa+".$kzt.", leftsum=".($left-$right).", rightsum=0, totalsum=totalsum+".$right." where id=".$row['id']);
		}		
		echo $row['id'].' - '.min($left, $right).' RS - '.$kzt.' $<br>';
		$i = 0;
		$sponsor_id = $row['sponsor'];
		while ($sponsor_id != 0 && $i < 3) {
			echo $sponsor_id.'--->'.($kzt*0.05).'<br>';
			mysql_query("update users set akwa=akwa+".($kzt*0.05)." where id=".$sponsor_id);
			mysql_query("insert into upline (user_id, amount, sender_id, post_time) values (".$sponsor_id.", ".($kzt*0.05).", ".$row['id'].", '".date("Y-m-d H:i:s")."')");
			$sponsor_id = intval(mysql_result(mysql_query("select sponsor from users where id=".$sponsor_id),0));	
			$i++;
		}
		$totalbl += min($left, $right);
		$totalkzt += $kzt;
	}
}

echo $totalbl."<br>".$totalkzt;
?>