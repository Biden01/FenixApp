<?php

$title = 'Бэк-Офис';
require_once 'binary_helpers.php';
include("header.php");
// $row is already fetched in header.php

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


// ===== Rank icons and colors for gamification =====
$rank_icons = [
    0 => 'ti-user',
    1 => 'ti-star',
    2 => 'ti-award',
    3 => 'ti-medal',
    4 => 'ti-diamond',
    5 => 'ti-crown',
    6 => 'ti-gem',
    7 => 'ti-building-castle',
    8 => 'ti-shield-star',
    9 => 'ti-trophy',
    10 => 'ti-crown',
    11 => 'ti-diamond',
    12 => 'ti-atom'
];

$rank_colors = [
    0 => 'secondary',
    1 => 'secondary',
    2 => 'info',
    3 => 'primary',
    4 => 'secondary',
    5 => 'warning',
    6 => 'info',
    7 => 'danger',
    8 => 'primary',
    9 => 'secondary',
    10 => 'warning',
    11 => 'info',
    12 => 'danger'
];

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



// Проверка и обновление ранга на основе текущих данных
// Проверяем все возможные ранги, начиная со следующего
if ($row['type'] == 1 && $new_rang > 0) {
    // Создаём массив данных для проверки
    $check_stats = [
        'left_total_qv' => $left_all,
        'right_total_qv' => $right_all,
        'left_inv_total_qv' => $left_ref,
        'right_inv_total_qv' => $right_ref
    ];

    // Проверяем каждый ранг выше текущего
    $highest_achievable_rank = $new_rang;
    for ($test_rank = $new_rang + 1; $test_rank <= 12; $test_rank++) {
        // Проверяем требования для этого ранга
        $can_achieve = true;

        // Проверка объёма ног
        if ($left_all < $milestone[$test_rank] || $right_all < $milestone[$test_rank]) {
            $can_achieve = false;
        }

        // Проверка личных приглашений
        if ($left_ref < $milestoneRef[$test_rank] || $right_ref < $milestoneRef[$test_rank]) {
            $can_achieve = false;
        }

        if ($can_achieve) {
            $highest_achievable_rank = $test_rank;
        } else {
            break; // Не можем получить этот ранг, прекращаем проверку
        }
    }

    // Если можем получить более высокий ранг, обновляем
    if ($highest_achievable_rank > $new_rang) {
        $new_rang = $highest_achievable_rank;
    }
}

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
/* Gamification Styles */
.zoom-in {
    transition: all 0.3s ease;
}

.zoom-in:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.progress-bar {
    transition: width 1s ease-in-out;
}

.card-hover:hover {
    transform: translateY(-3px);
    transition: all 0.2s;
}

/* Rank Roadmap Minimal Styles */
.rank-roadmap-scroll::-webkit-scrollbar {
    height: 8px;
}

.rank-roadmap-scroll::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.rank-roadmap-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.rank-roadmap-scroll::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.rank-item-minimal {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    min-width: 100px;
    transition: transform 0.3s ease;
}

.rank-item-minimal:hover {
    transform: translateY(-5px);
}

.rank-circle-minimal {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Rank States */
.rank-completed .rank-circle-minimal {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: 3px solid #10b981;
}

.rank-current .rank-circle-minimal {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    border: 3px solid #fbbf24;
    box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
    animation: pulse-rank 2s ease-in-out infinite;
}

.rank-next .rank-circle-minimal {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border: 3px solid #60a5fa;
}

.rank-locked .rank-circle-minimal {
    background: #e2e8f0;
    color: #94a3b8;
    border: 3px solid #cbd5e1;
}

@keyframes pulse-rank {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 12px 30px rgba(245, 158, 11, 0.6);
    }
}

.rank-info {
    text-align: center;
}

.rank-name {
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 2px;
    color: #1e293b;
}

.rank-qv {
    font-size: 11px;
    color: #64748b;
}

.rank-connector {
    width: 50px;
    height: 4px;
    background: #e2e8f0;
    border-radius: 2px;
    margin-top: 35px;
    transition: all 0.3s ease;
}

.rank-connector.active {
    background: linear-gradient(90deg, #10b981 0%, #059669 100%);
}

.legend-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

/* Highlight active states */
.rank-completed .rank-name,
.rank-current .rank-name,
.rank-next .rank-name {
    color: #1e293b;
    font-weight: 700;
}

.rank-locked .rank-name {
    color: #94a3b8;
}

.rank-locked .rank-qv {
    color: #cbd5e1;
}
</style>
<style>
/* Converted from SCSS to CSS */
.org-chart {
    display: flex;
    justify-content: center;
    overflow: auto;
}

.org-chart ul {
    padding-top: 20px;
    position: relative;
    transition: all 0.5s;
    display: flex;
    padding-left: 0; /* Bootstrap reset */
}

.org-chart ul ul::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    border-left: 1px solid #ccc;
    width: 0;
}

.org-chart li {
    float: left;
    text-align: center;
    list-style-type: none;
    position: relative;
    padding: 20px 10px;
    transition: all 0.5s;
}

.org-chart li::before, .org-chart li::after {
    content: '';
    position: absolute;
    top: 0;
    right: 50%;
    border-top: 1px solid #ccc;
    width: 50%;
    height: 20px;
}

.org-chart li::after {
    right: auto;
    left: 50%;
    border-left: 1px solid #ccc;
}

.org-chart li:only-child::after, .org-chart li:only-child::before {
    display: none;
}

.org-chart li:only-child {
    padding-top: 0;
}

.org-chart li:first-child::before, .org-chart li:last-child::after {
    border: 0 none;
}

.org-chart li:last-child::before {
    border-right: 1px solid #ccc;
    border-radius: 0 5px 0 0;
}

.org-chart li:first-child::after {
    border-radius: 5px 0 0 0;
}

.org-chart li .user {
    text-decoration: none;
    color: #666;
    display: inline-block;
    padding: 20px 10px;
    transition: all 0.5s;
    background: #fff;
    min-width: 180px;
    border-radius: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24); /* shadow(1) */
}

.org-chart li .user:hover, 
.org-chart li .user:hover + ul li .user {
    background: #e6f2ff; /* lighten($blue, 45%) approx */
    color: #002A50; /* $blue-dk */
    transition: all 0.15s;
    transform: translateY(-5px);
    box-shadow: inset 0 0 0 3px #8fbce6, 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23); /* border color approx lighten($blue, 30%) */
}

.org-chart li .user:hover img {
    box-shadow: 0 0 0 5px #5fa4e6; /* lighten($blue, 20%) approx */
}

.org-chart li .user:hover + ul li::after,
.org-chart li .user:hover + ul li::before,
.org-chart li .user:hover + ul::before,
.org-chart li .user:hover + ul ul::before {
    border-color: #94a0b4;
}

.org-chart li .user > div, .org-chart li .user > a {
    font-size: 12px;
}

.org-chart li .user img {
    margin: 0 auto;
    max-width: 60px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    box-shadow: 0 0 0 5px #aaa;
}

.org-chart li .user .name {
    font-size: 16px;
    margin: 15px 0 0;
    font-weight: 300;
}

.org-chart li .user .role {
    font-weight: 600;
    margin-bottom: 10px;
    margin-top: 5px;
}

.org-chart li .user .manager {
    font-size: 12px;
    color: #b21e04;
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
                  <div class="card-img-top w-100 profile-bg-custom rounded-top overflow-hidden" style="height: 111px;"></div>
                  <div class="card-body little-profile text-center p-9">
                    <div class="pro-img">
                      <img src="<?= $avatar ?>" alt="user" class="rounded-circle shadow-sm" width="112" />
                    </div>
                    <h3 class="mb-1 "><?= $row['fio'] ?></h3>
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
						<span class="badge bg-<?= $rank_colors[$row['rang']] ?>-subtle text-<?= $rank_colors[$row['rang']] ?> fw-semibold fs-3 px-3 py-2">
							<i class="ti <?= $rank_icons[$row['rang']] ?> me-1"></i><?= $rangs[$row['rang']] ?>
						</span>
						<?php if ($row['rang'] >= 5) { ?>
							<span class="badge bg-warning-subtle text-warning fs-2" title="VIP ранг">
								<i class="ti ti-crown"></i>
							</span>
						<?php } ?>
					</div>

					<!-- Achievement Badges -->
					<div class="d-flex align-items-center justify-content-center gap-1 mb-3 flex-wrap">
						<?php if ($directs >= 10) { ?>
							<span class="badge bg-primary-subtle text-primary fs-1" title="10+ прямых партнёров">
								<i class="ti ti-users-group"></i>
							</span>
						<?php } ?>
						<?php if ($total_bonus >= 1000000) { ?>
							<span class="badge bg-success-subtle text-success fs-1" title="Заработано 1M+ QV">
								<i class="ti ti-moneybag"></i>
							</span>
						<?php } ?>
						<?php if ($left_all >= 100000 && $right_all >= 100000) { ?>
							<span class="badge bg-info-subtle text-info fs-1" title="Сбалансированная структура 100K+">
								<i class="ti ti-scale"></i>
							</span>
						<?php } ?>
						<?php if ($row['rang'] >= 7) { ?>
							<span class="badge bg-danger-subtle text-danger fs-1" title="Элитный ранг">
								<i class="ti ti-diamond"></i>
							</span>
						<?php } ?>
					</div>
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

			<!-- Gamification: Rank Progress Card -->
			<?php
			$current_rank = $row['rang'];
			$next_rank = $current_rank + 1;

			if ($next_rank <= 12) {
				$required_qv = $milestone[$next_rank];
				$required_ref_qv = $milestoneRef[$next_rank];

				$min_leg_qv = min($left_all, $right_all);
				$min_ref_qv = min($left_ref, $right_ref);

				$qv_progress = ($required_qv > 0) ? min(100, ($min_leg_qv / $required_qv) * 100) : 100;
				$ref_progress = ($required_ref_qv > 0) ? min(100, ($min_ref_qv / $required_ref_qv) * 100) : 100;

				$qv_remaining = max(0, $required_qv - $min_leg_qv);
				$ref_remaining = max(0, $required_ref_qv - $min_ref_qv);
			?>
			<div class="col-lg-7 col-xl-8">
				<div class="card border-0 zoom-in bg-primary-subtle shadow-none">
					<div class="card-body">
						<div class="text-center">
							<img src="https://demos.adminmart.com/premium/bootstrap/modernize-bootstrap/package/dist/images/backgrounds/gold.png" width="200" alt="" class="img-fluid mb-4">
							<p class="fw-semibold fs-3 text-primary mb-1">Прогресс до следующего ранга</p>
							<h5 class="fw-semibold text-primary mb-0"><?= $rangs[$next_rank] ?></h5>
						</div>

						<!-- Progress: Team Volume -->
						<div class="mt-4">
							<div class="d-flex align-items-center justify-content-between mb-2">
								<div class="d-flex align-items-center">
									<div class="bg-primary rounded-circle p-6 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
										<i class="ti ti-trophy text-white fs-5"></i>
									</div>
									<div>
										<h6 class="mb-0 fw-semibold fs-4">Объём команды (min нога)</h6>
										<p class="mb-0 text-muted fs-3"><?= number_format($min_leg_qv) ?> / <?= number_format($required_qv) ?> QV</p>
									</div>
								</div>
								<div class="text-end">
									<h5 class="mb-0 fw-semibold text-<?= $qv_remaining == 0 ? 'success' : 'dark' ?>"><?= $qv_remaining == 0 ? '✓' : '-'.number_format($qv_remaining) ?> QV</h5>
									<p class="mb-0 text-muted fs-2"><?= number_format($qv_progress, 1) ?>%</p>
								</div>
							</div>
							<div class="progress bg-primary-subtle" style="height: 10px;">
								<div class="progress-bar bg-primary" role="progressbar" style="width: <?= $qv_progress ?>%" aria-valuenow="<?= $qv_progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
							</div>
						</div>

						<!-- Progress: Personal Invites Volume -->
						<?php if ($required_ref_qv > 0) { ?>
						<div class="mt-4">
							<div class="d-flex align-items-center justify-content-between mb-2">
								<div class="d-flex align-items-center">
									<div class="bg-success rounded-circle p-6 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
										<i class="ti ti-users text-white fs-5"></i>
									</div>
									<div>
										<h6 class="mb-0 fw-semibold fs-4">Личные приглашения (min нога)</h6>
										<p class="mb-0 text-muted fs-3"><?= number_format($min_ref_qv) ?> / <?= number_format($required_ref_qv) ?> QV</p>
									</div>
								</div>
								<div class="text-end">
									<h5 class="mb-0 fw-semibold text-<?= $ref_remaining == 0 ? 'success' : 'dark' ?>"><?= $ref_remaining == 0 ? '✓' : '-'.number_format($ref_remaining) ?> QV</h5>
									<p class="mb-0 text-muted fs-2"><?= number_format($ref_progress, 1) ?>%</p>
								</div>
							</div>
							<div class="progress bg-success-subtle" style="height: 10px;">
								<div class="progress-bar bg-success" role="progressbar" style="width: <?= $ref_progress ?>%" aria-valuenow="<?= $ref_progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
							</div>
						</div>
						<?php } ?>

						<!-- Rank Rewards Preview -->
						<?php
						$r_premiya_next = '';
						if ($next_rank == 1) $r_premiya_next = '1 товар';
						if ($next_rank == 2) $r_premiya_next = '3 товара';
						if ($next_rank == 3) $r_premiya_next = '2 товара + 70,000 ₸';
						if ($next_rank == 4) $r_premiya_next = '2 товара + 250,000 ₸';
						if ($next_rank == 5) $r_premiya_next = '600,000 ₸';
						if ($next_rank == 6) $r_premiya_next = 'Путешествие на 1-го';
						if ($next_rank == 7) $r_premiya_next = 'Путешествие на 2-х';
						if ($next_rank == 8) $r_premiya_next = 'Авто с салона - 25000 QV';
						if ($next_rank == 9) $r_premiya_next = '2-х комн. квартира';
						if ($next_rank == 10) $r_premiya_next = '120,000 QV бонус';
						if ($next_rank == 11) $r_premiya_next = '300,000 QV бонус';
						if ($next_rank == 12) $r_premiya_next = '350,000 QV бонус';
						?>
						<div class="mt-4 p-3 rounded bg-white">
							<div class="d-flex align-items-center">
								<i class="ti ti-gift text-warning fs-7 me-2"></i>
								<div>
									<p class="mb-0 text-muted fs-3">Награда за ранг</p>
									<h6 class="mb-0 fw-semibold text-dark"><?= $r_premiya_next ?></h6>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php } else { ?>
			<div class="col-lg-7 col-xl-8">
				<div class="card border-0 zoom-in bg-success-subtle shadow-none">
					<div class="card-body text-center">
						<img src="https://demos.adminmart.com/premium/bootstrap/modernize-bootstrap/package/dist/images/backgrounds/gold.png" width="200" alt="" class="img-fluid mb-4">
						<h4 class="fw-semibold text-success mb-2">🎉 Поздравляем!</h4>
						<p class="text-muted fs-4">Вы достигли максимального ранга - <?= $rangs[$current_rank] ?>!</p>
					</div>
				</div>
			</div>
			<?php } ?>

			<!-- Quick Stats & Achievements -->
			<div class="col-lg-6">
				<div class="card">
					<div class="card-body">
						<h5 class="card-title fw-semibold mb-4">
							<i class="ti ti-target text-success me-2"></i>Мини-цели
						</h5>
						<div class="d-flex flex-column gap-3">
							<?php
							// Define mini-goals based on current progress
							$mini_goals = [];

							// Goal 1: Next direct referral milestone
							$direct_milestones = [5, 10, 20, 50, 100];
							foreach ($direct_milestones as $dm) {
								if ($directs < $dm) {
									$mini_goals[] = [
										'title' => 'Пригласить '.($dm - $directs).' партнёров',
										'progress' => ($directs / $dm) * 100,
										'current' => $directs,
										'target' => $dm,
										'icon' => 'ti-users',
										'color' => 'primary',
										'unit' => 'партнёров'
									];
									break;
								}
							}

							// Goal 2: Balance structure (make weaker leg closer to stronger)
							if ($left_all != $right_all) {
								$weaker_leg = min($left_all, $right_all);
								$stronger_leg = max($left_all, $right_all);
								$target_balance = ceil($stronger_leg * 0.8); // 80% balance goal

								if ($weaker_leg < $target_balance) {
									$mini_goals[] = [
										'title' => 'Сбалансировать структуру',
										'progress' => ($weaker_leg / $target_balance) * 100,
										'current' => $weaker_leg,
										'target' => $target_balance,
										'icon' => 'ti-scale',
										'color' => 'info',
										'unit' => 'QV'
									];
								}
							}

							// Goal 3: Reach next bonus milestone
							$bonus_milestones = [10000, 50000, 100000, 500000, 1000000];
							foreach ($bonus_milestones as $bm) {
								if ($total_bonus < $bm) {
									$mini_goals[] = [
										'title' => 'Заработать '.number_format($bm).' QV',
										'progress' => ($total_bonus / $bm) * 100,
										'current' => $total_bonus,
										'target' => $bm,
										'icon' => 'ti-coin',
										'color' => 'warning',
										'unit' => 'QV'
									];
									break;
								}
							}

							// Display up to 3 mini-goals
							$shown = 0;
							foreach (array_slice($mini_goals, 0, 3) as $goal) {
								$shown++;
							?>
								<div class="d-flex align-items-center">
									<div class="bg-<?= $goal['color'] ?>-subtle rounded-circle p-6 me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px;">
										<i class="ti <?= $goal['icon'] ?> text-<?= $goal['color'] ?> fs-6"></i>
									</div>
									<div class="flex-grow-1">
										<div class="d-flex justify-content-between align-items-center mb-1">
											<h6 class="mb-0 fs-4 fw-semibold"><?= $goal['title'] ?></h6>
											<span class="badge bg-<?= $goal['color'] ?>-subtle text-<?= $goal['color'] ?> fs-2"><?= number_format($goal['progress'], 0) ?>%</span>
										</div>
										<div class="progress bg-<?= $goal['color'] ?>-subtle mb-1" style="height: 6px;">
											<div class="progress-bar bg-<?= $goal['color'] ?>" role="progressbar" style="width: <?= min(100, $goal['progress']) ?>%"></div>
										</div>
										<small class="text-muted"><?= number_format($goal['current']) ?> / <?= number_format($goal['target']) ?> <?= $goal['unit'] ?></small>
									</div>
								</div>
							<?php } ?>

							<?php if ($shown == 0) { ?>
								<div class="text-center py-4">
									<i class="ti ti-trophy fs-8 text-success mb-2"></i>
									<p class="text-muted mb-0">Все мини-цели выполнены! 🎉</p>
								</div>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>

			<!-- Team Growth Stats -->
			<div class="col-lg-6">
				<div class="card">
					<div class="card-body">
						<h5 class="card-title fw-semibold mb-4">
							<i class="ti ti-chart-dots text-info me-2"></i>Статистика структуры
						</h5>
						<div class="row">
							<div class="col-6 mb-3">
								<div class="text-center p-3 rounded bg-primary-subtle">
									<i class="ti ti-arrows-left-right fs-7 text-primary mb-2"></i>
									<h4 class="mb-0 fw-semibold text-primary"><?= number_format($left_all + $right_all) ?></h4>
									<p class="mb-0 text-muted fs-3">Общий объём</p>
								</div>
							</div>
							<div class="col-6 mb-3">
								<div class="text-center p-3 rounded bg-success-subtle">
									<i class="ti ti-users fs-7 text-success mb-2"></i>
									<h4 class="mb-0 fw-semibold text-success"><?= $directs ?></h4>
									<p class="mb-0 text-muted fs-3">Прямые партнёры</p>
								</div>
							</div>
							<div class="col-6">
								<div class="text-center p-3 rounded bg-warning-subtle">
									<i class="ti ti-arrow-left fs-7 text-warning mb-2"></i>
									<h4 class="mb-0 fw-semibold text-warning"><?= number_format($left_all) ?></h4>
									<p class="mb-0 text-muted fs-3">Левая ветка</p>
								</div>
							</div>
							<div class="col-6">
								<div class="text-center p-3 rounded bg-info-subtle">
									<i class="ti ti-arrow-right fs-7 text-info mb-2"></i>
									<h4 class="mb-0 fw-semibold text-info"><?= number_format($right_all) ?></h4>
									<p class="mb-0 text-muted fs-3">Правая ветка</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Rank Roadmap - Минималистичный дизайн -->
			<div class="col-lg-12">
				<div class="card rank-roadmap-card">
					<div class="card-body p-4">
						<div class="d-flex align-items-center justify-content-between mb-4">
							<h5 class="mb-0 fw-semibold">
								<i class="ti ti-trophy me-2"></i>Карта рангов
							</h5>
							<span class="badge bg-primary-subtle text-primary"><?= $current_rank ?> / 12</span>
						</div>

						<div class="rank-roadmap-scroll" style="overflow-x: auto; overflow-y: hidden; padding: 20px 0;">
							<div class="d-flex align-items-center" style="min-width: max-content; gap: 15px;">
								<?php
								for ($r = 1; $r <= 12; $r++) {
									$is_current = ($r == $current_rank);
									$is_completed = ($r < $current_rank);
									$is_next = ($r == $next_rank && $next_rank <= 12);

									// Определяем класс состояния и иконку
									$icon_class = isset($rank_icons[$r]) ? $rank_icons[$r] : 'ti-star';

									if ($is_completed) {
										$status_class = 'rank-completed';
									} elseif ($is_current) {
										$status_class = 'rank-current';
									} elseif ($is_next) {
										$status_class = 'rank-next';
									} else {
										$status_class = 'rank-locked';
									}
								?>
									<div class="rank-item-minimal text-center <?= $status_class ?>" style="position: relative;">
										<div class="rank-circle-minimal position-relative">
											<i class="ti <?= $icon_class ?>"></i>
											<?php if ($is_completed) { ?>
												<div style="position: absolute; bottom: -3px; right: -3px; background: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
													<i class="ti ti-check" style="color: #10b981; font-size: 14px; font-weight: bold;"></i>
												</div>
											<?php } ?>
											<?php if ($status_class == 'rank-locked') { ?>
												<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(226, 232, 240, 0.7); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
													<i class="ti ti-lock" style="color: #94a3b8; font-size: 1.2rem;"></i>
												</div>
											<?php } ?>
										</div>
										<div class="rank-info">
											<div class="rank-name"><?= $rangs[$r] ?></div>
											<div class="rank-qv"><?= number_format($milestone[$r]) ?> QV</div>
										</div>
										<?php if ($is_current) { ?>
											<div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%);">
												<span class="badge text-white fw-bold" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); font-size: 9px; padding: 3px 8px; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
													⭐ ВАШ
												</span>
											</div>
										<?php } ?>
									</div>

									<?php if ($r < 12) { ?>
										<div class="rank-connector <?= $is_completed ? 'active' : '' ?>"></div>
									<?php } ?>
								<?php } ?>
							</div>
						</div>

						<!-- Легенда -->
						<div class="d-flex gap-3 mt-4 flex-wrap justify-content-center">
							<div class="d-flex align-items-center gap-2">
								<div class="legend-dot bg-success"></div>
								<small class="text-muted">Завершено</small>
							</div>
							<div class="d-flex align-items-center gap-2">
								<div class="legend-dot bg-warning"></div>
								<small class="text-muted">Текущий</small>
							</div>
							<div class="d-flex align-items-center gap-2">
								<div class="legend-dot bg-primary"></div>
								<small class="text-muted">Следующий</small>
							</div>
							<div class="d-flex align-items-center gap-2">
								<div class="legend-dot bg-secondary"></div>
								<small class="text-muted">Заблокирован</small>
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

  <!-- Gamification Scripts -->
  <script>
	// Animate progress bars and rank roadmap on load
	document.addEventListener('DOMContentLoaded', function() {
		// Smooth scroll for rank roadmap to center current rank
		const roadmapScroll = document.querySelector('.rank-roadmap-scroll');
		if (roadmapScroll) {
			const currentRank = roadmapScroll.querySelector('.rank-current');
			if (currentRank) {
				setTimeout(() => {
					const containerWidth = roadmapScroll.offsetWidth;
					const elementLeft = currentRank.offsetLeft;
					const elementWidth = currentRank.offsetWidth;
					const scrollLeft = elementLeft - (containerWidth / 2) + (elementWidth / 2);

					roadmapScroll.scrollTo({
						left: Math.max(0, scrollLeft),
						behavior: 'smooth'
					});
				}, 500);
			}
		}

		// Animate progress bars with smooth transition
		const progressBars = document.querySelectorAll('.progress-bar');
		progressBars.forEach((bar, index) => {
			const width = bar.style.width;
			bar.style.width = '0%';
			setTimeout(() => {
				bar.style.width = width;
			}, 200 + (index * 100));
		});
	});
  </script>
</body>

</html>