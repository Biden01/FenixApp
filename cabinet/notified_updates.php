<?php
	include("db_connect.php");
	$user_id = $_POST['user_id'];
	mysql_query("update users set active_time='".date("Y-m-d H:i:s")."' where login='".$user_id."'");
?>