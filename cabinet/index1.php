<?php

$title = 'Бэк-Офис';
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
	//echo $user_id;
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
	
	$count = 0; $l = 0; $sum = 0; $number = 0;
	$k = -1;
	$arr[0] = $node;
	$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node;
	$execsql = mysql_query($sql);
	if (mysql_num_rows($execsql) > 0) {
	$array = mysql_fetch_array($execsql);
	$res1 = mysql_query("select sum(line) as total, count(*) as number from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
	//$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$sum += $row1['total'];
		$number += $row1['number'];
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
		  $res1 = mysql_query("select sum(line) as total, count(*) as number from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $sum += $row1['total'];
			  $number += $row1['number'];
		  }
		} 
		
		$sql2 = "SELECT login, user_id FROM matrix_v WHERE user_id = ".($node*2+1);
		$execsql2 = mysql_query($sql2);
		$array2 = mysql_fetch_array($execsql2);
		if (!empty($array2['login']))
		{
		  $count++;
		  $arr[$count] = $node*2+1;
		  $res2 = mysql_query("select sum(line) as total, count(*) as number from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc");
		  //$res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row2 = mysql_fetch_array($res2);
			  $l++;
			  $sum += $row2['total'];
			  $number += $row2['number'];
		  }
		}
	}
	}
	//echo $count;
    return ["sum" => $sum, "count" => $number];
    
  }

function nodecountall($node, $master_id, $date)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0; $sumRef = 0; $countRef = 0;
	$k = -1;
	$arr[0] = $node;
	$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node;
	$execsql = mysql_query($sql);
	if (mysql_num_rows($execsql) > 0) {
	$array = mysql_fetch_array($execsql);
	$master = $master_id;
	//$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
	$res1 = mysql_query("SELECT 
    SUM(t.line) AS total,
    SUM(CASE WHEN u.sponsor = '".$master."' and t.sent_time > '".$date."' THEN t.line ELSE 0 END) AS totalRef,
	SUM(CASE WHEN u.sponsor = '".$master."' THEN 1 ELSE 0 END) AS countRef
FROM m_transfer AS t
LEFT JOIN users AS u ON u.login = t.user_id
WHERE t.user_login = '".$array['login']."'");
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$sum += $row1['total'];
		$sumRef += $row1['totalRef'];
		$countRef += $row1['countRef'];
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
		  $res1 = mysql_query("SELECT 
    SUM(t.line) AS total,
    SUM(CASE WHEN u.sponsor = '".$master."' and t.sent_time > '".$date."' THEN t.line ELSE 0 END) AS totalRef,
	SUM(CASE WHEN u.sponsor = '".$master."' THEN 1 ELSE 0 END) AS countRef
FROM m_transfer AS t
LEFT JOIN users AS u ON u.login = t.user_id
WHERE t.user_login = '".$array['login']."'");
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $sum += $row1['total'];
			  $sumRef += $row1['totalRef'];
			  $countRef += $row1['countRef'];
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
		  $res2 = mysql_query("SELECT 
    SUM(t.line) AS total,
    SUM(CASE WHEN u.sponsor = '".$master."' and t.sent_time > '".$date."' THEN t.line ELSE 0 END) AS totalRef,
	SUM(CASE WHEN u.sponsor = '".$master."' THEN 1 ELSE 0 END) AS countRef
FROM m_transfer AS t
LEFT JOIN users AS u ON u.login = t.user_id
WHERE t.user_login = '".$array2['login']."'");
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row2 = mysql_fetch_array($res2);
			  $l++;
			  $sum += $row2['total'];
			  $sumRef += $row2['totalRef'];
			  $countRef += $row2['countRef'];
		  }
		}
	}
	}
	//echo $count;
    return ["sum" => $sum, "count" => $count, "sumRef" => $sumRef, "countRef" => $countRef];
    
  }

	$left_all = 0; $right_all = 0; $rang = 0; $left_count = 0; $right_count = 0; $rang = 0;
	if ($user_id > 0) {
		$left_nodes = nodecount($user_id*2);
		$left = $left_nodes["sum"];
		$left_count = $left_nodes["count"];
		$right_nodes = nodecount($user_id*2+1);
		$right = $right_nodes["sum"];
		$right_count = $right_nodes["count"];
		if ($left_count == "") $left_count = 0;
		if ($right_count == "") $right_count = 0;
		if ($row['id'] > 1) {
			if ($row['rang'] < 2) $date = '2024-01-01 00:00:00'; else $date = $row['rang_time'];
			$left_nodes_all = nodecountall($user_id*2, $row['id'], $date);
			$left_all = $left_nodes_all["sum"];
			$left_ref = $left_nodes_all["sumRef"];
			$left_count_all = $left_nodes_all["count"];
			$left_count_ref = $left_nodes_all["countRef"];
			$right_nodes_all = nodecountall($user_id*2+1, $row['id'], $date);
			$right_all = $right_nodes_all["sum"];
			$right_ref = $right_nodes_all["sumRef"];
			$right_count_all = $right_nodes_all["count"];
			$right_count_ref = $right_nodes_all["countRef"];
			if ($left_count_all == "") $left_count_all = 0;
			if ($right_count_all == "") $right_count_all = 0;
			if ($left_all >= $milestone[1] && $right_all >= $milestone[1] && $left_ref >= $milestoneRef[1] && $right_ref >= $milestoneRef[1] && $left_count_ref >= 2 && $right_count_ref >= 2) $rang = 1;
			if ($left_all >= $milestone[2] && $right_all >= $milestone[2] && $left_ref >= $milestoneRef[2] && $right_ref >= $milestoneRef[2] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 2;
			if ($left_all >= $milestone[3] && $right_all >= $milestone[3] && $left_ref >= $milestoneRef[3] && $right_ref >= $milestoneRef[3] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 3;
			if ($left_all >= $milestone[4] && $right_all >= $milestone[4] && $left_ref >= $milestoneRef[4] && $right_ref >= $milestoneRef[4] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 4;
			if ($left_all >= $milestone[5] && $right_all >= $milestone[5] && $left_ref >= $milestoneRef[5] && $right_ref >= $milestoneRef[5] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 5;
			if ($left_all >= $milestone[6] && $right_all >= $milestone[6] && $left_ref >= $milestoneRef[6] && $right_ref >= $milestoneRef[6] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 6;
			if ($left_all >= $milestone[7] && $right_all >= $milestone[7] && $left_ref >= $milestoneRef[7] && $right_ref >= $milestoneRef[7] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 7;
			if ($left_all >= $milestone[8] && $right_all >= $milestone[8] && $left_ref >= $milestoneRef[8] && $right_ref >= $milestoneRef[8] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 8;
			if ($left_all >= $milestone[9] && $right_all >= $milestone[9] && $left_ref >= $milestoneRef[9] && $right_ref >= $milestoneRef[9] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 9;
			if ($left_all >= $milestone[10] && $right_all >= $milestone[10] && $left_ref >= $milestoneRef[10] && $right_ref >= $milestoneRef[10] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 10;
			if ($left_all >= $milestone[11] && $right_all >= $milestone[11] && $left_ref >= $milestoneRef[11] && $right_ref >= $milestoneRef[11] && $left_count_ref >= 6 && $right_count_ref >= 6) $rang = 11;
			$total_rang = $milestone[$rang+1];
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
					$r_premiya = 'Путешествие на 1-го';
					$r_bonus = 0;
				}
				if ($rang == 6) {
					$r_premiya = 'Путешествие на 2-х';
					$r_bonus = 0;
				}
				if ($rang == 7) {
					$r_premiya = 'Авто с салона - 25000 QV';
					$r_bonus = 0;
				}
				if ($rang == 8) {
					$r_premiya = '2-х комн. квартира - 45000 QV';
					$r_bonus = 60000000;
				}
				if ($rang == 9) {
					$r_premiya = '120000 QV';
					$r_bonus = 130000000;
				}
				if ($rang == 10) {
					$r_premiya = '300000 QV';
					$r_bonus = 150000000;
				}
				if ($rang == 11) {
					$r_premiya = '350000 QV';
					$r_bonus = 150000000;
				}
				$now = date('Y-m-d H:i:s');
				$row['rang'] = $rang;	
				$r_message = "<div class='alert alert-success'>Поздравляем c закрытием статуса ".$rangs[$rang]."</div>";
				mysql_query("update users set rang=".$rang.", akwa=akwa+".$r_bonus.", premiya='".$r_premiya."', rang_time='".$now."' where id=".$row['id']);
				mysql_query("insert into rangs (login, rang, post_time) values ('".$row['login']."', ".$rang.", '".$now."')");
			}
		}
	}

	//$avatar = 'assets/images/avatars/avatar.png';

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
	$total_bonus = mysql_result(mysql_query("select sum(amount) as total from m_transfer where login_id=".$row['id']),0);
	$total_bonus += mysql_result(mysql_query("select sum(totalkzt) as total from binarybonus where user_id=".$row['id']),0);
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
	overflow: auto;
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
      <div class="body-wrapper">
        <div class="container-fluid">
					
          <div class="row">
			<!-- Profile card -->
            <div class="col-lg-5 col-xl-4">
              <!-- Column -->
              <div class="card">
                <div class="card-body p-2">
                  <img class="card-img-top w-100 profile-bg-height rounded overflow-hidden" src="../assets/images/backgrounds/profile-bg.jpg" height="111" alt="Card image cap" />
                  <div class="card-body little-profile text-center p-9">
                    <div class="pro-img">
                      <img src="<?= $avatar ?>" alt="user" class="rounded-circle shadow-sm" width="112" />
                    </div>
                    <h3 class="mb-1 "><?= $row['fio'] ?></h3>
                    <p class="fs-3"><?= $rangs[$row['rang']] ?></p>
					<?= $r_message ?>
                    <a href="javascript:void(0)" class="
                        waves-effect waves-dark
                        btn btn-primary btn-md btn-rounded mb-2
                      "><?= $statuses[$row['status']] ?> ID: #<?= $row['id'] ?></a>
					<div class="row rounded-0">
						<div class="input-group mb-2 rounded-0">
						  <span class="input-group-text bg-success-subtle text-success border-0">Левая</span>
						  <input type="text" class="form-control" id="link_r1" disabled value="https://fenixcompany.kz/cabinet/register.php?rel=<?= base64_encode($row['login']) ?>&child=1">
						  <button onclick="myFunction()" class="btn bg-success-subtle text-success"><i data-feather="file-text" class="fill-white feather-sm"></i></button>
					  	</div>
						<div class="input-group mb-2 rounded-0">
						  <span class="input-group-text bg-success-subtle text-success border-0">Правая</span>
						  <input type="text" class="form-control" id="link_r2" disabled value="https://fenixcompany.kz/cabinet/register.php?rel=<?= base64_encode($row['login']) ?>&child=2">
						  <button onclick="myFunction2()" class="btn bg-success-subtle text-success"><i data-feather="file-text" class="fill-white feather-sm"></i></button>
					  	</div>
					</div>
                    <div class="row gx-lg-4 text-center pt-3 justify-content-center border-top">
                      <div class="col-4">
                        <h5 class="mb-0 ">#<?= $row['sponsor'] ?></h5>
                        <small class="text-muted fs-3">Спонсор</small>
                      </div>
                      <div class="col-4">
                        <h5 class="mb-0 "><?= min($left+$row['leftsum'], $right+$row['rightsum']) ?> QV</h5>
                        <small class="text-muted fs-3">Малая ветка</small>
                      </div>
                      <div class="col-4">
                        <h5 class="mb-0 "><?= max($left+$row['leftsum'], $right+$row['rightsum']) ?> QV</h5>
                        <small class="text-muted fs-3">Большая ветка</small>
                      </div>
					  <div class="col-4">
                        <h5 class="mb-0 "><?= $left_ref ?> QV</h5>
                        <small class="text-muted fs-3">Левая ветка общий</small>
                      </div>
                      <div class="col-4">
                        <h5 class="mb-0 "><?= $right_ref ?> QV</h5>
                        <small class="text-muted fs-3">Правая ветка общий</small>
                      </div>
					  <div class="row"></div>
					<?php 
						//if ($_SESSION['login'] == '8') {
						echo '
                      <div class="col-4">
                        <h5 class="mb-0 ">'.$left_count_ref.'</h5>
                        <small class="text-muted fs-3">Личники слева</small>
                      </div>
                      <div class="col-4">
                        <h5 class="mb-0 ">'.$right_count_ref.'</h5>
                        <small class="text-muted fs-3">Личники справа</small>
                      </div>
					  <div class="row"></div>
					  <div class="col-4">
                        <h5 class="mb-0 ">&nbsp;</h5>
                        <small class="text-muted fs-3"><a href="get_childs.php" class="btn btn-success">Посмотреть личников</a></small>
                      </div>';
						   //}
					?>
                    </div>
                  </div>
                </div>
              </div>
			</div>
			  
			<div class="col-lg-4">
              <div class="card overflow-hidden">
                <div class="card-body bg-purple">
                  <div class="hstack gap-6 mb-7">
                    <div class="bg-black bg-opacity-10 round-48 rounded-circle d-flex align-items-center justify-content-center">
                      <iconify-icon icon="solar:server-square-linear" class="fs-7 icon-center text-white"></iconify-icon>
                    </div>
                    <div>
                      <h4 class="card-title text-white">Депозит</h4>
                    </div>
                  </div>
                  <div class="row align-items-center">
                    <div class="col-6">
                      <h2 class="mb-0 text-white text-nowrap"><?= $row['deposit'] ?> QV</h2>
                    </div>
                    <div class="col-6">
                      <div id="bandwidth-usage"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
			  
			<div class="col-lg-4">
              <div class="card overflow-hidden">
                <div class="card-body bg-secondary">
                  <div class="hstack gap-6 mb-7">
                    <div class="bg-white bg-opacity-20 round-48 rounded-circle d-flex align-items-center justify-content-center">
                      <iconify-icon icon="solar:chart-2-linear" class="fs-7 icon-center text-white"></iconify-icon>
                    </div>
                    <div>
                      <h4 class="card-title text-white">Бонусы</h4>
                    </div>
                  </div>
                  <div class="row align-items-center">
                    <div class="col-5">
                      <h2 class="mb-0 text-white text-nowrap"><?= intval($row['totalbonus']) ?> QV</h2>
                    </div>
                    <div class="col-7">
                      <div id="download-count"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
			<div class="col-lg-3 col-md-6">
              <div class="card">
                <div class="card-body p-9">
                  <div class="hstack gap-9">
                    <div class="round-56 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-primary">
                      <i class="ti ti-percentage fs-6"></i>
                    </div>
                    <div class="align-self-center">
					  <?php
						if (min($left+$row['leftsum'], $right+$row['rightsum'])*$rates[$row['status2']]>$limits[$row['rang']][$row['status']])
								$bbs = $limits[$row['rang']][$row['status']]; 
							else $bbs = min($left+$row['leftsum'], $right+$row['rightsum'])*$rates[$row['status2']];
					  ?>
                      <h3 class="mb-1 fs-6"><?= $bbs ?> QV</h3>
                      <span class="text-muted">Бинарный бонус</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="card">
                <div class="card-body p-9">
                  <div class="hstack gap-9">
                    <div class="round-56 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-danger">
                      <i class="ti ti-credit-card fs-6"></i>
                    </div>
                    <div class="align-self-center">
                      <h3 class="mb-1 fs-6"><?= $row['akwa'] ?></h3>
                      <span class="text-muted">Баланс</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
			<div class="col-lg-3 col-md-6">
              <div class="card">
                <div class="card-body p-9">
                  <div class="hstack gap-9">
                    <div class="round-56 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-info">
                      <i class="ti ti-database fs-6"></i>
                    </div>
                    <div class="align-self-center">
                      <h3 class="mb-1 fs-6"><?= $total_bonus ?> QV</h3>
                      <span class="text-muted">Заработано за все время</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
			<div class="col-md-3 d-flex align-items-stretch">
				<div class="card w-100 position-relative overflow-hidden border shadow-none mb-7 mb-lg-0">
					<div class="card-body">
                  	<h4 class="card-title">Осталось</h4>
                  	<p class="card-subtitle">до следуюшего статуса</p>
						<div id="status-left"></div>
					</div>
				</div>
			</div>
			<?php
			$res_c = mysql_query("select * from konkurs where user_id=".$row['id']);
			if (mysql_num_rows($res_c) > 0) {
				$coupon = "";
				while ($row_c = mysql_fetch_array($res_c)) {
					$coupon .= $row_c['code'].' ';	
				}
			?>
			<div class="col-md-3 d-flex align-items-stretch">
              <a href="javascript:void(0)" class="card text-bg-success text-white w-100 card-hover">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <i class="ti ti-gift display-6"></i>
                    <div class="ms-auto">
                      <i class="ti ti-arrow-right fs-8"></i>
                    </div>
                  </div>
                  <div class="mt-4">
                    <h4 class="card-title mb-1 text-white">Номера купонов</h4>
                    <p class="card-text fw-normal text-white opacity-75">
                      <?= $coupon ?>
                    </p>
                  </div>
                </div>
              </a>
            </div>
			<?php } ?>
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
							<div class="tab-content border border-top-0 p-4" id="nav-tabContent" style="overflow: auto">
								<div class="tab-pane fade show active" id="nav-speci" role="tabpanel" aria-labelledby="nav-speci-tab">
								<div style="width: 1120px">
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
			//$left = nodecount($id*2);
			//$right = nodecount($id*2+1);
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
		  <div class="d-flex justify-content-between mt-2"><span class="badge bg-danger">'.$left_count.'</span><span class="badge bg-danger">'.$right_count.'</span></div>
          <div class="name"><a href="index.php?uid='.$row['login'].'">#'.$row['login'].'</a></div>
		  <div class="name">'.$row['fio'].'</div>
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
			$left_nodes = nodecount($row3['user_id']*2);
			$left_3 = $left_nodes["sum"];
			$left_count_3 = $left_nodes["count"];
			$right_nodes = nodecount($row3['user_id']*2+1);
			$right_3 = $right_nodes["sum"];
			$right_count_3 = $right_nodes["count"];
			if ($left_count_3 == "") $left_count_3 = 0;
			if ($right_count_3 == "") $right_count_3 = 0;
			if (is_file('assets/images/avatars/'.$row3['id'].'.png')) $avatar = 'assets/images/avatars/'.$row3['id'].'.png'; else $avatar='assets/images/users/userbot.png';
			echo '<li>
            <div class="user">
              <a href="index.php?uid='.$row3['login'].'"><img src="'.$avatar.'" class="img-responsive" /></a>
			  <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
			  <div class="d-flex justify-content-between"><span class="badge bg-warning">'.($left_3+$row_3['leftsum']).' QV</span><span class="badge bg-warning">'.($right_3+$row_3['rightsum']).' QV</span></div>
			  <div class="d-flex justify-content-between mt-2"><span class="badge bg-danger">'.$left_count_3.'</span><span class="badge bg-danger">'.$right_count_3.'</span></div>
              <div class="name"><a href="index.php?uid='.$row3['login'].'">#'.$row3['login'].'</a></div>
			  <div class="name">'.$row_3['fio'].'</div>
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
				$left_nodes = nodecount($row4['user_id']*2);
				$left_4 = $left_nodes["sum"];
				$left_count_4 = $left_nodes["count"];
				$right_nodes = nodecount($row4['user_id']*2+1);
				$right_4 = $right_nodes["sum"];
				$right_count_4 = $right_nodes["count"];
				if ($left_count_4 == "") $left_count_4 = 0;
				if ($right_count_4 == "") $right_count_4 = 0;
				if (is_file('assets/images/avatars/'.$row4['id'].'.png')) $avatar = 'assets/images/avatars/'.$row4['id'].'.png'; else $avatar='assets/images/users/userbot.png';
				echo '<li>
				<div class="user">
				  <a href="index.php?uid='.$row4['login'].'"><img src="'.$avatar.'" class="img-responsive" /></a>
				  <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
			      <div class="d-flex justify-content-between"><span class="badge bg-warning">'.($left_4+$row_4['leftsum']).' QV</span><span class="badge bg-warning">'.($right_4+$row_4['rightsum']).' QV</span></div>
				  <div class="d-flex justify-content-between mt-2"><span class="badge bg-danger">'.$left_count_4.'</span><span class="badge bg-danger">'.$right_count_4.'</span></div>
				  <div class="name"><a href="index.php?uid='.$row4['login'].'">#'.$row4['login'].'</a></div>
				  <div class="name">'.$row_4['fio'].'</div>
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
			
  <div class="dark-transparent sidebartoggler"></div>
  <!-- Import Js Files -->
  <script src="../assets/js/breadcrumb/breadcrumbChart.js"></script>
  <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/libs/simplebar/dist/simplebar.min.js"></script>
  <script src="../assets/js/theme/app.init.js"></script>
  <script src="../assets/js/theme/theme.js"></script>
  <script src="../assets/js/theme/app.min.js"></script>
  <script src="../assets/js/theme/sidebarmenu.js"></script>
  <script src="../assets/js/theme/feather.min.js"></script>
<script>
  // =====================================
  // Current Year
  // =====================================
  var options_left = {
    color: "#adb5bd",
    series: [<?= $remaining ?>, <?= $total_rang-$remaining ?>],
    labels: ["Осталось", "Накоплено"],
    chart: {
      type: "donut",
      fontFamily: "inherit",
      foreColor: "#adb0bb",
    },
    plotOptions: {
      pie: {
        donut: {
          size: "89%",
          background: "transparent",
          labels: {
            show: true,
            name: {
              show: true,
              offsetY: 7,
            },
            value: {
              show: false,
            },
            total: {
              show: true,
              color: "#5A6A85",
              fontSize: "20px",
              fontWeight: "600",
              label: "<?= $remaining ?> QV",
            },
          },
        },
      },
    },

    dataLabels: {
      enabled: false,
    },
    stroke: {
      show: false,
    },
    legend: {
      show: false,
    },
    colors: ["var(--bs-primary)", "#EAEFF4", "var(--bs-secondary)"],

    tooltip: {
      theme: "dark",
      fillSeriesColor: false,
    },
  };

  var chart = new ApexCharts(document.querySelector("#status-left"), options_left);
  chart.render();
</script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
  <script src="../assets/js/dashboards/dashboard1.js"></script>
</body>

</html>