<?php

include("db_connect.php");
date_default_timezone_set('Asia/Almaty');

$limits = [0, 75, 150, 300, 500, 1500, 2500, 3000, 3500, 4500, 5000, 6000, 8000, 10000];
$bls = [0, 12, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0, 0];
$rates = [0, 0.08, 0.08, 0.08, 0.10, 0.10, 0.10, 0.13, 0.15, 0.16, 0.16, 0.17, 0.17, 0.20];
$liders = [0, 0, 0, 0, 0, 0, 0, 0, 300, 800, 1000, 5000, 10000];
$apartments = [0, 0, 0, 0, 0, 0, 0, 0, 200, 300, 500, 0, 0];
$bonuses = [0, 1.8, 3.75, 7.5, 24, 48, 96, 0, 0, 0, 0, 0];
$quickstart = [0, 0, 3.75, 7.5, 24, 48, 96, 0, 0, 0, 0, 0];
$amounts = [0, 25, 50, 90, 160, 350, 670, 0, 0, 0, 0, 0];
$milestones = [0, 150, 300, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Guest', 'Beginner', 'Consultant', 'Advisor', 'Partner', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Rich Holder'];

$sum = 0;
$result = mysql_query("select * from users order by id asc");
while ($row = mysql_fetch_array($result)) {
	$totalbl1 = 0; 
	$totalbl2 = 0; 
	$totalbl3 = 0;
	$totalbl4 = 0;
	$totalbl5 = 0;
	$result1 = mysql_query("select * from users where sponsor=".$row['id']);
	if (mysql_num_rows($result1) > 0) {
		while ($row1 = mysql_fetch_array($result1)) {
			$totalsum1 = 0;
			$res_b1 = mysql_query("select totalsum from binarybonus where user_id=".$row1['id']." and YEARWEEK(post_date,1)=YEARWEEK(CURDATE(),1) order by id desc limit 0,1");
			echo mysql_error();
			if (mysql_num_rows($res_b1) > 0) {
				$totalsum1 = mysql_result($res_b1,0);
				if ($totalsum1>0) mysql_query("insert into matchingbonus_details (sender, receiver, amount, sent_time) values ('".$row1['login']."', '".$row['login']."', ".($totalsum1*$rates[$row1['status']]*0.10).", '".date('Y-m-d H:i:s')."')");
			}
			$totalbl1 += $totalsum1*$rates[$row1['status']];
			//echo $totalsum1.'<br>';
			$result2 = mysql_query("select * from users where sponsor=".$row1['id']);
			if (mysql_num_rows($result2) > 0) {
				while ($row2 = mysql_fetch_array($result2)) {
					$totalsum2 = 0;
					$res_b2 = mysql_query("select totalsum from binarybonus where user_id=".$row2['id']." and YEARWEEK(post_date,1)=YEARWEEK(CURDATE(),1) order by id desc limit 0,1");
					if (mysql_num_rows($res_b2) > 0) {
						$totalsum2 = mysql_result($res_b2,0);
						if ($totalsum2>0) mysql_query("insert into matchingbonus_details (sender, receiver, amount, sent_time) values ('".$row2['login']."', '".$row['login']."', ".($totalsum2*$rates[$row2['status']]*0.10).", '".date('Y-m-d H:i:s')."')");
					}
					$totalbl2 += $totalsum2*$rates[$row2['status']];
					//echo $totalsum2.'<br>';
					$result3 = mysql_query("select * from users where sponsor=".$row2['id']);
					if (mysql_num_rows($result3) > 0) {
						while ($row3 = mysql_fetch_array($result3)) {
							$totalsum3 = 0;
							$res_b3 = mysql_query("select totalsum from binarybonus where user_id=".$row3['id']." and YEARWEEK(post_date,1)=YEARWEEK(CURDATE(),1) order by id desc limit 0,1");
							if (mysql_num_rows($res_b3) > 0) {
								$totalsum3 = mysql_result($res_b3,0);
								if ($totalsum3>0) mysql_query("insert into matchingbonus_details (sender, receiver, amount, sent_time) values ('".$row3['login']."', '".$row['login']."', ".($totalsum3*$rates[$row3['status']]*0.05).", '".date('Y-m-d H:i:s')."')");
							}
							$totalbl3 += $totalsum3*$rates[$row3['status']];
							$result4 = mysql_query("select * from users where sponsor=".$row3['id']);
							if (mysql_num_rows($result4) > 0) {
								while ($row4 = mysql_fetch_array($result4)) {
									$totalsum4 = 0;
									$res_b4 = mysql_query("select totalsum from binarybonus where user_id=".$row4['id']." and YEARWEEK(post_date,1)=YEARWEEK(CURDATE(),1) order by id desc limit 0,1");
									if (mysql_num_rows($res_b4) > 0) {
										$totalsum4 = mysql_result($res_b4,0);
										if ($totalsum4>0) mysql_query("insert into matchingbonus_details (sender, receiver, amount, sent_time) values ('".$row4['login']."', '".$row['login']."', ".($totalsum4*$rates[$row4['status']]*0.03).", '".date('Y-m-d H:i:s')."')");
									}
									$totalbl4 += $totalsum4*$rates[$row4['status']];
									$result5 = mysql_query("select * from users where sponsor=".$row4['id']);
									if (mysql_num_rows($result5) > 0) {
										while ($row5 = mysql_fetch_array($result5)) {
											$totalsum5 = 0;
											$res_b5 = mysql_query("select totalsum from binarybonus where user_id=".$row5['id']." and YEARWEEK(post_date,1)=YEARWEEK(CURDATE(),1) order by id desc limit 0,1");
											if (mysql_num_rows($res_b5) > 0) {
												$totalsum5 = mysql_result($res_b5,0);
												if ($totalsum5>0) mysql_query("insert into matchingbonus_details (sender, receiver, amount, sent_time) values ('".$row5['login']."', '".$row['login']."', ".($totalsum5*$rates[$row5['status']]*0.02).", '".date('Y-m-d H:i:s')."')");
											}
											$totalbl5 += $totalsum5*$rates[$row5['status']];
										}						
									}
								}						
							}
						}						
					}					
				}				
			}	
		}		
	}
	$total = ($totalbl1*0.10)+($totalbl2*0.10)+($totalbl3*0.05)+($totalbl4*0.03)+($totalbl5*0.02);
	mysql_query("insert into matchingbonus (user_id, total, post_date) values (".$row['id'].", ".$total.", '".date('Y-m-d H:i:s')."')");
	mysql_query("update users set akwa=akwa+".$total." where id=".$row['id']);
	echo $row['id'].' - '.$total.'<br>';
	$sum += $total;
}
mysql_close();
echo $sum;

?>