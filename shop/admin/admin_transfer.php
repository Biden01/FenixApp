<?php

session_start();
include('db_connect.php');
include "smsc_api.php";
include "m_func.php";
$result = mysql_query("select * from users where phone='".$_SESSION['phone']."'");
$flag = false; $message = "";
date_default_timezone_set('Asia/Aqtau');

if (mysql_num_rows($result) != 0 && ($_SESSION['phone'] == '87782424444' || $_SESSION['phone'] == '87757515018')) {

	//if ($row['insta'] == '') {
	//	header("Location: profile.php");
	//	die();
	//} 
	
	if (isset($_POST['sub_promix'])) {
		$amount = 1000;
		$user_id = intval($_POST["user_id2"]);
		$sponsor_id = intval(mysql_escape_string($_POST['promix_sponsor_id']));
		$user_type = intval($_POST["user_type"]);
		$sponsor_type = intval($_POST["sponsor_type"]);
		$phone = mysql_result(mysql_query("select phone from users where user_id=".$user_id), 0);
        
        $result_s = mysql_query("select * from promix where user_id=".$sponsor_id);

		if (mysql_num_rows($result_s) > 0) {
			
			//if (($row['akwa'] - $amount) >= 0) {

				$i = 0; $n = 1;
				$sponsor[0] = $sponsor_id;
                $flags = false;
				while ($sponsor[$i]>0 && $i<$n && !$flag) {
					$result_x = mysql_query("select user_id from promix where type_s=".$sponsor_type." and sponsor_id=".$sponsor[$i]);
					if (mysql_num_rows($result_x)<3) {
                        $k = mysql_num_rows($result_x);
                        mysql_query("insert into promix (sponsor_id, user_id, phone, type_s, type_u) values (".$sponsor[$i].", ".$user_id.", '".$phone."', ".$sponsor_type.", ".$user_type.")");
                        echo mysql_error();
                        $flags = true;
					}
					else {
                        while ($row_x = mysql_fetch_array($result_x)) {
                            $sponsor[] = $row_x['user_id'];
                            $n++;
                        }
                    }
					$i++;
				}
		}
		else $message2 = '<div class="alert alert-danger" role="alert">
                            Пользователь с таким ID не существует.
                        </div>';
	}
	
	if (isset($_POST['sub_m01'])) {
		$user_id = intval($_POST["user_id"]);
        $result = mysql_query("select * from users where user_id=".$user_id);
        if (mysql_num_rows($result) > 0) {
        $row = mysql_fetch_array($result);
		$amount = 625;
		$user_id = intval($row['user_id']);
		$sponsor_id = intval(mysql_escape_string($_POST['pro_sponsor_id']));
		$r = 0;
		$flag_m = false;
		$m1_i = mysql_result(mysql_query("select m01 from users where user_id=".$sponsor_id),0);
		while (!$flag_m && $r<15) {
			$r++;
			$sponsor = array();
			$index = array();
			//if ($r > $m1_i) {
			//	$sponsor_id = 409;
			//	$r = mysql_result(mysql_query("select m01 from users where user_id=409"),0);
			//}
			$result_s = mysql_query("select * from m01 where user_id=".$sponsor_id." and instance=".$r);
			if (mysql_num_rows($result_s) > 0) {
				
				//if (($row['akwa_m01'] - $amount) >= 0) {
					$row_s = mysql_fetch_array($result_s);
					$i = 0; 
					$n = 1; 
					$sponsor[0] = $sponsor_id;
					$index[0] = $row_s['id'];
					while ($sponsor[$i]>0 && $i<3 && !$flag_m) {
						$result_x = mysql_query("select * from m01 where sponsor_id=".$sponsor[$i]." and sponsor_index=".$index[$i]);
						if (mysql_num_rows($result_x)<2) {
							mysql_query("update users set m01=m01+1, m01_status=1, pro=pro+625 where user_id=".$user_id);
							mysql_query("update users set akwa_m01=akwa_m01+25 where user_id=0");
							mysql_query("insert into m01 (sponsor_id, user_id, phone, instance, sponsor_index) values (".$sponsor[$i].", ".$user_id.", '".$row['phone']."', ".($row['m01']+1).", ".$index[$i].")");
							$flag_m = true;

							$res_m = mysql_query("select * from m01 where user_id=".$sponsor[$i]." and id=".$index[$i]);
							if (mysql_num_rows($res_m)>0) {
								$row_m = mysql_fetch_array($res_m);
								if (is_complete_m01($row_m['sponsor_id'], $row_m['sponsor_index'])) {
									mysql_query("update users set m01=m01+1 where user_id=".$row_m['sponsor_id']);
									//reinvest_m1($row_m['sponsor_id'], $row_m['sponsor_index']);
								}
							} 
							echo mysql_error();
						}
						else {
							while ($row_x = mysql_fetch_array($result_x)) {
								$sponsor[] = $row_x['user_id'];
								$index[] = $row_x['id'];
								$n++;
							}
						}
						$i++;
					}
				//}
				//else {
				//	break;
				//}
			}
			
		//}
		}
		}
	}
	
	if (isset($_POST['sub_m02'])) {
		$user_id = intval($_POST["user_id"]);
        $result = mysql_query("select * from users where user_id=".$user_id);
        if (mysql_num_rows($result) > 0) {
        $row = mysql_fetch_array($result);
		$amount = 1250;
		$user_id = intval($row['user_id']);
		$sponsor_id = intval(mysql_escape_string($_POST['pro_sponsor_id']));
		$r = 0;
		$flag_m = false;
		$m1_i = mysql_result(mysql_query("select m02 from users where user_id=".$sponsor_id),0);
		while (!$flag_m && $r<15) {
			$r++;
			$sponsor = array();
			$index = array();
			//if ($r > $m1_i) {
			//	$sponsor_id = 409;
			//	$r = mysql_result(mysql_query("select m02 from users where user_id=409"),0);
			//}
			$result_s = mysql_query("select * from m02 where user_id=".$sponsor_id." and instance=".$r);
			if (mysql_num_rows($result_s) > 0) {
				
				//if (($row['akwa_m02'] - $amount) >= 0) {
					$row_s = mysql_fetch_array($result_s);
					$i = 0; 
					$n = 1; 
					$sponsor[0] = $sponsor_id;
					$index[0] = $row_s['id'];
					while ($sponsor[$i]>0 && $i<3 && !$flag_m) {
						$result_x = mysql_query("select * from m02 where sponsor_id=".$sponsor[$i]." and sponsor_index=".$index[$i]);
						if (mysql_num_rows($result_x)<2) {
							mysql_query("update users set m02=m02+1, m02_status=1, pro=pro+1250 where user_id=".$user_id);
							mysql_query("update users set akwa_m02=akwa_m02+50 where user_id=0");
							mysql_query("insert into m02 (sponsor_id, user_id, phone, instance, sponsor_index) values (".$sponsor[$i].", ".$user_id.", '".$row['phone']."', ".($row['m02']+1).", ".$index[$i].")");
							$flag_m = true;

							$res_m = mysql_query("select * from m02 where user_id=".$sponsor[$i]." and id=".$index[$i]);
							if (mysql_num_rows($res_m)>0) {
								$row_m = mysql_fetch_array($res_m);
								if (is_complete_m02($row_m['sponsor_id'], $row_m['sponsor_index'])) {
									mysql_query("update users set m02=m02+1 where user_id=".$row_m['sponsor_id']);
									//reinvest_m1($row_m['sponsor_id'], $row_m['sponsor_index']);
								}
							} 
							echo mysql_error();
						}
						else {
							while ($row_x = mysql_fetch_array($result_x)) {
								$sponsor[] = $row_x['user_id'];
								$index[] = $row_x['id'];
								$n++;
							}
						}
						$i++;
					}
				//}
				//else {
				//	break;
				//}
			}
			
		//}
		}
		}
	}
	
	if (isset($_POST['sub_m03'])) {
		$user_id = intval($_POST["user_id"]);
        $result = mysql_query("select * from users where user_id=".$user_id);
        if (mysql_num_rows($result) > 0) {
        $row = mysql_fetch_array($result);
		$amount = 2500;
		$user_id = intval($row['user_id']);
		$sponsor_id = intval(mysql_escape_string($_POST['pro_sponsor_id']));
		$r = 0;
		$flag_m = false;
		$m1_i = mysql_result(mysql_query("select m03 from users where user_id=".$sponsor_id),0);
		while (!$flag_m && $r<15) {
			$r++;
			$sponsor = array();
			$index = array();
			//if ($r > $m1_i) {
			//	$sponsor_id = 409;
			//	$r = mysql_result(mysql_query("select m03 from users where user_id=409"),0);
			//}
			$result_s = mysql_query("select * from m03 where user_id=".$sponsor_id." and instance=".$r);
			if (mysql_num_rows($result_s) > 0) {
				
				//if (($row['akwa_m03'] - $amount) >= 0) {
					$row_s = mysql_fetch_array($result_s);
					$i = 0; 
					$n = 1; 
					$sponsor[0] = $sponsor_id;
					$index[0] = $row_s['id'];
					while ($sponsor[$i]>0 && $i<3 && !$flag_m) {
						$result_x = mysql_query("select * from m03 where sponsor_id=".$sponsor[$i]." and sponsor_index=".$index[$i]);
						if (mysql_num_rows($result_x)<2) {
							mysql_query("update users set m03=m03+1, m03_status=1, pro=pro+2500 where user_id=".$user_id);
							mysql_query("update users set akwa_m03=akwa_m03+100 where user_id=0");
							mysql_query("insert into m03 (sponsor_id, user_id, phone, instance, sponsor_index) values (".$sponsor[$i].", ".$user_id.", '".$row['phone']."', ".($row['m03']+1).", ".$index[$i].")");
							$flag_m = true;

							$res_m = mysql_query("select * from m03 where user_id=".$sponsor[$i]." and id=".$index[$i]);
							if (mysql_num_rows($res_m)>0) {
								$row_m = mysql_fetch_array($res_m);
								if (is_complete_m03($row_m['sponsor_id'], $row_m['sponsor_index'])) {
									mysql_query("update users set m03=m03+1 where user_id=".$row_m['sponsor_id']);
									//reinvest_m1($row_m['sponsor_id'], $row_m['sponsor_index']);
								}
							} 
							echo mysql_error();
						}
						else {
							while ($row_x = mysql_fetch_array($result_x)) {
								$sponsor[] = $row_x['user_id'];
								$index[] = $row_x['id'];
								$n++;
							}
						}
						$i++;
					}
				//}
				//else {
				//	break;
				//}
			}
			
		//}
		}
		}
	}
	
	if (isset($_POST['sub_m1'])) {
		$user_id = intval($_POST["user_id"]);
        $result = mysql_query("select * from users where user_id=".$user_id);
        if (mysql_num_rows($result) > 0) {
        $row = mysql_fetch_array($result);
		$amount = 5000;
		$user_id = intval($row['user_id']);
		/*if ($row['user_id'] == 409) {
			mysql_query("update users set m1=m1+1 where user_id=409");
			$res_h = mysql_query("select m1 from users where user_id=409");
			mysql_query("insert into m1 (sponsor_id, user_id, phone, instance, sponsor_index) values (0, 409, '87782424444', ".(mysql_result($res_h,0)).", 0)");
		}
		else {*/
		$sponsor_id = intval(mysql_escape_string($_POST['pro_sponsor_id']));
		$r = 0;
		$flag_m = false;
		$m1_i = mysql_result(mysql_query("select m1 from users where user_id=".$sponsor_id),0);
		while (!$flag_m) {
			$r++;
			$sponsor = array();
			$index = array();
			if ($r > $m1_i) {
				$sponsor_id = 409;
				$r = mysql_result(mysql_query("select m1 from users where user_id=409"),0);
			}
			$result_s = mysql_query("select * from m1 where user_id=".$sponsor_id." and instance=".$r);
			if (mysql_num_rows($result_s) > 0) {
				
				//if (($row['akwa_m'] - $amount) >= 0) {
					$row_s = mysql_fetch_array($result_s);
					$i = 0; 
					$n = 1; 
					$sponsor[0] = $sponsor_id;
					$index[0] = $row_s['id'];
					while ($sponsor[$i]>0 && $i<3 && !$flag_m) {
						$result_x = mysql_query("select * from m1 where sponsor_id=".$sponsor[$i]." and sponsor_index=".$index[$i]);
						if (mysql_num_rows($result_x)<2) {
							mysql_query("update users set m1=m1+1, m1_status=1, pro=pro+5000 where user_id=".$user_id);
							mysql_query("update users set akwa_m=akwa_m+200 where user_id=0");
							mysql_query("insert into m1 (sponsor_id, user_id, phone, instance, sponsor_index) values (".$sponsor[$i].", ".$user_id.", '".$row['phone']."', ".($row['m1']+1).", ".$index[$i].")");
							$flag_m = true;

							$res_m = mysql_query("select * from m1 where user_id=".$sponsor[$i]." and id=".$index[$i]);
							if (mysql_num_rows($res_m)>0) {
								$row_m = mysql_fetch_array($res_m);
								if (is_complete_m1($row_m['sponsor_id'], $row_m['sponsor_index'])) {
									mysql_query("update users set m1=m1+1 where user_id=".$row_m['sponsor_id']);
									//reinvest_m1($row_m['sponsor_id'], $row_m['sponsor_index']);
								}
							} 
							echo mysql_error();
						}
						else {
							while ($row_x = mysql_fetch_array($result_x)) {
								$sponsor[] = $row_x['user_id'];
								$index[] = $row_x['id'];
								$n++;
							}
						}
						$i++;
					}
				//}
				//else $message = '<div class="alert alert-danger" role="alert">
                //                Недостаточно средств. Пожалуйста, проверьте свои счета.
                //            </div>';
			}
			
		}
		}
	}
	
	if (isset($_POST['sub_m2'])) {
		$user_id = intval($_POST["user_id"]);
        $result = mysql_query("select * from users where user_id=".$user_id);
        if (mysql_num_rows($result) > 0) {
        $row = mysql_fetch_array($result);
		$amount = 10000;
		$user_id = intval($row['user_id']);
		/*if ($row['user_id'] == 409) {
			mysql_query("update users set m2=m2+1 where user_id=409");
			$res_h = mysql_query("select m2 from users where user_id=409");
			mysql_query("insert into m2 (sponsor_id, user_id, phone, instance, sponsor_index) values (0, 409, '87782424444', ".(mysql_result($res_h,0)).", 0)");
		}
		else {*/
		$sponsor_id = intval(mysql_escape_string($_POST['pro_sponsor_id']));
		$r = 0;
		$flag_m = false;
		$m2_i = mysql_result(mysql_query("select m2 from users where user_id=".$sponsor_id),0);
		while (!$flag_m) {
			$r++;
			$sponsor = array();
			$index = array();
			if ($r > $m2_i) {
				$sponsor_id = 409;
				$r = mysql_result(mysql_query("select m2 from users where user_id=409"),0);
			}
			$result_s = mysql_query("select * from m2 where user_id=".$sponsor_id." and instance=".$r);
			if (mysql_num_rows($result_s) > 0) {
				
				//if (($row['akwa_m2'] - $amount) >= 0) {
					$row_s = mysql_fetch_array($result_s);
					$i = 0; 
					$n = 1; 
					$sponsor[0] = $sponsor_id;
					$index[0] = $row_s['id'];
					while ($sponsor[$i]>0 && $i<3 && !$flag_m) {
						$result_x = mysql_query("select * from m2 where sponsor_id=".$sponsor[$i]." and sponsor_index=".$index[$i]);
						if (mysql_num_rows($result_x)<2) {
							//mysql_query("update users set akwa_m2=akwa_m2+800 where user_id=".$sponsor[$i]);
							mysql_query("update users set m2=m2+1, m2_status=1, pro=pro+8000 where user_id=".$user_id);
							//mysql_query("update users set akwa_m2=akwa_m2-8000, m2=m2+1, m2_status=1, pro=pro+8000 where user_id=".$user_id);
							mysql_query("update users set akwa_m2=akwa_m2+400 where user_id=0");
							mysql_query("insert into m2 (sponsor_id, user_id, phone, instance, sponsor_index) values (".$sponsor[$i].", ".$user_id.", '".$row['phone']."', ".($row['m2']+1).", ".$index[$i].")");
							$flag_m = true;

							$res_m = mysql_query("select * from m2 where user_id=".$sponsor[$i]." and id=".$index[$i]);
							if (mysql_num_rows($res_m)>0) {
								$row_m = mysql_fetch_array($res_m);
								if (is_complete_m2($row_m['sponsor_id'], $row_m['sponsor_index'])) {
									mysql_query("update users set m2=m2+1 where user_id=".$row_m['sponsor_id']);
									//reinvest_m2($row_m['sponsor_id'], $row_m['sponsor_index']);
								}
							} 
							echo mysql_error();
						}
						else {
							while ($row_x = mysql_fetch_array($result_x)) {
								$sponsor[] = $row_x['user_id'];
								$index[] = $row_x['id'];
								$n++;
							}
						}
						$i++;
					}
				/*}
				else {
					$message = '<div class="alert alert-danger" role="alert">
                                Недостаточно средств. Пожалуйста, проверьте свои счета.
                            </div>';
					break;
				}*/
			}
			
		}
		}
	}
	
	if (isset($_POST['sub_m3'])) {
		$user_id = intval($_POST["user_id"]);
        $result = mysql_query("select * from users where user_id=".$user_id);
        if (mysql_num_rows($result) > 0) {
        $row = mysql_fetch_array($result);
		$amount = 20000;
		$user_id = intval($row['user_id']);
		$sponsor_id = intval(mysql_escape_string($_POST['pro_sponsor_id']));
		$r = 0;
		$sponsor = array();
		$index = array();
		$r = 0;
		$flag_m = false;
		while (!$flag_m && $r<15) {
			$r++;
			$result_s = mysql_query("select * from m3 where user_id=".$sponsor_id." and instance=".$r);
			if (mysql_num_rows($result_s) > 0) {
				
				//if (($row['akwa_m3'] - $amount) >= 0) {
					$row_s = mysql_fetch_array($result_s);
					$i = 0; 
					$n = 1; 
					$sponsor[0] = $sponsor_id;
					$index[0] = $row_s['id'];
					while ($sponsor[$i]>0 && $i<3 && !$flag_m) {
						$result_x = mysql_query("select * from m3 where sponsor_id=".$sponsor[$i]." and sponsor_index=".$index[$i]);
						if (mysql_num_rows($result_x)<2) {
							mysql_query("insert into m3 (sponsor_id, user_id, phone, instance, sponsor_index) values (".$sponsor[$i].", ".$user_id.", '".$row['phone']."', ".($row['m3']+1).", ".$index[$i].")");
							$flag_m = true;
							mysql_query("update users set m3_status=1, m3=m3+1, pro=pro+20000 where user_id=".$user_id);
							mysql_query("update users set akwa_m3=akwa_m3+800 where user_id = 0");
							$res_m = mysql_query("select * from m3 where user_id=".$sponsor[$i]." and id=".$index[$i]);
							if (mysql_num_rows($res_m)>0) {
								$row_m = mysql_fetch_array($res_m);
								if (is_complete_m3($row_m['sponsor_id'], $row_m['sponsor_index'])) {
									mysql_query("update users set akwa_m3=akwa_m3+60000, m3=m3+1 where user_id=".$row_m['sponsor_id']);
									reinvest_m3($row_m['sponsor_id'], $row_m['sponsor_index']);
								}
							} 
							echo mysql_error();
						}
						else {
							while ($row_x = mysql_fetch_array($result_x)) {
								$sponsor[] = $row_x['user_id'];
								$index[] = $row_x['id'];
								$n++;
							}
						}
						$i++;
					}
				//}
				//else $message = '<div class="alert alert-danger" role="alert">
                //                Недостаточно средств. Пожалуйста, проверьте свои счета.
                //            </div>';
			}
			
		}
		}
	}

	if (isset($_POST['sub_btn'])) {
        $user_id = intval($_POST["user_id"]);
        $result = mysql_query("select * from users where user_id=".$user_id);
        if (mysql_num_rows($result) > 0) {
            $row = mysql_fetch_array($result);
			mysql_query("update users set status=1, last_paid_time='".date('Y-m-d H:i:s')."' where user_id=".$user_id);
            $flag = true;
            $sponsor = $row['sponsor'];
            $row['last_paid_time'] = date('Y-m-d H:i:s');
            if ($row['last_paid_time'] != '0000-00-00 00:00:00' && $row['status'] == 1) {
                $datediff = time() - strtotime($row['last_paid_time']);
                $days = round($datediff / (60 * 60 * 24));
                if ((150-$days) >= 0) $days_left = 150 - $days;
                else {
                    $days_left = 0;
                    if ($row['id']>16) {
                        mysql_query("update users set status=0 where user_id=".$user_id);
                        $row['status'] = 0;
                    }
                }
            }
            else $days_left = 0;
		}
		else $message = '<div class="alert alert-danger" role="alert">
                                        Пользователя с таким ID не существует.
                                    </div>';
        
	}
	
	if (isset($_POST['sub_mixlevel'])) {
		$user_id = intval($_POST["user_id3"]);
		$level = intval($_POST["user_level"]);
		mysql_query("update users set mix_level=".$level." where user_id=".$user_id);
	}
	
	if (isset($_POST['sub_btn3'])) {
		$user_id = intval($_POST["user_id"]);
        $result = mysql_query("select * from users where user_id=".$user_id);
        if (mysql_num_rows($result) > 0) {
            $row = mysql_fetch_array($result);
			mysql_query("update users set status2=1, pro=2500, last_paid_time='".date('Y-m-d H:i:s')."' where user_id=".$user_id);
            $flag2 = true;
            $sponsor = $row['sponsor'];
            $row['last_paid_time'] = date('Y-m-d H:i:s');
            if ($row['last_paid_time'] != '0000-00-00 00:00:00' && $row['status'] == 1) {
                $datediff = time() - strtotime($row['last_paid_time']);
                $days = round($datediff / (60 * 60 * 24));
                if ((150-$days) >= 0) $days_left = 150 - $days;
                else {
                    $days_left = 0;
                    if ($row['id']>16) {
                        mysql_query("update users set status=0 where user_id=".$user_id);
                        $row['status'] = 0;
                    }
                }
            }
            else $days_left = 0;
		}
		else $message = '<div class="alert alert-danger" role="alert">
                            Пользователя с таким ID не существует.
                                    </div>';
	}
}
else {
	header("Location: ../index.php");
	die();
}

if ($flag) {
	$i = 1;
	while ($sponsor>0 && $i <= 7) {
		$result_x = mysql_query("select sponsor, phone from users where user_id=".$sponsor);
		if (mysql_num_rows($result_x)>0) {
			$row_x = mysql_fetch_array($result_x);			
			if ($i == 1) $amount = 500; else $amount = 100;
			mysql_query("update users set akwa=akwa+".$amount." where user_id=".$sponsor);
			mysql_query("insert into transfer ( u_id, amount, line, user_id, type, product, sent_time ) values ( ".$sponsor.", ".$amount.", ".$i.", ".$row["user_id"].", 0, 0, '".date('Y-m-d H:i:s')."') ");
			echo mysql_error();
			if ($sponsor>7) {
				$sms_body = 'Вы получили '.$amount.' тг от ID '.$row['user_id'].' из '.$i.'-ой линий на сайте cashber . kz';
				$ph = '7'.substr($row_x['phone'],1,strlen($row_x['phone'])-1);
				list($sms_id, $sms_cnt, $cost, $balance) = send_sms($ph, $sms_body, 0, 0, 0, 0, false, "maxsms=3");
			}
			$sponsor = $row_x['sponsor'];
		}
		$i++;
	}
	mysql_query("update users set akwa=akwa+400 where id=0");
	$message = '<div class="alert alert-success" role="alert">
                                        Вы успешно активировали пользователя.
                                    </div>';
}

if ($flag2) {
	$i = 1;
	while ($sponsor>0 && $i <= 7) {
		$result_x = mysql_query("select sponsor, phone from users where user_id=".$sponsor);
		if (mysql_num_rows($result_x)>0) {
			$row_x = mysql_fetch_array($result_x);			
			if ($i == 1) {
				$amount = 1000;
				mysql_query("update users set akwa2=akwa2+".$amount." where user_id=".$sponsor);
				mysql_query("insert into transfer ( u_id, amount, line, user_id, type, product, sent_time ) values ( ".$sponsor.", ".$amount.", ".$i.", ".$row["user_id"].", 2, 2, '".date('Y-m-d H:i:s')."') ");
			}
			else {
				$amount = 500;
				mysql_query("update users set akwa2=akwa2+".$amount." where user_id=".$sponsor);
				mysql_query("insert into transfer ( u_id, amount, line, user_id, type, product, sent_time ) values ( ".$sponsor.", ".$amount.", ".$i.", ".$row["user_id"].", 2, 2, '".date('Y-m-d H:i:s')."') ");
				//mysql_query("update users set bonus=bonus+".$amount." where user_id=".$sponsor);
				mysql_query("insert into transfer ( u_id, amount, line, user_id, type, product, sent_time ) values ( ".$sponsor.", ".$amount.", ".$i.", ".$row["user_id"].", 1, 2, '".date('Y-m-d H:i:s')."') ");
			}
			echo mysql_error();
			if ($sponsor>7) {
				$sms_body = 'Вы получили '.$amount.' тг от ID '.$row['user_id'].' из '.$i.'-ой линий на сайте cashber . kz';
				$ph = '7'.substr($row_x['phone'],1,strlen($row_x['phone'])-1);
				list($sms_id, $sms_cnt, $cost, $balance) = send_sms($ph, $sms_body, 0, 0, 0, 0, false, "maxsms=3");
			}
			$sponsor = $row_x['sponsor'];
		}
		$i++;
	}
	mysql_query("update users set akwa2=akwa2+1000 where id=0");
	$message = '<div class="alert alert-success" role="alert">
                                        Вы успешно активировали пользователя.
                                    </div>';
}

include("header.php");

?>
<script>
function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}
</script>
<div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Активация пользователя</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li class="active">Активация пользователя</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">
		    <div class="animated fadeIn">
                <div class="row">
                    <div class="col-md-4" style="text-align: center">
                        <div class="card" style="background: #3cb322; text-align: center">
                            <div class="card-body">
                            <form action="admin_transfer.php" method="post">
                                <div class="stat-widget-one">
                                    <input type="text" name="user_id" class="form-control" placeholder="Номер ID"><br>   
									<input type="text" name="pro_sponsor_id" class="form-control" placeholder="ID спонсора"><br>  
                                    <input type="submit" class="btn btn-danger" name="sub_btn" value="1500">&nbsp;&nbsp;
                                    <input type="submit" class="btn btn-warning" name="sub_btn3" value="5000">&nbsp;&nbsp;
									<input type="submit" class="btn btn-primary" name="sub_m01" value="625">&nbsp;&nbsp;
									<input type="submit" class="btn btn-danger" name="sub_m02" value="1250">&nbsp;&nbsp;
									<input type="submit" class="btn btn-dark" name="sub_m03" value="2500">&nbsp;&nbsp;
									<input type="submit" class="btn btn-primary" name="sub_m1" value="5000">&nbsp;&nbsp;
									<input type="submit" class="btn btn-info" name="sub_m2" value="10000">&nbsp;&nbsp;
									<input type="submit" class="btn btn-secondary" name="sub_m3" value="20000">
                                    <?= $message ?>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
					
					<div class="col-md-4" style="text-align: center">
                        <div class="card" style="background: #3cb322; text-align: center">
                            <div class="card-body">
                            <form action="admin_transfer.php" method="post">
                                <div class="stat-widget-one">
                                    <input type="text" name="user_id2" class="form-control" placeholder="Номер ID">&nbsp;&nbsp;<input type="text" name="user_type" class="form-control" placeholder="кл №"><br>   
									<input type="text" name="promix_sponsor_id" class="form-control" placeholder="ID спонсора">&nbsp;&nbsp;<input type="text" name="sponsor_type" class="form-control" placeholder="кл №"><br>  
                                    <input type="submit" class="btn btn-warning" name="sub_promix" value="1000">&nbsp;&nbsp;
								</div>
							</form>
							</div>
						</div>
					</div>
					
					<div class="col-md-4" style="text-align: center">
                        <div class="card" style="background: #3cb322; text-align: center">
                            <div class="card-body">
                            <form action="admin_transfer.php" method="post">
                                <div class="stat-widget-one">
                                    <input type="text" name="user_id3" class="form-control" placeholder="Номер ID">&nbsp;&nbsp;<input type="text" name="user_level" class="form-control" placeholder=""><br> 
                                    <input type="submit" class="btn btn-warning" name="sub_mixlevel" value="Сохранить">&nbsp;&nbsp;
								</div>
							</form>
							</div>
						</div>
					</div>
					
					<div class="col-md-4" style="text-align: center">
                        <div class="card" style="background: #3cb322; text-align: center">
                            <div class="card-body">
                            <form action="admin_transfer.php" method="post">
                                <div class="stat-widget-one">
									<input type="text" name="sponsor_id_1" class="form-control" placeholder="Спонсор ID"><br> 
                                    <input type="text" name="user_id_1" class="form-control" placeholder="Номер ID"><br> 
									<input type="text" name="user_id_2" class="form-control" placeholder="Номер ID"><br> 
									<input type="text" name="user_id_3" class="form-control" placeholder="Номер ID"><br> 
									<input type="text" name="user_id_4" class="form-control" placeholder="Номер ID"><br> 
                                    <input type="submit" class="btn btn-primary" name="sub_mixlevel" value="Добавить">&nbsp;&nbsp;
								</div>
							</form>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>
</div>

 <!-- Right Panel -->

 <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="assets/js/main.js"></script>

    <!--  Chart js -->
    <script src="vendors/chart.js/dist/Chart.bundle.min.js"></script>
	<script src="assets/js/widgets.js"></script>

</body>

</html>