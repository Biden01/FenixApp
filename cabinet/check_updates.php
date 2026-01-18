<?php
	include("db_connect.php");
	$user_id = $_POST['user_id'];
	$date_last = $_POST['date_last'];
	if ($date_last == '0000-00-00 00:00:00') $date_last = date('l - Y-m-d H:i:s', strtotime("this week"));
	$res = mysql_query("select * from m_transfer where login_id='".$user_id."' and sent_time>'".$date_last."'");
	if (mysql_num_rows($res) > 0) echo "true"; else echo "false";
?>