<?php

include("db_connect.php");
date_default_timezone_set('Asia/Almaty');

$limits = [0, 1000, 5000, 10000, 50000, 100000, 500000, 1000000, 5000000, 10000000, 50000000, 100000000, 500000000, 1000000000];
//$rates = [0, 0.08, 0.08, 0.08, 0.10, 0.10, 0.10, 0.13, 0.15, 0.16, 0.16, 0.17, 0.17, 0.20];
$check = [0, 0.10, 0.10, 0.05, 0.03, 0.02];
$rate = 450;
$qu = [0, 50, 100, 200, 400, 1000, 3000, 10500, 21000, 750000, 290000, 900000, 30000000, 80000000];
$rates = [0, 0, 0.08, 0.09, 0.12, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$bonus_rates = [0, 0.05, 0.10, 0.12, 0.20, 0, 0, 0, 0, 0, 0, 0];
$amounts = [0, 25200, 50400, 100800, 201600, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$milestones = [0, 150, 300, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Partner', 'Client', 'Start', 'Business', 'VIP', 'Manager', 'Director', 'Silver Dirctor', 'Gold Director', 'President', 'Consul', 'Silver Consul', 'Gold Consul', 'Diamond', 'Gold Diamond'];

$sum = 0;
$result = mysql_query("select * from users order by id asc");
while ($row = mysql_fetch_array($result)) {
	$total_m = 0;
	if ($row['rang'] == 3) {
		$res_m = mysql_query("select * from users where sponsor=".$row['id']);	
		if (mysql_num_rows($res_m) > 0) {
			while ($row_m = mysql_fetch_array($row_m)) {
				$qv = mysql_result(mysql_query("select totalkzt from binarybonus where user_id=".$row_m['id']." order by id desc limit 0,1"),0);
				$m_b = $qv*0.10;
				$total_m += $m_b;
			}
		}
	}
	if ($row['rang'] == 4) {
		$res_m = mysql_query("select * from users where sponsor=".$row['id']);	
		if (mysql_num_rows($res_m) > 0) {
			while ($row_m = mysql_fetch_array($res_m)) {
				$qv = mysql_result(mysql_query("select totalkzt from binarybonus where user_id=".$row_m['id']." order by id desc limit 0,1"),0);
				$m_b = $qv*0.10;
				$total_m += $m_b;
				$res_m_1 = mysql_query("select * from users where sponsor=".$row_m['id']);	
				if (mysql_num_rows($res_m_1) > 0) {
					while ($row_m_1 = mysql_fetch_array($res_m_1)) {
						$qv_1 = mysql_result(mysql_query("select totalkzt from binarybonus where user_id=".$row_m_1['id']." order by id desc limit 0,1"),0);
						$m_b_1 = $qv_1*0.08;
						$total_m += $m_b_1;
					}
				}
			}
		}
	}
	mysql_query("insert into matchingbonus (user_id, total, post_date) values (".$row['id'].", ".$total_m.", '".date('Y-m-d H:i:s')."')");
	mysql_query("update users set matching=matching+".$total_m." where id=".$row['id']);
	echo $row['id'].' - '.$total_m.'<br>';
	$sum += $total_m;
}
mysql_close();
echo $sum;

?>