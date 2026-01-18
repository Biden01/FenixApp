<?php

ini_set('session.use_cookies', true);
ini_set('session.save_path', '/var/lib/php5/');
	
$con = mysql_connect('srv-pleskdb20.ps.kz:3306', 'brillia2_rstar', 'I_3u268ah') 
	or die("База временно недоступна");

//select a database to work with
mysql_select_db("brillia2_rstar", $con);

mysql_query("SET GLOBAL time_zone = '+6:00'");
mysql_set_charset("utf8", $con);

?>