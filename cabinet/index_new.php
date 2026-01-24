<?php

$title = 'Партнерам';
include("header.php");

//echo $date.'test';
if (isset($_GET['uid'])) $u_id = intval($_GET['uid']); else $u_id = 0;
if (isset($_POST['sub_search'])) {
	$u_id = intval($_POST['user_id']);
	$flag_s = false;
	$master = ''.$u_id;
	$s_id = intval(mysql_result(mysql_query("select user_id from matrix_v where login='".$master."'"),0));
	while (!$flag_s && $s_id > 1) {
		$s_id = intval($s_id/2);
		$l_id = intval(mysql_result(mysql_query("select login_id from matrix_v where user_id=".$s_id),0));
		//echo $s_id.'-'.$l_id.'/n';
		if ($l_id == $row['id']) $flag_s = true;
	}
	if (!$flag_s) $u_id = 0;
}
$user_id = 0;
$directs = 0;
$resu = mysql_query("select user_id from matrix_v where login_id=".$row['id']);
if (mysql_num_rows($resu) > 0) {
	$user_id = mysql_result($resu, 0);
	echo $user_id;
	$directs = intval(mysql_result(mysql_query("select count(*) as total from users where sponsor=".$row['id']." and status>0"), 0));
	$res_l = mysql_query("select code from konkurs where user_id=".$row['id']);
	$lot_no = "";
	if (mysql_num_rows($res_l) > 0) {
		while ($row_l = mysql_fetch_array($res_l)) {
			$lot_no .= $row_l['code'].' ';	
		}
	}
}

function nodecount($node)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0;
	$k = -1;
	$arr[0] = $node;
	$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node;
	$execsql = mysql_query($sql);
	if (mysql_num_rows($execsql) > 0) {
	$array = mysql_fetch_array($execsql);
	$res1 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
	//$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$sum += $row1['total'];
	}
	
	while ($k < $count) {
		
		$k++;
		$node = $arr[$k];
		$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node*2;
		$execsql = mysql_query($sql);
		$array = mysql_fetch_array($execsql);

		if (!empty($array['login']))
		{
		  $count++;
		  $arr[$count] = $node*2;
		  $res1 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $sum += $row1['total'];
		  }
		} 
		
		$sql2 = "SELECT login, user_id FROM matrix_v WHERE user_id = ".($node*2+1);
		$execsql2 = mysql_query($sql2);
		$array2 = mysql_fetch_array($execsql2);
		if (!empty($array2['login']))
		{
		  $count++;
		  $arr[$count] = $node*2+1;
		  $res2 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
		  //$res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row2 = mysql_fetch_array($res2);
			  $l++;
			  $sum += $row2['total'];
		  }
		}
	}
	}
	//echo $count;
    return $sum;
    
  }

function nodecountall($node)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0;
	$k = -1;
	$arr[0] = $node;
	$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node;
	$execsql = mysql_query($sql);
	if (mysql_num_rows($execsql) > 0) {
	$array = mysql_fetch_array($execsql);
	//$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
	$res1 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array['login']."' order by id desc");
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$sum += $row1['total'];
	}
	
	while ($k < $count) {
		
		$k++;
		$node = $arr[$k];
		$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node*2;
		$execsql = mysql_query($sql);
		$array = mysql_fetch_array($execsql);

		if (!empty($array['login']))
		{
		  $count++;
		  $arr[$count] = $node*2;
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
		  $res1 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array['login']."' order by id desc");
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $sum += $row1['total'];
		  }
		} 
		
		$sql2 = "SELECT login, user_id FROM matrix_v WHERE user_id = ".($node*2+1);
		$execsql2 = mysql_query($sql2);
		$array2 = mysql_fetch_array($execsql2);
		if (!empty($array2['login']))
		{
		  $count++;
		  $arr[$count] = $node*2+1;
		  //$res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
		  $res2 = mysql_query("select sum(line) as total from m_transfer where user_login='".$array2['login']."' order by id desc");
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row2 = mysql_fetch_array($res2);
			  $l++;
			  $sum += $row2['total'];
		  }
		}
	}
	}
	//echo $count;
    return $sum;
    
  }

	$left_all = 0; $right_all = 0; $rang = 0;
	if ($user_id > 0) {
		$left = nodecount($user_id*2);
		$right = nodecount($user_id*2+1);
		if ($row['id'] > 1) {
			$left_all = nodecountall($user_id*2);
			$right_all = nodecountall($user_id*2+1);
			if ($left_all >= $milestone[1] && $right_all >= $milestone[1]) $rang = 1;
			if ($left_all >= $milestone[2] && $right_all >= $milestone[2]) $rang = 2;
			if ($left_all >= $milestone[3] && $right_all >= $milestone[3]) $rang = 3;
			if ($left_all >= $milestone[4] && $right_all >= $milestone[4]) $rang = 4;
			if ($left_all >= $milestone[5] && $right_all >= $milestone[5]) $rang = 5;
			if ($left_all >= $milestone[6] && $right_all >= $milestone[6]) $rang = 6;
			if ($left_all >= $milestone[7] && $right_all >= $milestone[7]) $rang = 7;
			if ($left_all >= $milestone[8] && $right_all >= $milestone[8]) $rang = 8;
			if ($left_all >= $milestone[9] && $right_all >= $milestone[9]) $rang = 9;
			$remaining = $milestone[$rang+1]-min($left_all,$right_all);
			$total_m = 0;
			/*if ($rang == 3) {
				$res_m = mysql_query("select * from users where sponsor=".$row['id']);	
				if (mysql_num_rows($res_m) > 0) {
					while ($row_m = mysql_fetch_array($row_m)) {
						$user_id_m = mysql_result(mysql_query("select user_id from matrix_v where login_id=".$row_m['id']));
						$left_m = nodecount($user_id_m*2);
						$right_m = nodecount($user_id_m*2+1);
						$m_b = min($left_m, $right_m)*0.10;
						$total_m += $m_b;
					}
				}
			}
			if ($rang == 4) {
				$res_m = mysql_query("select * from users where sponsor=".$row['id']);	
				if (mysql_num_rows($res_m) > 0) {
					while ($row_m = mysql_fetch_array($res_m)) {
						$user_id_m = mysql_result(mysql_query("select user_id from matrix_v where login_id=".$row_m['id']));
						$left_m = nodecount($user_id_m*2);
						$right_m = nodecount($user_id_m*2+1);
						$m_b = min($left_m, $right_m)*0.10;
						$total_m += $m_b;
						$res_m_1 = mysql_query("select * from users where sponsor=".$row_m['id']);	
						if (mysql_num_rows($res_m_1) > 0) {
							while ($row_m_1 = mysql_fetch_array($res_m_1)) {
								$user_id_m_1 = mysql_result(mysql_query("select user_id from matrix_v where login_id=".$row_m_1['id']));
								$left_m_1 = nodecount($user_id_m_1*2);
								$right_m_1 = nodecount($user_id_m_1*2+1);
								$m_b_1 = min($left_m_1, $right_m_1)*0.08;
								$total_m += $m_b_1;
							}
						}
					}
				}
			}*/
			if ($rang > $row['rang']) {
				$r_bonus = 0;
				if ($rang == 1) {
					$r_premiya = '3 товара';
					$r_bonus = 0;
				}
				if ($rang == 2) {
					$r_premiya = '2 товара + 70000 тг';
					$r_bonus = 70000;
				}
				if ($rang == 3) {
					$r_premiya = '2 товара + 250000 тг';
					$r_bonus = 250000;
				}
				if ($rang == 4) {
					$r_premiya = '600000 тг';
					$r_bonus = 600000;
				}
				if ($rang == 5) {
					$r_premiya = 'Путешествие на 2-х';
					$r_bonus = 0;
				}
				if ($rang == 6) {
					$r_premiya = 'Авто с салона';
					$r_bonus = 0;
				}
				if ($rang == 7) {
					$r_premiya = '60000000 тг';
					$r_bonus = 60000000;
				}
				if ($rang == 8) {
					$r_premiya = '130000000 тг';
					$r_bonus = 130000000;
				}
				if ($rang == 9) {
					$r_premiya = '150000000 тг';
					$r_bonus = 150000000;
				}
				mysql_query("update users set rang=".$rang.", akwa=akwa+".$r_bonus.", premiya='".$r_premiya."' where id=".$row['id']);
				$row['rang'] = $rang;	
				$r_message = "<div class='alert alert-success'>Поздравляем c закрытием статуса ".$rangs[$rang]."</div>";
			}
		}
	}

	//if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png'; else $avatar = 'assets/images/avatars/avatar.png';
	$avatar = 'assets/images/avatars/avatar.png';

	$weektime = new DateTime($row['reset_time']);
	$date = $weektime->sub(new DateInterval('P7D'));
	$weektime = $date->format('Y-m-d H:i:s');
	$resw = mysql_query("select * from matrix_s where sponsor=".$row['id']." and post_time>='".$weektime."' and post_time<='".$row['reset_time']."'");
	echo mysql_error();
	$partners = mysql_num_rows($resw);
	$new_status = false;
	$has_new_status = mysql_query("select * from history where user_id=".$row['id']." and (date(post_time)='".date('Y-m-d',strtotime("-1 days"))."' or date(post_time)='".date('Y-m-d')."')");
	if (mysql_num_rows($has_new_status) > 0) $new_status = true;
	$members = 0;
	$resx = mysql_query("select status from matrix_s where sponsor=".$row['id']." order by id asc limit 0,3");
	while ($rowx = mysql_fetch_array($resx)) {
		if ($rowx['status'] >= $row['status']) $members++;	
	}
/*
	$revenue = 0;
	if ($row['revenue'] == 0) {		
		$revenue = mysql_result(mysql_query("select sum(revenue) from matrix_s where sponsor=".$row['id']),0);
		$row['revenue'] = $revenue;
		$eligible = mysql_result(mysql_query("select count(*) from matrix_s where sponsor=".$row['id']." and status>=".$row['status']),0);
		if ($eligible == 3 && $row['revenue']>=$milestones[$row['status']+1]) {
			//mysql_query("update matrix_s set revenue=revenue+".$bls[$product_id+1].", status=status+1 where login_id=".$sponsor);
			mysql_query("update users set status=status+1 where id=".$row['id']);
			mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$row['id'].", ".$row['status'].", ".($row['status']+1).", '".date('Y-m-d H:i:s')."')");
		}
	}
*/
	// $line1 = mysql_result(mysql_query("select total from matchingbonus where user_id=".$row['id']." and YEARWEEK(post_date,1)=YEARWEEK(CURDATE(),1) limit 0,1"),0); // REMOVED: matching bonus

?>

<script>
function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("link_r1");
  copyText.disabled = false;

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");
  copyText.disabled = true;
  /* Alert the copied text */
  //alert("Copied the text: " + copyText.value);
}

function myFunction2() {
  /* Get the text field */
  var copyText = document.getElementById("link_r2");
  copyText.disabled = false;

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");
  copyText.disabled = true;
  /* Alert the copied text */
  //alert("Copied the text: " + copyText.value);
}
</script>
<link href="https://unpkg.com/tabulator-tables/dist/css/tabulator.min.css" rel="stylesheet">
 <script type="text/javascript" src="https://unpkg.com/tabulator-tables/dist/js/tabulator.min.js"></script>
<script>
		
var tableDataNested = [
	<?php
	$res = mysql_query("select * from users where sponsor_login='".$_SESSION['login']."'");
	if (mysql_num_rows($res)) {
		while ($rows = mysql_fetch_array($res)) {
			$login = $rows['login'];
			$id = $rows['id'];
			$sponsor = $rows['sponsor_login'];
			$carat = $statuses[$rows['status']];
			$date_reg = $rows['reg_time'];
			$product = $statuses[$rows['status2']].'/'.$qu[$rows['status2']];
			$total_qv = $rows['revenue'];
			echo '{id: '.$id.', sponsor:"'.$sponsor.'", carat:"'.$carat.'", product:"'.$product.'", total_qv:"'.$total_qv.'", date_reg:"'.$date_reg.'" },';
		}
	}
	?>
];

</script>

<style>
$blue-dk: #002A50;
$blue:    #22659c;

@mixin shadow($level: 1) {
	@if $level == 1 {box-shadow: 0 1px 3px rgba(black,0.12), 0 1px 2px rgba(black,0.24);}
	@else if $level == 2 {box-shadow: 0 3px 6px rgba(black,0.16), 0 3px 6px rgba(black,0.23);}
	@else if $level == 3 {box-shadow: 0 10px 20px rgba(black,0.19), 0 6px 6px rgba(black,0.23);}
	@else if $level == 4 {box-shadow: 0 14px 28px rgba(black,0.25), 0 10px 10px rgba(black,0.22);}
	@else if $level == 5 {box-shadow: 0 19px 38px rgba(black,0.30), 0 15px 12px rgba(black,0.22);}
}

.org-chart {
	display:flex;
	justify-content:center;
	ul {
		padding-top: 20px;
		position: relative;
		transition: all 0.5s;
		ul::before {
			content: '';
			position: absolute;
			top: 0;
			left: 50%;
			border-left: 1px solid #ccc;
			width: 0;
			//height: 20px;
		}
	}
	li {
		float: left;
		text-align: center;
		list-style-type: none;
		position: relative;
		padding: 20px 10px;
		transition: all 0.5s;
		&::before,&::after {
			content: '';
			position: absolute;
			top: 0;
			right: 50%;
			border-top: 1px solid #ccc;
			width: 50%;
			height: 20px;
		}
		&::after {
			right: auto;
			left: 50%;
			border-left: 1px solid #ccc;
		}
		&:only-child::after, &:only-child::before {
			display:none;
		}
		&:only-child {
			padding-top:0;
		}
		&:first-child::before, &:last-child::after {
			border: 0 none;
		}
		&:last-child::before {
			border-right: 1px solid #ccc;
			border-radius: 0 5px 0 0;
		}
		&:first-child::after {
			border-radius: 5px 0 0 0;
		}
		.user {
			text-decoration: none;
			color: #666;
			//font-family: arial, verdana, tahoma;
			display: inline-block;
			padding:20px 10px;
			transition: all 0.5s;
			background:#fff;
			min-width:180px;
			border-radius:6px;
			//display:flex;
			//align-items:center;
			//justify-content:center;
			//flex-direction:column;
			@include shadow(1);
			&:hover,&:hover + ul li .user {
				//background: lighten(#22659c,30%);
				background:lighten($blue,45%);
				color: $blue-dk;
				//color:white;
				//@include shadow(2);
				transition:all 0.15s;
				transform:translateY(-5px);
				box-shadow:inset 0 0 0 3px lighten($blue,30%),0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23);
				img {
					box-shadow:0 0 0 5px lighten($blue,20%);
				}
			}
			&:hover {
				+ ul li::after,
				+ ul li::before,
				+ ul::before,
				+ ul ul::before {
					border-color:  #94a0b4;
				}
			}
			> div, > a {
				font-size:12px;
			}
			img {
				margin:0 auto;
				max-width:60px;
				max-width:60px;
				width:60px;
				height:60px;
				border-radius:50%;
				box-shadow:0 0 0 5px #aaa;
			}
			.name {
				font-size:16px;
				margin:15px 0 0;
				font-weight:300;
			}
			.role {
				font-weight:600;
				margin-bottom:10px;
				margin-top:5px;
			}
			.manager {
				font-size:12px;
			  color:#b21e04;
			}
		}
	}
}
</style>
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <div class="profile-foreground position-relative mx-n4 mt-n4">
                        <div class="profile-wid-bg">
                            <img src="assets/images/profile-bg.jpg" alt="" class="profile-wid-img" />
                        </div>
                    </div>
                    <div class="pt-4 mb-4 mb-lg-3 pb-lg-4 profile-wrapper">
                        <div class="row g-4">
                            <div class="col-auto">
                                <div class="avatar-lg">
                                    <img src="assets/images/users/avatar-2.jpg" alt="user-img" class="img-thumbnail rounded-circle" />
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col">
                                <div class="p-2">
                                    <h3 class="text-white mb-1"><?= $row['fio'] ?></h3>
                                    <p class="text-white text-opacity-75">#<?= $row['login'] ?></p>
                                    <div class="hstack text-white-50 gap-1">
										<div class="me-2"><span class="badge bg-success"><?= $statuses[$row['status']] ?></span></div>
                                    </div>
									<div class="hstack text-white-50 gap-1">
										<div class="me-2"><span class="badge bg-danger"><?= $rangs[$row['rang']] ?></span></div>
                                    </div>
                                </div>
                            </div>
                            <!--end col-->

                        </div>
                        <!--end row-->
                    </div>
					
                    <div class="row">
                        <div class="col">

                            <div class="h-100">
                                <div class="row mb-3 pb-1">
                                    <div class="col-12">
                                        <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                            <div class="mt-3 mt-lg-0">
                                                <form action="javascript:void(0);">
                                                    <div class="row g-3 mb-0 align-items-center">
                                                        <div class="col-auto">
                                                            <a href="withdraw.php" class="btn btn-soft-success material-shadow-none"><i class="ri-add-circle-line align-middle me-1"></i> Вывод</a>
                                                        </div>
                                                        <!--end col-->
														<div class="col-auto">
                                                            <a href="orders.php" class="btn btn-soft-warning material-shadow-none"><i class="ri-add-circle-line align-middle me-1"></i> Заказы</a>
                                                        </div>
														<div class="col-auto">
                                                            <a href="https://pay.kaspi.kz/pay/v0snvihf" class="btn btn-soft-success material-shadow-none"><i class="ri-add-circle-line align-middle me-1"></i> Kaspi QR</a>
                                                        </div>
                                                        <!--end col-->
                                                    </div>
                                                    <!--end row-->
                                                </form>
                                            </div>
                                        </div><!-- end card header -->
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->

                                <div class="row">
									<div class="col-xl-6 col-md-6">
										<div class="card bg-info-subtle">
											<div class="card-body">
												<div class="table-responsive">
													<table class="table table-borderless mb-0">
														<tbody>
															<tr>
																<th class="ps-0" scope="row">Спонсор:</th>
																<td class="text-muted">#<?= $row['sponsor_login'] ?></td>
															</tr>
															<tr>
																<th class="ps-0" scope="row">Пакет:</th>
																<td class="text-muted"><?= $statuses[$row['status2']] ?></td>
															</tr>
															<tr>
																<th class="ps-0" scope="row">Малая ветка:</th>
																<td class="text-muted"><?= min($left+$row['leftsum'], $right+$row['rightsum']) ?> QV</td>
															</tr>
															<tr>
																<th class="ps-0" scope="row">Большая ветка:</th>
																<td class="text-muted"><?= max($left+$row['leftsum'], $right+$row['rightsum']) ?> QV</td>
															</tr>
															<tr>
																<th class="ps-0" scope="row">Бинарный бонус:</th>
																<td class="text-muted"><?= min($left+$row['leftsum'], $right+$row['rightsum'])*$rates[$row['status2']] ?> QV</td>
															</tr>
															<?php // REMOVED: Matching bonus display ?>
															<!--
															<tr>
																<th class="ps-0" scope="row">Матчинг бонус (за неделю):</th>
																<td class="text-muted"><?= $row['matching'] ?> QV</td>
															</tr>
															-->
															<tr>
																<th class="ps-0" scope="row">До следуюшего статуса осталось:</th>
																<td class="text-muted"><?= $remaining ?> QV</td>
															</tr>
															<?php
															if ($lot_no != "") 
																echo '<tr>
																	<th class="ps-0" scope="row">Номер билета для конкурса:</th>
																	<td class="text-muted">'.$lot_no.'</td>
																</tr>';
															?>
															<tr>
																<th class="ps-0" scope="row">Баланс:</th>
																<td class="text-muted"><?= $row['akwa'] ?> тг</td>
															</tr>
															<tr>
																<th class="ps-0" scope="row">Дата регистрации :</th>
																<td class="text-muted"><?= $row['reg_time'] ?>
																</td>
															</tr>
														</tbody>
													</table>
												</div>
											</div><!-- end card body -->
										</div><!-- end card -->
									</div>

                                    <div class="col-xxl-3 col-md-6">
										<div class="card card-animate">
											<div class="card-body bg-warning">
												<div class="d-flex mb-3">
													<div class="flex-grow-1">
														<lord-icon src="https://cdn.lordicon.com/fhtaantg.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:55px;height:55px"></lord-icon>
													</div>
												</div>
												<h3 class="mb-2"><span class="counter-value" data-target="<?= $row['deposit'] ?>">0</span><small class="text-muted fs-13"> QV</small></h3>
												<h6 class="text-muted mb-0">Депозит</h6>
											</div>
										</div>
										<!--end card-->
									</div>
									<!--end col-->
									<div class="col-xxl-3 col-md-6">
										<div class="card card-animate">
											<div class="card-body bg-danger-subtle">
												<div class="d-flex mb-3">
													<div class="flex-grow-1">
														<lord-icon src="https://cdn.lordicon.com/qhviklyi.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:55px;height:55px"></lord-icon>
													</div>
												</div>
												<h3 class="mb-2"><span class="counter-value" data-target="<?= $row['totalbonus'] ?>">0</span><small class="text-muted fs-13"> QV</small></h3>
												<h6 class="text-muted mb-0">Бонусы</h6>
											</div>
										</div>
										<!--end card-->
									</div>
									<!--end col-->
                                </div> <!-- end row-->
								
                            </div> <!-- end .h-100-->

                        </div> <!-- end col -->
                    </div>
					<div class="row">
						<div class="product-content mt-1">
							<nav>
								<ul class="nav nav-tabs nav-tabs-custom nav-primary" id="nav-tab" role="tablist">
									<li class="nav-item">
										<a class="nav-link active" id="nav-speci-tab" data-bs-toggle="tab" href="#nav-speci" role="tab" aria-controls="nav-speci" aria-selected="true">Бинарная структура</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="nav-additional-tab" data-bs-toggle="tab" href="#nav-additional" role="tab" aria-controls="nav-additional" aria-selected="false">Линейная</a>
									</li>
								</ul>
							</nav>
							<div class="tab-content border border-top-0 p-4" id="nav-tabContent">
								<div class="tab-pane fade show active" id="nav-speci" role="tabpanel" aria-labelledby="nav-speci-tab">
								<div style="width: 1200px">
									<div class="pg-orgchart">
	<div class="row text-center">
	<form method="post" action="index.php">
		<input type="text" name="user_id" placeholder="Введите ID">
		<input type="submit" name="sub_search" class="btn btn-warning" value="Поиск">
	</form>
	</div>
	<div class="org-chart">
	<ul>
	  <?php
		if ($u_id > 0) {
			$master = ''.$u_id; 
			$row = mysql_fetch_array(mysql_query("select * from users where login='".$master."'"),0);
			$id = mysql_result(mysql_query("select user_id from matrix_v where login='".$master."'"),0);
			$left = nodecount($id*2);
			$right = nodecount($id*2+1);
		} 
		else $master = $_SESSION['login'];
		if ($row['status'] > 0) {
		$i++;
		if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png'; else $avatar='assets/images/users/userbot.png';
		echo '<li>
        <div class="user">
          <a href="index.php?uid='.$row['login'].'"><img src="'.$avatar.'" class="img-responsive" /></a>
		  <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
		  <div class="d-flex justify-content-between"><span class="badge bg-warning">'.($left+$row['leftsum']).' QV</span><span class="badge bg-warning">'.($right+$row['rightsum']).' QV</span></div>
          <div class="name"><a href="index.php?uid='.$row['login'].'">#'.$row['login'].'</a></div>
          <div class="role"><span class="badge bg-success">'.$statuses[$row['status']].'</span></div>
          <a class="manager" href="#">'.$statuses[$row['status2']].'/'.$qu[$row['status2']].' QV</a>
        </div>';
		$id = mysql_result(mysql_query("select user_id from matrix_v where login='".$master."'"),0);	
		if ($id>0) {
		$result3 = mysql_query("select user_id, login from matrix_v where user_id=".($id*2)." or user_id=".($id*2+1)." order by user_id asc");
		if (mysql_num_rows($result3) != 0) {
			echo '<ul>';
			while ($row3 = mysql_fetch_array($result3)) {
			$i++;
			$row_3 = mysql_fetch_array(mysql_query("select * from users where login='".$row3['login']."'"),0);
			if (is_file('assets/images/avatars/'.$row3['id'].'.png')) $avatar = 'assets/images/avatars/'.$row3['id'].'.png'; else $avatar='assets/images/users/userbot.png';
			echo '<li>
            <div class="user">
              <a href="index.php?uid='.$row3['login'].'"><img src="'.$avatar.'" class="img-responsive" /></a>
			  <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
			  <div class="d-flex justify-content-between"><span class="badge bg-warning">'.(nodecount($row3['user_id']*2)+$row_3['leftsum']).' QV</span><span class="badge bg-warning">'.(nodecount($row3['user_id']*2+1)+$row_3['rightsum']).' QV</span></div>
              <div class="name"><a href="index.php?uid='.$row3['login'].'">#'.$row3['login'].'</a></div>
              <div class="role"><span class="badge bg-success">'.$statuses[$row_3['status']].'</span></div>
              <a class="manager" href="#">'.$statuses[$row_3['status2']].'/'.$qu[$row_3['status2']].' QV</a>
            </div>';
			$id2 = mysql_result(mysql_query("select user_id from matrix_v where login='".$row3['login']."'"),0);	
			if ($id2>0) {
			$result4 = mysql_query("select user_id, login from matrix_v where user_id=".($id2*2)." or user_id=".($id2*2+1)." order by user_id asc");
			if (mysql_num_rows($result4) != 0) {
				echo '<ul>';
				while ($row4 = mysql_fetch_array($result4)) {
				$i++;
				$row_4 = mysql_fetch_array(mysql_query("select * from users where login='".$row4['login']."'"),0);
				if (is_file('assets/images/avatars/'.$row4['id'].'.png')) $avatar = 'assets/images/avatars/'.$row4['id'].'.png'; else $avatar='assets/images/users/userbot.png';
				echo '<li>
				<div class="user">
				  <a href="index.php?uid='.$row4['login'].'"><img src="'.$avatar.'" class="img-responsive" /></a>
				  <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
			      <div class="d-flex justify-content-between"><span class="badge bg-warning">'.(nodecount($row4['user_id']*2)+$row_4['leftsum']).' QV</span><span class="badge bg-warning">'.(nodecount($row4['user_id']*2+1)+$row_4['rightsum']).' QV</span></div>
				  <div class="name"><a href="index.php?uid='.$row4['login'].'">#'.$row4['login'].'</a></div>
				  <div class="role"><span class="badge bg-success">'.$statuses[$row_4['status']].'</span></div>
				  <a class="manager" href="#">'.$statuses[$row_4['status2']].'/'.$qu[$row_4['status2']].' QV</a>
				</div>
				</li>';
				}
				echo '</ul>';
			}
			}
			echo '</li>';
			}
			echo '</ul>';
			}
		}
		}
		?>
    </ul>
	</div>
</div>
								</div>
								</div>
								<div class="tab-pane fade" id="nav-additional" role="tabpanel" aria-labelledby="nav-additional-tab">
									<div class="table-responsive">
										<div id="example-table"></div>
									</div>
								</div>
							</div>
						</div>
					</div>
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
			
<script>
var table = new Tabulator("#example-table", {
    height:"311px",
    data:tableDataNested,
    dataTree:true,
	dataTreeCollapseElement:"<i class='fas fa-minus-square'></i>",
    columns:[
	{title:"ID", field:"id", width:80, responsive:0},
    {title:"Спонсор", field:"sponsor", width:200},
    {title:"Статус", field:"carat", width:150, responsive:2}, //hide this column first
    {title:"Продукция", field:"product", hozAlign:"center", sorter:"date", width:200},
	{title:"Общий объем QV", field:"total_qv", hozAlign:"center", sorter:"date", width:150},
	{title:"Дата регистрации", field:"date_reg", hozAlign:"center", sorter:"date", width:150},
    ],
});
	
table.on("rowClick", function(e, row) {
    var data = row.getData();
	if (row.getTreeChildren().length == 0) {
		var id = data.id;
		$.ajax({
			type: "POST",
			url: "get_directs.php",
			data: { 
				login: data.login
			},
			success: function(result) {
				var arr = JSON.parse(result);
				for (var i = 0; i < arr.length; i++) {
					var obj = arr[i];
					row.addTreeChild({id:obj.id, sponsor:obj.sponsor, carat:obj.carat, product:obj.product, leaf:obj.leaf });
				}
			},
			error: function(result) {
				alert( id+'error');
			}
		});
		row.treeExpand();
	}
	else row.treeCollapse();
});
</script>
			
<?php
include("footer.php");
?>