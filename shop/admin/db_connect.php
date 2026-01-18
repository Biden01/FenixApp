<?php

$con = mysql_connect('db', 'fenix_user', 'fenix_password')
	or die("База временно недоступна");

//select a database to work with
mysql_select_db("fenixcom", $con);

mysql_query("SET GLOBAL time_zone = '+5:00'");
mysql_set_charset("utf8", $con);

?>