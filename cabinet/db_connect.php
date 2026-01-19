<?php

ini_set('session.use_cookies', true);
	
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = getenv('DB_PORT') ?: '3306';
$db_user = getenv('DB_USER') ?: 'abisorga_main';
$db_pass = getenv('DB_PASSWORD') ?: 'Qini37@34';
$db_name = getenv('DB_NAME') ?: 'abisorga_fenixcom_new';

$con = mysql_connect($db_host.':'.$db_port, $db_user, $db_pass)
	or die("База временно недоступна. Ошибка: " . mysql_error());

//select a database to work with
mysql_select_db($db_name, $con) or die("Ошибка выбора БД: " . mysql_error());

mysql_query("SET time_zone = '+5:00'") or die("Ошибка установки таймзоны: " . mysql_error());
mysql_set_charset("utf8", $con);

?>