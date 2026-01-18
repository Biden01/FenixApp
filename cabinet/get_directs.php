<?php

include "db_connect.php";
$login = mysql_escape_string($_POST['login']);
$return_arr = array();

$rate = 450;
$qu = [0, 50, 100, 200, 400, 1000, 3000, 10500, 21000, 750000, 290000, 900000, 30000000, 80000000];
$rates = [0, 0, 0.08, 0.09, 0.12, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$bonus_rates = [0, 0.05, 0.10, 0.12, 0.20, 0, 0, 0, 0, 0, 0, 0];
$amounts = [0, 25200, 50400, 100800, 201600, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$milestones = [0, 150, 300, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Partner', 'Client', 'Start', 'Business', 'VIP', 'Manager', 'Director', 'Silver Dirctor', 'Gold Director', 'President', 'Consul', 'Silver Consul', 'Gold Consul', 'Diamond', 'Gold Diamond'];
$types = ['Клиент', 'Лидер'];

$query = "SELECT * FROM users where sponsor_login='".$login."'";

$result = mysql_query($query);

while($row = mysql_fetch_array($result)){
	$login = $row['login'];
    $id = $row['id'];
	$fio = $row['fio'];
	$type = $types[$row['type']];
    $sponsor = $row['sponsor_login'];
    $carat = $statuses[$row['status']];
	$leaf = 0; $active = 0;
	$product = $statuses[$row['status2']].'/'.$qu[$row['status2']];
	$total_qv = $row['revenue'];
	echo '{id: '.$id.', login:"'.$login.'", fio:"'.$fio.'", type:"'.$type.'", sponsor:"'.$sponsor.'", carat:"'.$carat.'", product:"'.$product.'", total_qv:"'.$total_qv.'", date_reg:"'.$date_reg.'" },';
    $return_arr[] = array("login" => $login,
                    "id" => $id,
                    "fio" => $fio,
                    "type" => $type,
                    "sponsor" => $sponsor,
                    "carat" => $carat.'/'.$childs,
                    "total_qv" => $total_qv,
					"product" => $product,
                    "date_reg" => $date_reg);
}

// Encoding array in JSON format
echo json_encode($return_arr);

?>