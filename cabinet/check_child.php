<?php

include('db_connect.php');


	$result = mysql_query("select * from matrix_v order by id");
	if (mysql_num_rows($result) > 0) {
		while ($row = mysql_fetch_array($result)) {
			if ($row['user_id'] % 2 == 0) {
					mysql_query("update users set child = 1 where child = 0 and id=".$row['login_id']);
			}
			else {
				mysql_query("update users set child = 2 where child = 0 and id=".$row['login_id']);
			}
		}
	}

		
?>