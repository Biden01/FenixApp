<?php

include("db_connect.php");
date_default_timezone_set('Asia/Almaty');
$date = date("Y-m-d H:i:s");

$result = mysql_query("select * from binarybonus where post_date='2021-12-20'");
echo mysql_num_rows($result);
while ($row = mysql_fetch_array($result)) {
	//mysql_query("update users set akwa=akwa-".$row['totalkzt']." where id=".$row['user_id']);
}

?>