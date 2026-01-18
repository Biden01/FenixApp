<?php
include("db_connect.php");
$user_id = intval($_POST['user_id']);
$goods_status = intval($_POST['goods_status']);
mysql_query("update users set goods=".$goods_status." where id=".$user_id);
?>