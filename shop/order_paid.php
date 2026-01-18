<?php
include("admin/db_connect.php");

$plan = intval($_POST['plan_id']);
$user_id = mysql_escape_string($_POST['user_id']);
$amount = intval($_POST['amount']);

switch ($plan) {
	case 'STANDARD':
		$plan_id = 1;
		$month = 1;
		break;
	case 'BUSINESS':
		$plan_id = 2;
		$month = 3;
		break;
	case 'PREMIUM':
		$plan_id = 3;
		$month = 6;
		break;
	default:
		$plan_id = 0;
}

date_default_timezone_set('Asia/Almaty');
$date = date("Y-m-d H:i:s");
$date_valid = date("Y-m-d H:i:s", strtotime('+'.$month.' months'));
mysql_query("insert into orders (user_email, plan, amount, status, post_time, paid_time) values ( '".$user_id."', ".$plan_id.", ".$amount.", 1, '".$date."', '".$date."')");
mysql_query("update users set plan=".$plan_id.", valid_date='".$date_valid."' where email='".$user_id."'");

?>