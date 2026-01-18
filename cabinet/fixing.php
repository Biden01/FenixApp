<?php
die();
include("db_connect.php");
date_default_timezone_set('Asia/Almaty');
$bls = [0, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0];
$bonuses = [0, 830, 2000, 4000, 7000, 16000, 0, 0, 0, 0, 0];
$quickstart = [0, 830, 1000, 3000, 5000, 7000, 0, 0, 0, 0, 0];
$amounts = [0, 17500, 35000, 65000, 135000, 280000, 0, 0, 0, 0, 0];
$milestones = [0, 0, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Guest', 'Start', 'Partner', 'Basic', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Shareholder'];

$result_u = mysql_query("select * from upgrades order by id asc");
if (mysql_num_rows($result_u)) {
	while ($row_u = mysql_fetch_array($result_u)) {
		$status = $row_u["new_status"];
		$result = mysql_query("select * from users where id = ".$row_u["user_id"]);
		$row = mysql_fetch_array($result);
		//mysql_query("update users set ref_bon = ref_bon+".($bonuses[$status] - $bonuses[$row['status']]).", akwa=akwa+".($bonuses[$status] - $bonuses[$row['status']])." where id=".$row['sponsor']);
		//mysql_query("update m_transfer set amount=".$bonuses[$status].", line=".$bls[$status].", status=".$status." where user_id=".$row['id']);
		mysql_query("insert into m_transfer ( login_id, amount, line, status, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".($bonuses[$status] - $bonuses[$row_u['old_status']]).", '".($bls[$status] - $bls[$row_u['old_status']])."', ".$status.", '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') ");
		echo "insert into m_transfer ( login_id, amount, line, status, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".($bonuses[$status] - $bonuses[$row_u['old_status']]).", ".($bls[$status] - $bls[$row_u['old_status']]).", ".$status.", '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') <br>";
		//mysql_query("update matrix_s set status=".$status.", revenue=revenue+".($bls[$status]-$bls[$row['status']])." where login_id=".$row['id']);
		//mysql_query("insert into upgrades (user_id, old_status, new_status, post_time) values (".$row['id'].", ".$row['status'].", ".$status.", '".date('Y-m-d H:i:s')."')");
		/*$sponsor = $row['sponsor'];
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
					mysql_query("update matrix_s set revenue=revenue+".($bls[$status]-$bls[$row['status']]).", status=status+1 where login_id=".$sponsor);
					mysql_query("update users set revenue=revenue+".($bls[$status]-$bls[$row['status']]).", status=status+1 where id=".$sponsor);
					if ($row_sponsor['status'] > 6) mysql_query("update users set akwa=akwa+".($liders[$row_sponsor['status']]*417)." where id=".$sponsor);
					mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$sponsor.", ".$row_sponsor['status'].", ".($row_sponsor['status']+1).", '".date('Y-m-d H:i:s')."')");
				}
				else {
					mysql_query("update matrix_s set revenue=revenue+".($bls[$status]-$bls[$row['status']])." where login_id=".$sponsor);
					mysql_query("update users set revenue=revenue+".($bls[$status]-$bls[$row['status']])." where id=".$sponsor);
				}
				$sponsor = $row_sponsor['sponsor'];
			}
			else $flag_s = false;
		}*/
	}
}
?>