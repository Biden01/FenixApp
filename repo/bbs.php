<?php

include('db_connect.php');

date_default_timezone_set('Asia/Almaty');
$datenow = date('Y-m-d H:i:s');
$rate = 417;

$limits = [0, 75, 150, 300, 500, 1500, 2500, 3000, 3500, 4500, 5000, 6000, 8000, 10000];
$bls = [0, 12, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0, 0];
$rates = [0, 0.08, 0.08, 0.08, 0.10, 0.10, 0.10, 0.16, 0.16, 0.16, 0.16, 0.17, 0.17, 0.17];
$liders = [0, 0, 0, 0, 0, 0, 0, 0, 300, 800, 1000, 5000, 10000];
$apartments = [0, 0, 0, 0, 0, 0, 0, 0, 200, 300, 500, 0, 0];
$quickstart = [0, 1, 2, 3, 10, 15, 25, 0, 0, 0, 0, 0];
$amounts = [0, 25, 50, 90, 160, 350, 670, 0, 0, 0, 0, 0];
$milestones = [0, 150, 300, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Guest', 'Beginner', 'Consultant', 'Advisor', 'Partner', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Rich Holder'];
$totalbbs = 0;
$result = mysql_query("select * from users where reset_time < date('".$datenow."')");
if (mysql_num_rows($result) > 0) {
	while ($row = mysql_fetch_array($result)) {
		$weektime = new DateTime($row['reset_time']);
		$date = $weektime->add(new DateInterval('P7D'));
		$weektime = $date->format('Y-m-d');
		$resw = mysql_query("select distinct user_id, status from m_transfer where login_id=".$row['id']." and sent_time>='".$row['reset_prev_time']."' and sent_time<='".$row['reset_time']."' order by id desc");
		$partners = mysql_num_rows($resw);
		echo $partners.' '.$weektime.'<br>';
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
			mysql_query("insert into bbs (user_id, amount, partners, post_time) values (".$row['id'].", ".$bbs.", ".$n.", '".$datenow."')");	
			mysql_query("update users set akwa=akwa+".$bbs.", reset_prev_time='".$row["reset_time"]."', reset_time='".$weektime."' where id=".$row['id']);
		}
		else mysql_query("update users set reset_prev_time='".$row["reset_time"]."', reset_time='".$weektime."' where id=".$row['id']);
	}
	echo $totalbbs.'<br>'.mysql_num_rows($result);
}

?>