<?php
include("db_connect.php");
date_default_timezone_set('Asia/Almaty');
$bls = [0, 120, 240, 480, 0, 0, 0, 0, 0];
$bonuses = [0, 4000, 7000, 16000, 0, 0, 0, 0, 0];
$quickstart = [0, 3000, 5000, 7000, 0, 0, 0, 0, 0];
$amounts = [0, 65000, 135000, 280000, 0, 0, 0, 0, 0];
$milestones = [0, 0, 600, 5000, 15000, 30000, 100000, 500000, 1500000];
$statuses = ['', 'Partner', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Shareholder'];
$result = mysql_query("select * from users where revenue=0 and status>0 order by id desc");
if (mysql_num_rows($result) > 0) {
	while ($row = mysql_fetch_array($result)) {
	$revenue = 0;
	if ($row['revenue'] == 0) {		
		$revenue = mysql_result(mysql_query("select sum(revenue) from matrix_s where sponsor=".$row['id']),0);
		$row['revenue'] = $revenue;
		echo $revenue."<br>";
		if ($revenue > 0) {
			$add = mysql_result(mysql_query("select line from m_transfer where user_id=".$row['id']), 0);
			mysql_query("insert into matrix_s (login, login_id, sponsor, status, revenue, post_time) values ('".$row['login']."', ".$row['id'].", ".$row['sponsor'].", ".$row['status'].", ".($revenue+$add).", '".date('Y-m-d H:i:s')."')");	
			$sponsor = $row['sponsor'];
			$product_id = $row['status']-1;
			$flag_s = true;
			while ($sponsor > 0 && $flag_s) {			
				$res_sponsor = mysql_query("select * from matrix_s where login_id=".$sponsor);
				if (mysql_num_rows($res_sponsor) > 0) {
					$row_sponsor = mysql_fetch_array($res_sponsor);
					$eligible = mysql_result(mysql_query("select count(*) from matrix_s where sponsor=".$sponsor." and status>=".$row_sponsor['status']),0);
					if ($eligible == 3 && ($row_sponsor['revenue']+$bls[$product_id+1])>=$milestones[$row_sponsor['status']+1]) {
						mysql_query("update matrix_s set revenue=revenue+".$bls[$product_id+1].", status=status+1 where login_id=".$sponsor);
						mysql_query("update users set revenue=revenue+".$bls[$product_id+1].", status=status+1 where id=".$sponsor);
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
		}
		/*$eligible = mysql_result(mysql_query("select count(*) from matrix_s where sponsor=".$row['id']." and status>=".$row['status']." order by id asc limit 0,3"),0);
		if ($eligible == 3 && $row['revenue']>=$milestones[$row['status']+1]) {
			mysql_query("update matrix_s2 set revenue=revenue+".$bls[$row['status']].", status=status+1 where login_id=".$row['id']);
			mysql_query("update users set status=status+1 where id=".$row['id']);
			mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$row['id'].", ".$row['status'].", ".($row['status']+1).", '".date('Y-m-d H:i:s')."')");
		}*/
	}
	}
}
?>