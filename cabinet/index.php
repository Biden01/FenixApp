<?php

$title = 'Бэк-Офис';
require_once 'db_connect.php';
require_once 'constants.php';
require_once 'binary_helpers.php';
include("header.php");

session_start();
$row = mysql_fetch_assoc(mysql_query("SELECT * FROM users WHERE login='".$_SESSION['login']."'"));

$avatar = is_file('assets/images/avatars/'.$row['id'].'.png')
    ? 'assets/images/avatars/'.$row['id'].'.png'
    : 'assets/images/users/userbot.png';

// ===== ID search in tree (same logic you had) =====
if (isset($_GET['uid'])) $u_id = intval($_GET['uid']); else $u_id = 0;
if (isset($_POST['sub_search'])) {
    $u_id = intval($_POST['user_id']);
    $flag_s = false;
    $master = ''.$u_id;
	$res_s = mysql_query("SELECT user_id FROM binary_tree WHERE user_id=".$u_id);
	if (mysql_num_rows($res_s) > 0) {
		$s_id   = mysql_result($res_s,0);
		while (!$flag_s && $s_id <> 0) {
			$res_l = mysql_query("SELECT parent_id FROM binary_tree WHERE user_id=".$s_id);
			if (mysql_num_rows($res_l) > 0) {
				$s_id = intval(mysql_result($res_l, 0));
			}
			else break;
			if ($s_id == $row['id']) $flag_s = true;
		}
	}
    if (!$flag_s) $u_id = 0;
}

function get_current_week_monday() {
    $today = time();
    $dow = date('N', $today); // 1 = Mon .. 7 = Sun
    $thisMonday = strtotime('-'.($dow-1).' days', $today);
    return date('Y-m-d', $thisMonday);
}

function isDateToday($checkDateString) {
    
    $today = new DateTime("today"); // Represents today at midnight
    $checkDate = new DateTime($checkDateString); // Converts the input string to a DateTime object

    // Reset the time of the input date to midnight for an accurate day-only comparison
    $checkDate->setTime(0, 0, 0); 

    // Compare the two DateTime objects
    return $today == $checkDate;
}

function get_user_stats($userId) {
    $user_id = intval($userId);
	$left_count = $right_count = 0; // for tree stats display only if you still need it
	$left_all = $right_all = 0;
	$left_ref = $right_ref = 0;
	$left_count_ref = $right_count_ref = 0;
    $resProg = mysql_query("
		SELECT left_total_qv, right_total_qv,
			   left_inv_total_qv, right_inv_total_qv,
			   left_ref_count, right_ref_count
		FROM user_rank_progress
		WHERE user_id=".$userId." LIMIT 1
	");

	if ($resProg && mysql_num_rows($resProg) > 0) {
		$rp = mysql_fetch_assoc($resProg);
		$left_all      = (float)$rp['left_total_qv'];
		$right_all     = (float)$rp['right_total_qv'];
		$left_ref   = (float)$rp['left_inv_total_qv'];
		$right_ref  = (float)$rp['right_inv_total_qv'];
		$left_count_ref  = (int)$rp['left_ref_count'];
		$right_count_ref = (int)$rp['right_ref_count'];
	}

		return [
			'left_total'       => $left_all,
			'right_total'      => $right_all,
			'left_ref_vol'     => $left_ref,
			'right_ref_vol'    => $right_ref,
			'left_ref_count'   => $left_count_ref,
			'right_ref_count'  => $right_count_ref,
		];
}


function get_leg_stats($user_id) {
    $user_id = intval($user_id);
    $left_total = $right_total = 0;
    $left_ref_vol = $right_ref_vol = 0;
    $left_ref_count = $right_ref_count = 0;

    $res = mysql_query("SELECT leg, total_volume_qv_all, invitee_volume_qv_all, invitee_count_all 
                        FROM user_leg_stats 
                        WHERE user_id=".$user_id);
    if ($res && mysql_num_rows($res) > 0) {
        while ($s = mysql_fetch_assoc($res)) {
            if ($s['leg'] == 'L') {
                $left_total      = intval($s['total_volume_qv_all']);
                $left_ref_vol    = intval($s['invitee_volume_qv_all']);
                $left_ref_count  = intval($s['invitee_count_all']);
            } else if ($s['leg'] == 'R') {
                $right_total     = intval($s['total_volume_qv_all']);
                $right_ref_vol   = intval($s['invitee_volume_qv_all']);
                $right_ref_count = intval($s['invitee_count_all']);
            }
        }
    }

    return [
        'left_total'       => $left_total,
        'right_total'      => $right_total,
        'left_ref_vol'     => $left_ref_vol,
        'right_ref_vol'    => $right_ref_vol,
        'left_ref_count'   => $left_ref_count,
        'right_ref_count'  => $right_ref_count,
    ];
}


// ===== Direct referrals =====
$directs = intval(mysql_result(
    mysql_query("SELECT COUNT(*) as total FROM users WHERE sponsor=".$row['id']." AND status>0"), 0
));

// ===== Lifetime leg + invitee stats =====
$userId = intval($row['id']);

$left = $right = 0;
$left_count = $right_count = 0; // for tree stats display only if you still need it
$left_all = $right_all = 0;
$left_ref = $right_ref = 0;
$left_count_ref = $right_count_ref = 0;
$r_message = ""; 
$new_rang = 0;

// load leg stats from user_leg_stats
/*$stats = get_leg_stats($userId);
$left_all       = $stats['left_total'];
$right_all      = $stats['right_total'];
$left_ref       = $stats['left_ref_vol'];
$right_ref      = $stats['right_ref_vol'];
$left_count_ref = $stats['left_ref_count'];
$right_count_ref= $stats['right_ref_count'];*/

// Get rank progress snapshot
$resProg = mysql_query("
    SELECT left_total_qv, right_total_qv,
           left_inv_total_qv, right_inv_total_qv,
           left_ref_count, right_ref_count, current_rank, rank_time
    FROM user_rank_progress
    WHERE user_id=".$userId." LIMIT 1
");

if ($resProg && mysql_num_rows($resProg) > 0 && $row['type'] > 0) {
    $rp = mysql_fetch_assoc($resProg);
    $left_all      = (float)$rp['left_total_qv'];
    $right_all     = (float)$rp['right_total_qv'];
    $left_ref   = (float)$rp['left_inv_total_qv'];
    $right_ref  = (float)$rp['right_inv_total_qv'];
    $left_count_ref  = (int)$rp['left_ref_count'];
    $right_count_ref = (int)$rp['right_ref_count'];
	$new_rang = (int)$rp['current_rank'];
	$rang_time = $rp['rank_time'];
}

$week_start = get_current_week_monday();

$left_week  = 0;
$right_week = 0;

$resw = mysql_query("
    SELECT leg, volume_qv 
    FROM binary_weekly_volume 
    WHERE user_id = ".$userId." 
      AND week_start_date = '".$week_start."'
");
if ($resw && mysql_num_rows($resw) > 0) {
    while ($w = mysql_fetch_assoc($resw)) {
        if ($w['leg'] == 'L') $left_week  = intval($w['volume_qv']);
        if ($w['leg'] == 'R') $right_week = intval($w['volume_qv']);
    }
}
//echo $left_week.' - '.$right_week.'<br>';

// for "small branch" / "big branch" display in profile card
$small_branch = min($left_week + $row['leftsum'], $right_week + $row['rightsum']);
$big_branch   = max($left_week + $row['leftsum'], $right_week + $row['rightsum']);



// compute rank based on these stats (but do NOT downgrade)
//$new_rang = compute_rank_for_user($row, $stats, $milestone, $milestoneRef);


// OPTIONAL: auto-upgrade here as you did before:
if ($new_rang > $row['rang']) {
    $row['rang'] = $new_rang;
    $now = $rank_time;

    // set premiya & r_bonus exactly like your old code
    $r_bonus = 0;
    if ($new_rang == 1) { $r_premiya = '3 товара'; $r_bonus = 0; }
    if ($new_rang == 2) { $r_premiya = '2 товара + 70000 тг'; $r_bonus = 70000; }
    if ($new_rang == 3) { $r_premiya = '2 товара + 250000 тг'; $r_bonus = 250000; }
    if ($new_rang == 4) { $r_premiya = '600000 тг'; $r_bonus = 600000; }
    if ($new_rang == 5) { $r_premiya = 'Путешествие на 1-го'; $r_bonus = 0; }
    if ($new_rang == 6) { $r_premiya = 'Путешествие на 2-х'; $r_bonus = 0; }
    if ($new_rang == 7) { $r_premiya = 'Авто с салона - 25000 QV'; $r_bonus = 0; }
    if ($new_rang == 8) { $r_premiya = '2-х комн. квартира - 45000 QV'; $r_bonus = 60000000; }
    if ($new_rang == 9) { $r_premiya = '120000 QV'; $r_bonus = 130000000; }
    if ($new_rang == 10){ $r_premiya = '300000 QV'; $r_bonus = 150000000; }
    if ($new_rang == 11){ $r_premiya = '350000 QV'; $r_bonus = 150000000; }

    mysql_query("update users 
                 set rang=".$new_rang.",
                     akwa=akwa+".$r_bonus.",
                     premiya='".$r_premiya."',
                     rang_time='".$now."'
                 where id=".$row['id']);

    mysql_query("insert into rangs (login, rang, post_time)
                 values ('".$row['login']."', ".$new_rang.", '".$now."')");

    $r_message = "<div class='alert alert-success'>Поздравляем c закрытием статуса ".$rangs[$new_rang]."</div>";
}

if ($row['rang_time'] > '2025-12-21 13:35:37' && isDateToday($row['rang_time'])) {
	$r_message = "<div class='alert alert-success'>Поздравляем c закрытием статуса ".$rangs[$row['rang']]."</div>";
}

// ===== Remaining to next rank (lifetime) =====
$nextIndex = $current_rang_index + 1;
$remaining = 0;
$total_rang = 0;
if ($nextIndex > 0 && isset($milestone[$nextIndex])) {
    $total_rang = $milestone[$nextIndex];
    $remaining  = $total_rang - min($left_all, $right_all);
    if ($remaining < 0) $remaining = 0;
}

if ($row['rang_time'] > $week_start) $limit = $limits[$row['rang']][$row['status']-1]; 
else $limit = $limits[$row['rang']][$row['status']];
// ===== Binary bonus preview (week) =====
if ($small_branch * $rates[$row['status']] > $limit) {
    $bbs = $limit;
} else {
    $bbs = $small_branch * $rates[$row['status']];
}

// ===== Total bonuses (ref + binary) =====
$total_bonus = 0;
$x1 = mysql_query("SELECT SUM(amount) AS total FROM m_transfer WHERE login_id=".$userId);
if (mysql_num_rows($x1) > 0) $total_bonus += floatval(mysql_result($x1, 0));

$x2 = mysql_query("SELECT SUM(totalkzt) AS total FROM binarybonus WHERE user_id=".$userId);
if (mysql_num_rows($x2) > 0) $total_bonus += floatval(mysql_result($x2, 0));

$cashback = 0;
$x3 = mysql_query("SELECT SUM(qv) AS total FROM client_passive_bonus WHERE user_id=".$userId);
if (mysql_num_rows($x3) > 0) $cashback = intval(mysql_result($x3, 0));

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
			$fio = $rows['fio'];
			$type = $types[$rows['type']];
			$sponsor = $rows['sponsor_login'];
			$carat = $statuses[$rows['status']];
			$date_reg = $rows['reg_time'];
			$product = $statuses[$rows['status2']].'/'.$qu[$rows['status2']];
			$total_qv = $rows['revenue'];
			echo '{id: '.$id.', fio:"'.$fio.'", sponsor:"'.$sponsor.'", type:"'.$type.'", carat:"'.$carat.'", product:"'.$product.'", total_qv:"'.$total_qv.'", date_reg:"'.$date_reg.'" },';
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
					<?php //} ?>
					<?= $r_message ?>
					<p><a href="javascript:void(0)" class="
                        waves-effect waves-dark
                        btn btn-success btn-md btn-rounded mb-0
                      "><?= $types[$row['type']] ?></a></p>
                    <a href="javascript:void(0)" class="
                        waves-effect waves-dark
                        btn btn-primary btn-md btn-rounded mb-2
                      "><?= $statuses[$row['status']] ?> ID: #<?= $row['id'] ?></a>
					<div class="row rounded-0">
						<?php
						//($row['type'] == 0 && $row['child'] == 1) || 
						if ($row['type'] == 1 || ($row['type'] == 0 && $row['child'] == 1)) {
						?>
						<div class="input-group mb-2 rounded-0">
						  <span class="input-group-text bg-success-subtle text-success border-0">Левая</span>
						  <input type="text" class="form-control" id="link_r1" disabled value="https://fenixcompany.kz/cabinet/register.php?rel=<?= base64_encode($row['login']) ?>&child=1">
						  <button onclick="myFunction()" class="btn bg-success-subtle text-success"><i data-feather="file-text" class="fill-white feather-sm"></i></button>
					  	</div>
						<?php 
							} 
						if ($row['type'] == 1 || ($row['type'] == 0 && $row['child'] == 2)) {
						?>
						<div class="input-group mb-2 rounded-0">
						  <span class="input-group-text bg-success-subtle text-success border-0">Правая</span>
						  <input type="text" class="form-control" id="link_r2" disabled value="https://fenixcompany.kz/cabinet/register.php?rel=<?= base64_encode($row['login']) ?>&child=2">
						  <button onclick="myFunction2()" class="btn bg-success-subtle text-success"><i data-feather="file-text" class="fill-white feather-sm"></i></button>
					  	</div>
						<?php } ?>
					</div>
                    <div class="row gx-lg-4 text-center pt-3 justify-content-center border-top">
                      <div class="col-4">
                        <h5 class="mb-0 ">#<?= $row['sponsor'] ?></h5>
                        <small class="text-muted fs-3">Спонсор</small>
                      </div>
                      <div class="col-4">
                        <h5 class="mb-0 "><?= $left_all ?> QV</h5>
                        <small class="text-muted fs-3">Левый ветка</small>
                      </div>
                      <div class="col-4">
                        <h5 class="mb-0 "><?= $right_all ?> QV</h5>
                        <small class="text-muted fs-3">Правая ветка</small>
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
						/*echo '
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
                      </div>';*/
					  
						   //}
					?>
						<div class="row"></div>
					  <div class="col-4">
                        <h5 class="mb-0 ">&nbsp;</h5>
                        <small class="text-muted fs-3"><a href="get_childs.php" class="btn btn-success">Посмотреть личников</a></small>
                      </div>
						<!--<div class="col-4">
                        <h5 class="mb-0 ">&nbsp;</h5>
                        <small class="text-muted fs-3"><a href="internal_transfer.php" class="btn btn-primary">Внутрений перевод</a></small></div>-->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
			<?php
			if ($row['type'] == 1) {
			?>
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
			<?php } ?>
			<div class="col-lg-4">
              <div class="card overflow-hidden">
                <div class="card-body bg-secondary">
                  <div class="hstack gap-6 mb-7">
                    <div class="bg-white bg-opacity-20 round-48 rounded-circle d-flex align-items-center justify-content-center">
                      <iconify-icon icon="solar:chart-2-linear" class="fs-7 icon-center text-white"></iconify-icon>
                    </div>
                    <div>
                      <h4 class="card-title text-white">Текущий бонус</h4>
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
			<?php
			if ($row['type'] == 1) {
			?>
			<div class="col-lg-3 col-md-6">
              <div class="card">
                <div class="card-body p-9">
                  <div class="hstack gap-9">
                    <div class="round-56 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-primary">
                      <i class="ti ti-percentage fs-6"></i>
                    </div>
                    <div class="align-self-center">
                      <h3 class="mb-1 fs-6"><?= $bbs ?> QV</h3>
                      <span class="text-muted">Бинарный бонус</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
			<?php
				}
			else {
			?>
			<div class="col-lg-3 col-md-6">
              <div class="card">
                <div class="card-body p-9">
                  <div class="hstack gap-9">
                    <div class="round-56 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-primary">
                      <i class="ti ti-percentage fs-6"></i>
                    </div>
                    <div class="align-self-center">
                      <h3 class="mb-1 fs-6"><?= $cashback ?> QV</h3>
                      <span class="text-muted">Общий заработанный кешбэк</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
			<?php } ?>
			<div class="col-lg-3 col-md-6">
              <div class="card">
                <div class="card-body p-9">
                  <div class="hstack gap-9">
                    <div class="round-56 rounded-circle text-white d-flex align-items-center justify-content-center text-bg-warning">
                      <i class="ti ti-arrow-up fs-6"></i>
                    </div>
                    <div class="align-self-center">
                      <h3 class="mb-1 fs-6"><?= intval($row['ref_bon']) ?> QV</h3>
                      <span class="text-muted">Реферальный бонус</span>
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
                      <h3 class="mb-1 fs-6"><?= intval($row['akwa']) ?></h3>
                      <span class="text-muted">Баланс</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
			<?php
			if ($row['type'] == 1) {
			?>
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
			<?php
			}
			if ($row['type'] == 0) {
			?>
			<div class="col-md-3 d-flex align-items-stretch">
              <a href="javascript:void(0)" class="card text-bg-info text-white w-100 card-hover">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <i class="ti ti-percentage display-6"></i>
                    <div class="ms-auto">
                      <i class="ti ti-arrow-right fs-8"></i>
                    </div>
                  </div>
                  <div class="mt-4">
                    <h4 class="card-title mb-1 text-white">Клиентский кешбэк будет оплачиваться еще</h4>
                    <p class="card-text fw-normal text-white opacity-75">
						<?php
							$start = new Datetime($row['paid_time']);
							$now = new Datetime();
						    $diff = $start->diff($now);
							$months = ($diff->y+1 * 12) - $diff->m;
							if ($now->format('d') < $start->format('d')) {
								$months--;
							}
							echo '<p class="card-text text-white opacity-75">'.$months.' мес.</p>';
						?>
                    </p>
					<p class="card-text text-white opacity-75">
                      Внимание! Клиентский кешбэк начисляется в течение 12 месяцев с момента покупки.  
Если вы заранее не активируете годовую активацию, клиентский кешбэк будет приостановлен!
                    </p>
                  </div>
                </div>
              </a>
            </div>
			  <?php } ?>
			<?php
			if ($row['status'] > 0) {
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
                    <h4 class="card-title mb-1 text-white">Номер купона</h4>
                    <p class="card-text fw-normal text-white opacity-75">
                      <?= $_SESSION['login'] ?>
                    </p>
                  </div>
                </div>
              </a>
            </div>
			  <?php } ?>
			  
			<?php
			if ($row['type'] == 1) {
			?>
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
                    $masterLogin = ''.$u_id;
                    $nodeUser = mysql_fetch_array(mysql_query("SELECT * FROM users WHERE login='".$masterLogin."'"));
                } else {
                    $masterLogin = $_SESSION['login'];
                    $nodeUser = $row;
                }

                if ($nodeUser['status'] > 0) {
    // root stats
    $rootStats      = getWeeklyLegStats($nodeUser['id']);
    $rootLeftWeek   = $rootStats['left']  + floatval($nodeUser['leftsum']);
    $rootRightWeek  = $rootStats['right'] + floatval($nodeUser['rightsum']);
    $rootLeftCnt    = $rootStats['left_count'];
    $rootRightCnt   = $rootStats['right_count'];
	$rootUserStats    = get_user_stats($nodeUser['id']);
	$rootLeftAll   		= $rootUserStats['left_total'];
    $rootRightAll  		= $rootUserStats['right_total'];
    $rootLeftRefAll   = $rootUserStats['left_ref_vol'];
    $rootRightRefAll  = $rootUserStats['right_ref_vol'];
    $rootLeftCntAll   = $rootUserStats['left_ref_count'];
    $rootRightCntAll  = $rootUserStats['right_ref_count'];

    $avatarRoot = is_file('assets/images/avatars/'.$nodeUser['id'].'.png')
        ? 'assets/images/avatars/'.$nodeUser['id'].'.png'
        : 'assets/images/users/userbot.png';

    echo '<li>
    <div class="user">
      <a href="index.php?uid='.$nodeUser['login'].'"><img src="'.$avatarRoot.'" class="img-responsive" /></a>
      <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
      <div class="d-flex justify-content-between"><span class="badge bg-warning">'.$rootLeftAll.' QV</span><span class="badge bg-warning">'.$rootRightAll.' QV</span></div>
	  <div class="d-flex justify-content-between mt-2"><span class="badge bg-success">'.$rootLeftRefAll.'</span><span class="badge bg-success">'.$rootRightRefAll.'</span></div>
	  <div class="d-flex justify-content-between mt-2"><span class="badge bg-info">'.$rootLeftCntAll.'</span><span class="badge bg-info">'.$rootRightCntAll.'</span></div>
      <div class="name"><a href="index.php?uid='.$nodeUser['login'].'">#'.$nodeUser['login'].'</a></div>
      <div class="name">'.$nodeUser['fio'].'</div>
	  <div class="role"><span class="badge bg-warning">'.$types[$nodeUser['type']].'</span></div>
	  <div class="role"><span class="badge bg-primary">'.$rangs[$nodeUser['rang']].'</span></div>
      <div class="role"><span class="badge bg-success">'.$statuses[$nodeUser['status']].'</span></div>
      <a class="manager" href="#">'.$statuses[$nodeUser['status2']].'/'.$qu[$nodeUser['status2']].' QV</a>
    </div>';

    // --- children of root (1 level down) using matrix_0 ---
    $resChildren = mysql_query("
        SELECT u.*, m.leg
        FROM binary_tree as m
        JOIN users u ON u.id = m.user_id
        WHERE m.parent_id = ".$nodeUser['id']."
        ORDER BY m.leg ASC, u.id ASC
    ");

    if ($resChildren && mysql_num_rows($resChildren) > 0) {
        echo '<ul>';
        while ($childUser = mysql_fetch_array($resChildren)) {

            $childStats        = getWeeklyLegStats($childUser['id']);
            $left_child_total  = $childStats['left']  + floatval($childUser['leftsum']);
            $right_child_total = $childStats['right'] + floatval($childUser['rightsum']);
            $left_child_cnt    = $childStats['left_count'];
            $right_child_cnt   = $childStats['right_count'];
			
			$childUserStats    = get_user_stats($childUser['id']);
			$childLeftAll   	= $childUserStats['left_total'];
    		$childRightAll  	= $childUserStats['right_total'];
			$childLeftRefAll   = $childUserStats['left_ref_vol'];
			$childRightRefAll  = $childUserStats['right_ref_vol'];
			$childLeftCntAll   = $childUserStats['left_ref_count'];
			$childRightCntAll  = $childUserStats['right_ref_count'];

            $childAvatar = is_file('assets/images/avatars/'.$childUser['id'].'.png')
                ? 'assets/images/avatars/'.$childUser['id'].'.png'
                : 'assets/images/users/userbot.png';

            echo '<li>
            <div class="user">
              <a href="index.php?uid='.$childUser['login'].'"><img src="'.$childAvatar.'" class="img-responsive" /></a>
              <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
              <div class="d-flex justify-content-between"><span class="badge bg-warning">'.$childLeftAll.' QV</span><span class="badge bg-warning">'.$childRightAll.' QV</span></div>
			  <div class="d-flex justify-content-between mt-2"><span class="badge bg-success">'.$childLeftRefAll.'</span><span class="badge bg-success">'.$childRightRefAll.'</span></div>
			  <div class="d-flex justify-content-between mt-2"><span class="badge bg-info">'.$childLeftCntAll.'</span><span class="badge bg-info">'.$childRightCntAll.'</span></div>
              <div class="name"><a href="index.php?uid='.$childUser['login'].'">#'.$childUser['login'].'</a></div>
              <div class="name">'.$childUser['fio'].'</div>
			  <div class="role"><span class="badge bg-warning">'.$types[$childUser['type']].'</span></div>
			  <div class="role"><span class="badge bg-primary">'.$rangs[$childUser['rang']].'</span></div>
              <div class="role"><span class="badge bg-success">'.$statuses[$childUser['status']].'</span></div>
              <a class="manager" href="#">'.$statuses[$childUser['status2']].'/'.$qu[$childUser['status2']].' QV</a>
            </div>';

            // --- grandchildren (2nd level down) using matrix_0 ---
            $resGrand = mysql_query("
                SELECT u.*, m.leg
                FROM binary_tree as m
                JOIN users u ON u.id = m.user_id
                WHERE m.parent_id = ".$childUser['id']."
                ORDER BY m.leg ASC, u.id ASC
            ");

            if ($resGrand && mysql_num_rows($resGrand) > 0) {
                echo '<ul>';
                while ($gUser = mysql_fetch_array($resGrand)) {

                    $gStats           = getWeeklyLegStats($gUser['id']);
                    $left_g_total     = $gStats['left']  + floatval($gUser['leftsum']);
                    $right_g_total    = $gStats['right'] + floatval($gUser['rightsum']);
                    $left_g_cnt       = $gStats['left_count'];
                    $right_g_cnt      = $gStats['right_count'];
					
					$gChildUserStats    = get_user_stats($gUser['id']);
					$gChildLeftAll   	= $gChildUserStats['left_total'];
    				$gChildRightAll  	= $gChildUserStats['right_total'];
					$gChildLeftRefAll   = $gChildUserStats['left_ref_vol'];
					$gChildRightRefAll  = $gChildUserStats['right_ref_vol'];
					$gChildLeftCntAll   = $gChildUserStats['left_ref_count'];
					$gChildRightCntAll  = $gChildUserStats['right_ref_count'];

                    $gAvatar = is_file('assets/images/avatars/'.$gUser['id'].'.png')
                        ? 'assets/images/avatars/'.$gUser['id'].'.png'
                        : 'assets/images/users/userbot.png';

                    echo '<li>
                      <div class="user">
                        <a href="index.php?uid='.$gUser['login'].'"><img src="'.$gAvatar.'" class="img-responsive" /></a>
                        <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
                        <div class="d-flex justify-content-between"><span class="badge bg-warning">'.$gChildLeftAll.' QV</span><span class="badge bg-warning">'.$gChildRightAll.' QV</span></div>
	  					<div class="d-flex justify-content-between mt-2"><span class="badge bg-success">'.$gChildLeftRefAll.'</span><span class="badge bg-success">'.$gChildRightRefAll.'</span></div>
			  			<div class="d-flex justify-content-between mt-2"><span class="badge bg-info">'.$gChildLeftCntAll.'</span><span class="badge bg-info">'.$gChildRightCntAll.'</span></div>
                        <div class="name"><a href="index.php?uid='.$gUser['login'].'">#'.$gUser['login'].'</a></div>
                        <div class="name">'.$gUser['fio'].'</div>
						  <div class="role"><span class="badge bg-warning">'.$types[$gUser['type']].'</span></div>
						  <div class="role"><span class="badge bg-primary">'.$rangs[$gUser['rang']].'</span></div>
                        <div class="role"><span class="badge bg-success">'.$statuses[$gUser['status']].'</span></div>
                        <a class="manager" href="#">'.$statuses[$gUser['status2']].'/'.$qu[$gUser['status2']].' QV</a>
                      </div>
                    </li>';
                }
                echo '</ul>';
            }

            echo '</li>';
        }
        echo '</ul>';
    }

    echo '</li>';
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
			  		<?php } ?>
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
	{title:"ФИО", field:"fio", width:200},
    {title:"Спонсор", field:"sponsor", width:200},
	{title:"Тип", field:"type", width:200},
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
					row.addTreeChild({id:obj.id, sponsor:obj.sponsor, fio:obj.fio, type:obj.type, carat:obj.carat, product:obj.product, leaf:obj.leaf });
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