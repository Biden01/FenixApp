<?php
include("db_connect.php");
$user_id = intval($_POST['user_id']);
$res = mysql_query("select * from users where sponsor=".$user_id);
if (mysql_num_rows($res) > 0) {
	header('Access-Control-Allow-Origin: *');
	header('Content-type: application/json');
    $response = array();
    $k = 0;
	while ($row = mysql_fetch_array($res)) {
		$response[$k++] = array(
			'id' => $row['id'],
			'phone'=> $row['phone'],
			'reg_time'=> $row['reg_time']
		);
	}
	echo json_encode($response); 
}
?>