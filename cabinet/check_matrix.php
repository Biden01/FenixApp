<?php

include('db_connect.php');


	$result = mysql_query("select t.*, u.child from m_transfer as t left join users as u on t.user_id=u.id order by t.id asc");
	if (mysql_num_rows($result) > 0) {
		while ($row = mysql_fetch_array($result)) {
			echo $row['user_login'].' - '.$row['login_id'].'<br>';
			$sponsor = $row['login_id'];
			$flag = false;
			while (!$flag) {
				$res = mysql_query("select login from matrix where type=".$row['child']." and sponsor=".$sponsor);
				if (mysql_num_rows($res) == 0) {
					//mysql_query("insert into matrix (login, sponsor, type, status, amount, post_time) values ('".$row['user_login']."', ".$sponsor.", ".$row['child'].", ".$row['status'].", ".$row['line'].", '".$row['sent_time']."')");
					$flag = true;
				}
				else {
					$sponsor = intval(mysql_result($res, 0));
				}
			}
		}
	}

		
?>