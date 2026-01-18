<?php

include("db_connect.php");
date_default_timezone_set('Asia/Almaty');
$date = date("Y-m-d H:i:s");

$result = mysql_query("select * from users where status>3");
while ($row = mysql_fetch_array($result)) {
	$flag = true;
	while ($flag) {
		$code = rand(100000,999999);
		$res = mysql_query("select code from konkurs where code='".$code."'");
		if (mysql_num_rows($res) == 0) {
			mysql_query("insert into konkurs (user_id, code, status, post_time) values (".$row['id'].", '".$code."', 0, '".$date."')");
			$flag = false;
		}
	}
}

?>