<?php
die();
include("db_connect.php");
date_default_timezone_set('Asia/Almaty');
$res = mysql_query("select id, status from users order by id desc");
$liders = [0, 0, 0, 0, 0, 0, 300, 900, 2700, 5000, 10000];
while ($row = mysql_fetch_array($res)) {
	$sponsor = $row['id'];
	//$flag_s = true;
	//while ($sponsor > 0 && $flag_s) {			
		//$res_sponsor = mysql_query("select * from matrix_s where login_id=".$sponsor);
		//if (mysql_num_rows($res_sponsor) > 0) {
			$row_sponsor = mysql_fetch_array($res_sponsor);
			$eligible = 0;
			$resx = mysql_query("select status from users where sponsor=".$sponsor." order by status desc, id asc limit 0,3");
			while ($rowx = mysql_fetch_array($resx)) {
				if ($rowx['status'] >= $row['status']) $eligible++;	
			}
			if ($eligible == 3) {// && ($row_sponsor['revenue']+$bls[$product_id+1])>=$milestones[$row_sponsor['status']+1]) {
				//mysql_query("update matrix_s set status=status+1 where login_id=".$sponsor);
				//mysql_query("update users set status=status+1 where id=".$sponsor);
				//if ($row['status'] > 5) mysql_query("update users set akwa=akwa+".($liders[$row['status']]*417)." where id=".$sponsor);
				//mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$sponsor.", ".$row['status'].", ".($row['status']+1).", '".date('Y-m-d H:i:s')."')");
				echo $sponsor."<br>";
			}
			//$sponsor = $row['sponsor'];
		//}
		//else $flag_s = false;
	//}
}

?>