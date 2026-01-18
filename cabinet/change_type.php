<?php
include("db_connect.php");
$user_id = intval($_POST['user_id']);
$type = 0;
$types = ['Клиент', 'Лидер'];
$result = mysql_query("select type from users where id=".$user_id);
if (mysql_num_rows($result) > 0) {
	$row = mysql_fetch_array($result);
	if ($row['type'] == 0) $type = 1; else $type = 0;
	mysql_query("update users set type=".$type." where id=".$user_id);
}
echo $types[$type];
?>