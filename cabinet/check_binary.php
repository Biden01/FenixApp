<?php

include('db_connect.php');


	$result = mysql_query("select * from matrix_v where id>1 order by id asc");
	if (mysql_num_rows($result) > 0) {
		while ($row = mysql_fetch_array($result)) {
				if ($row['user_id']%2==0) $type = 1; else $type = 2;
				echo $row['login_id'].' - '.$row['user_id'].' : '.$type.'<br>';
				if ($row['user_id'] == 9223372036854775807) {
					$resx = mysql_query("select t.*, u.child from m_transfer as t left join users as u on t.user_id=u.id where t.user_id=".$row['login_id']." order by t.id asc");
					if (mysql_num_rows($resx) > 0) {
						$rowx = mysql_fetch_array($resx);
						$sponsor = $rowx['login_id'];
						$flag = false;
						while (!$flag) {
							$res = mysql_query("select login from matrix_0 where type=".$rowx['child']." and sponsor=".$sponsor);
							if (mysql_num_rows($res) == 0) {
								//mysql_query("insert into matrix_0 (login, sponsor, type, amount) values ('".$rowx['user_login']."', ".$sponsor.", ".$rowx['child'].", ".$rowx['line'].")");
								$flag = true;
							}
							else {
								$sponsor = intval(mysql_result($res, 0));
							}
						}
					}
				}
				else {
				$res = mysql_query("select login_id from matrix_v where user_id=".intval($row['user_id']/2));
				if (mysql_num_rows($res) > 0) {
					$sponsor = mysql_result($res, 0);
					//mysql_query("insert into matrix_0 (login, sponsor, type, amount) values ('".$row['login']."', ".$sponsor.", ".$type.", ".$row['amount'].")");
				}
				}
		}
	}

		
?>