<?php

$login = 4; 
$date = '2025-01-01 00:00:00';

include('db_connect.php');


	$result = mysql_query("select * from users where login='".$login."'");
	if (mysql_num_rows($result) > 0) {
		$row = mysql_fetch_array($result);
	}


$rate = 450;
$qu = [0, 50, 100, 200, 400, 1000, 2000, 3000, 10500, 21000, 750000, 290000, 900000, 30000000, 80000000];
$rates = [0, 0.05, 0.08, 0.09, 0.12, 0.12, 0.12, 0, 0, 0, 0, 0, 0, 0];
$bonus_rates = [0, 0.05, 0.10, 0.12, 0.20, 0.20, 0.20, 0, 0, 0, 0, 0];
$amounts = [0, 25200, 50400, 100800, 201600, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$milestone = [0, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneRef = [0, 100, 200, 400, 800, 1000, 2000, 4000, 8000, 16000, 32000, 64000];
$limits = [150, 250, 500, 1000, 2000, 3500, 5000];
$statuses = ['Partner', 'Client', 'Start', 'Business', 'VIP'];
$rangs = ['', 'Manager', 'Director', 'Silver Director', 'Gold Director', 'Diamond Director', 'President', 'Consul', 'Silver Consul', 'Gold Consul', 'Diamond', 'Gold Diamond'];


function nodecountall($node, $master_id, $date)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0; $sumRef = 0; $countRef = 0;
	$k = -1;
	$arr[0] = $node;
	$master = $master_id;
	
	$res = mysql_query("SELECT 
    SUM(t.line) AS total,
    SUM(CASE WHEN u.sponsor = ".$master." and t.sent_time > '".$date."' THEN t.line ELSE 0 END) AS totalRef,
	SUM(CASE WHEN u.sponsor = ".$master." THEN 1 ELSE 0 END) AS countRef
FROM m_transfer AS t
LEFT JOIN users AS u ON u.login = t.user_id
WHERE t.user_login = '".$node."'");
	echo mysql_error();
	if (mysql_num_rows($res)>0) {
		$rows = mysql_fetch_array($res);
		$l++;
		if ($rows['countRef'] > 0) echo $array['login'].'<br>';
		$sum += $rows['total'];
		$sumRef += $rows['totalRef'];
		$countRef += $rows['countRef'];
	}

	while ($k < $count) {
		
		$k++;
		$node = $arr[$k];
		$sql = "SELECT login FROM matrix WHERE sponsor = ".$node." limit 0,2";
		$execsql = mysql_query($sql);
		while ($array = mysql_fetch_array($execsql))
		{
		  $count++;
		  $arr[$count] = $array['login'];
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
		  $res1 = mysql_query("SELECT 
    SUM(t.line) AS total,
    SUM(CASE WHEN u.sponsor = ".$master." and t.sent_time > '".$date."' THEN t.line ELSE 0 END) AS totalRef,
	SUM(CASE WHEN u.sponsor = ".$master." THEN 1 ELSE 0 END) AS countRef
FROM m_transfer AS t
LEFT JOIN users AS u ON u.login = t.user_id
WHERE t.user_login = '".$array['login']."'");
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  if ($row1['countRef'] > 0) echo $array['login'].'<br>';
			  $sum += $row1['total'];
			  $sumRef += $row1['totalRef'];
			  $countRef += $row1['countRef'];
		  }
		}
	}
	print_r($arr);
    return ["sum" => $sum, "count" => $count, "sumRef" => $sumRef, "countRef" => $countRef];
    
  }

	$left_all = 0; $right_all = 0; $rang = 0; $left_count = 0; $right_count = 0; $rang = 0;
	//if ($user_id > 0) {
		if ($row['id'] > 1) {
			$resu = mysql_query("select login, type from matrix where sponsor=".$row['id']);
			if (mysql_num_rows($resu) > 0) {
			$l = 0;
			while ($rowu = mysql_fetch_array($resu)) {
				$l++;
				if ($rowu['type'] == 1) {
					$left_nodes_all = nodecountall($rowu['login'], $row['id'], $date);
					$left_all = $left_nodes_all["sum"];
					$left_ref = $left_nodes_all["sumRef"];
					$left_count_all = $left_nodes_all["count"];
					$left_count_ref = $left_nodes_all["countRef"];
				}
				else {
					$right_nodes_all = nodecountall($rowu['login'], $row['id'], $date);
					$right_all = $right_nodes_all["sum"];
					$right_ref = $right_nodes_all["sumRef"];
					$right_count_all = $right_nodes_all["count"];
					$right_count_ref = $right_nodes_all["countRef"];
				}
			}
			}
			if ($left_count_all == "") $left_count_all = 0;
			if ($right_count_all == "") $right_count_all = 0;
			if ($left_all >= $milestone[1] && $right_all >= $milestone[1] && $left_ref >= $milestoneRef[1] && $right_ref >= $milestoneRef[1] && $left_count_ref >= 2 && $right_count_ref >= 2) $rang = 1;
			if ($left_all >= $milestone[2] && $right_all >= $milestone[2] && $left_ref >= $milestoneRef[2] && $right_ref >= $milestoneRef[2] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 2;
			if ($left_all >= $milestone[3] && $right_all >= $milestone[3] && $left_ref >= $milestoneRef[3] && $right_ref >= $milestoneRef[3] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 3;
			if ($left_all >= $milestone[4] && $right_all >= $milestone[4] && $left_ref >= $milestoneRef[4] && $right_ref >= $milestoneRef[4] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 4;
			if ($left_all >= $milestone[5] && $right_all >= $milestone[5] && $left_ref >= $milestoneRef[5] && $right_ref >= $milestoneRef[5] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 5;
			if ($left_all >= $milestone[6] && $right_all >= $milestone[6] && $left_ref >= $milestoneRef[6] && $right_ref >= $milestoneRef[6] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 6;
			if ($left_all >= $milestone[7] && $right_all >= $milestone[7] && $left_ref >= $milestoneRef[7] && $right_ref >= $milestoneRef[7] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 7;
			if ($left_all >= $milestone[8] && $right_all >= $milestone[8] && $left_ref >= $milestoneRef[8] && $right_ref >= $milestoneRef[8] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 8;
			if ($left_all >= $milestone[9] && $right_all >= $milestone[9] && $left_ref >= $milestoneRef[9] && $right_ref >= $milestoneRef[9] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 9;
			if ($left_all >= $milestone[10] && $right_all >= $milestone[10] && $left_ref >= $milestoneRef[10] && $right_ref >= $milestoneRef[10] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 10;
			if ($left_all >= $milestone[11] && $right_all >= $milestone[11] && $left_ref >= $milestoneRef[11] && $right_ref >= $milestoneRef[11] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 11;
			
		}
	//}
		
	echo $row['rang'].' -> '.$rang.'<br>'.$left_all.' : '.$left_ref.' : '.$left_count_ref.' - '.$right_all.' : '.$right_ref.' : '.$right_count_ref;
		
?>