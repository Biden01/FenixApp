<?php
include "db_connect.php";
require_once "constants.php";

$login = mysql_escape_string($_POST['login']);
$return_arr = array();

$query = "SELECT * FROM users where sponsor_login='".$login."'";
$result = mysql_query($query);

if ($result) {
    while($row = mysql_fetch_array($result)){
        $login_child = $row['login'];
        $id = $row['id'];
        $fio = $row['fio'];
        $type = $types[$row['type']];
        $sponsor = $row['sponsor_login'];
        $carat = $statuses[$row['status']];
        $product = $statuses[$row['status2']].'/'.$qu[$row['status2']];
        $total_qv = $row['revenue'];
        
        $return_arr[] = array(
            "login" => $login_child,
            "id" => $id,
            "fio" => $fio,
            "type" => $type,
            "sponsor" => $sponsor,
            "carat" => $carat,
            "total_qv" => $total_qv,
            "product" => $product
        );
    }
}

header('Content-Type: application/json');
echo json_encode($return_arr);
?>