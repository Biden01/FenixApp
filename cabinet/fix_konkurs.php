<?php
die();
include("db_connect.php");
/*$res = mysql_query("select * from upgrades where id>142 and id<146 and new_status<4");
while ($row = mysql_fetch_array($res)) {
$id = $row['user_id'];
$kk = 0; $k_count = pow(2, $row['new_status']-1)-pow(2, $row['old_status']-1);
$date = $row['post_time'];
while ($kk < $k_count) {
	$code = rand(100000,999999);
	$res_k = mysql_query("select code from konkurs where code='".$code."'");
	if (mysql_num_rows($res_k) == 0) {
		mysql_query("insert into konkurs (user_id, code, status, post_time) values (".$id.", '".$code."', 0, '".$date."')");
		$kk++;
	}
}
}*/

$id = 10;
$kk = 0; $k_count = 7;
$date = '2024-07-22 22:20:37';
while ($kk < $k_count) {
	$code = rand(100000,999999);
	$res_k = mysql_query("select code from konkurs where code='".$code."'");
	if (mysql_num_rows($res_k) == 0) {
		mysql_query("insert into konkurs (user_id, code, status, post_time) values (".$id.", '".$code."', 0, '".$date."')");
		$kk++;
	}
}

?>