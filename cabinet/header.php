<?php
ini_set('session.use_cookies', true);
ini_set('session.save_path', '/var/lib/php5/');
session_start();
include('db_connect.php');
require_once('constants.php');

if (!isset($_SESSION['login'])) {
	header('Location: login.php');
	die();
}
else {
	$login = mysql_escape_string($_SESSION['login']);
	$result = mysql_query("select * from users where login='".$login."'");
	if (mysql_num_rows($result) > 0) {
		$row = mysql_fetch_array($result);
	}
	else {
		header('Location: login.php');
		die();
	}
}

date_default_timezone_set('Asia/Almaty');
$date = date('Y-m-d H:i:s');

if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png'; else $avatar = '../assets/images/profile/user-2.jpg';

?>

<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $title ?> | Fenix International - лучшие продукции</title>
  <meta content="Fenix International - лучшие продукции" name="description" />
  <!-- Favicon icon-->
  <link rel="shortcut icon" type="image/png" href="../assets/images/fenix_fav.png" />

  <!-- Core Css -->
  <link rel="stylesheet" href="../assets/css/styles.css" />
  <link rel="stylesheet" href="../assets/libs/owl.carousel/dist/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="../assets/libs/sweetalert2/dist/sweetalert2.min.css">
</head>

<body>
  <div class="toast toast-onload align-items-center text-bg-secondary border-0" role="alert" aria-live="assertive" aria-atomic="true">
  </div>
  <!-- Preloader -->
  <div class="preloader">
    <img src="../assets/images/new_logo.png" height="100px" alt="loader" class="lds-ripple img-fluid" />
  </div>
  <div id="main-wrapper">
    <!-- Sidebar Start -->
    <aside class="left-sidebar with-vertical">
      <div><!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
        <!-- Sidebar scroll-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
          <!-----------Profile------------------>
          <div class="user-profile position-relative" style="background: url(../assets/images/backgrounds/user-info.jpg) no-repeat;">
            <!-- User profile image -->
            <div class="profile-img">
              <img src="<?= $avatar ?>" alt="user" class="w-100 rounded-circle overflow-hidden" />
            </div>
            <!-- User profile text-->
            <div class="profile-text hide-menu pt-1 dropdown">
              <a href="javascript:void(0)" class="dropdown-toggle u-dropdown w-100 text-white
                  d-block
                  position-relative
                " id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false"><?= $row['fio'] ?></a>
              <div class="dropdown-menu animated flipInY" aria-labelledby="dropdownMenuLink">
                <a class="dropdown-item d-flex gap-2" href="profile.php">
                  <i data-feather="user" class="feather-sm text-info "></i>
                  Профиль
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item d-flex gap-2" href="logout.php">
                  <i data-feather="log-out" class="feather-sm text-danger "></i>
                  Выйти
                </a>
              </div>
            </div>
          </div>
          <!-----------Profile End------------------>

          <ul id="sidebarnav">
            <!-- ---------------------------------- -->
            <!-- Home -->
            <!-- ---------------------------------- -->

            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Меню</span>
            </li>
            <!-- ---------------------------------- -->
            <!-- Dashboard -->
            <!-- ---------------------------------- -->
            <li class="sidebar-item">
              <a class="sidebar-link" href="index.php" id="get-url">
                <iconify-icon icon="solar:screencast-2-linear" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Бэк-Офис</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="plans.php">
                <iconify-icon icon="solar:tag-price-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Маркет</span>
              </a>
            </li>
			
            <li class="sidebar-item">
              <a class="sidebar-link" href="shop.php">
                <iconify-icon icon="solar:bag-4-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Магазин</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="orders.php">
                <iconify-icon icon="solar:reorder-broken" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Заказы</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="report.php">
                <iconify-icon icon="solar:chart-2-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Бонусы</span>
              </a>
            </li>
			<?php
			if ($_SESSION['login'] == '1') {
			?>
            <li class="sidebar-item">
              <a class="sidebar-link" href="statistics.php">
                <iconify-icon icon="solar:chart-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Статистика</span>
              </a>
            </li>
			<?php } ?>
			<li class="sidebar-item">
              <a class="sidebar-link" href="transfer.php">
                <iconify-icon icon="solar:round-transfer-vertical-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Переводы</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="withdraw.php">
                <iconify-icon icon="solar:round-transfer-diagonal-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Вывод</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="withdraw_b.php">
                <iconify-icon icon="solar:round-transfer-diagonal-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Вывод премий</span>
              </a>
            </li>
			<?php
			if ($_SESSION['login'] == '1') {
			?>
			<li class="sidebar-item">
              <a class="sidebar-link" href="withdraw_c.php">
                <iconify-icon icon="solar:round-transfer-diagonal-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Вывод кэшбека</span>
              </a>
            </li>
			<?php } ?>
			<li class="sidebar-item">
              <a class="sidebar-link" href="https://pay.kaspi.kz/pay/sneulxev">
                <iconify-icon icon="solar:qr-code-bold" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Kaspi QR</span>
              </a>
            </li>
			<?php
			if ($_SESSION['login'] == '1') {
			?>
            <li class="sidebar-item">
              <a class="sidebar-link" href="binary_transfer.php">
                <iconify-icon icon="solar:card-transfer-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Пополнить баланс</span>
              </a>
            </li>
			<li class="sidebar-item">
              <a class="sidebar-link" href="clients.php">
                <iconify-icon icon="solar:users-group-rounded-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Поиск партнера</span>
              </a>
            </li>
			<li class="sidebar-item">
              <a class="sidebar-link" href="clients_list.php">
                <iconify-icon icon="solar:users-group-rounded-bold" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Клиенты</span>
              </a>
            </li>
			<li class="sidebar-item">
              <a class="sidebar-link" href="balances.php">
                <iconify-icon icon="solar:bill-list-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Пополнения</span>
              </a>
            </li>
			<li class="sidebar-item">
              <a class="sidebar-link" href="check_rang.php">
                <iconify-icon icon="solar:checklist-bold-duotone" class="aside-icon"></iconify-icon>
                <span class="hide-menu">Проверка ранга и обьема</span>
              </a>
            </li>
			<?php } ?>
		  </ul>
        </nav>

        <!-- End Sidebar scroll-->
      </div>
    </aside>
    <!--  Sidebar End -->
    <div class="page-wrapper">
      <!--  Header Start -->
      <header class="topbar rounded-0 border-0 bg-primary">
        <div class="with-vertical"><!-- ---------------------------------- -->
          <!-- Start Vertical Layout Header -->
          <!-- ---------------------------------- -->
          <nav class="navbar navbar-expand-lg px-lg-0 px-3 py-0">
            <div class="d-none d-lg-block">
              <div class="brand-logo d-flex align-items-center justify-content-between">
                <a href="index.php" class="text-nowrap logo-img d-flex align-items-center gap-2">
                  <b class="logo-icon">
                    <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                    <!-- Dark Logo icon -->
                    <img src="../assets/images/fenix_fav.png" height="40px" alt="homepage" class="dark-logo" />
                  </b>
                  <!--End Logo icon -->
                  <!-- Logo text -->
                  <span class="logo-text text-white">
                    Fenix International
                  </span>
                </a>
              </div>
            </div>

            <ul class="navbar-nav gap-2">

              <li class="nav-item nav-icon-hover-bg rounded-circle">
                <a class="nav-link nav-icon-hover sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                  <iconify-icon icon="solar:list-bold"></iconify-icon>
                </a>
              </li>
            </ul>

            <div class="d-block d-lg-none">
              <div class="brand-logo d-flex align-items-center justify-content-between">
                <a href="index.php" class="text-nowrap logo-img d-flex align-items-center gap-2">
                  <b class="logo-icon">
                    <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                    <!-- Dark Logo icon -->
                    <img src="../assets/images/new_logo.png" height="70px" alt="homepage" class="dark-logo m-1" />
                  </b>
                  <!--End Logo icon -->
                </a>
              </div>
            </div>
            <ul class="navbar-nav flex-row  gap-2 align-items-center justify-content-center d-flex d-lg-none">
              <li class="nav-item dropdown nav-icon-hover-bg rounded-circle">
                <a class="navbar-toggler nav-link text-white nav-icon-hover border-0" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="">
                    <i class="ti ti-dots fs-7"></i>
                  </span>
                </a>
              </li>
            </ul>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
              <div class="d-flex align-items-center justify-content-between py-2 py-lg-0">
                
                <ul class="navbar-nav gap-2 flex-row ms-auto align-items-center justify-content-center">


                  <li class="nav-item nav-icon-hover-bg rounded-circle">
                    <a class="nav-link nav-icon-hover moon dark-layout" href="javascript:void(0)">
                      <iconify-icon icon="solar:moon-line-duotone" class="moon"></iconify-icon>
                    </a>
                    <a class="nav-link nav-icon-hover sun light-layout" href="javascript:void(0)">
                      <iconify-icon icon="solar:sun-2-line-duotone" class="sun"></iconify-icon>
                    </a>
                  </li>

                  <!-- ------------------------------- -->
                  <!-- start profile Dropdown -->
                  <!-- ------------------------------- -->
                  <li class="nav-item hover-dd dropdown">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" aria-expanded="false">
                      <img src="<?= $avatar ?>" alt="user" class="profile-pic rounded-circle round-30" />
                    </a>
                    <div class="dropdown-menu pt-0 content-dd overflow-hidden pt-0 dropdown-menu-end user-dd" aria-labelledby="drop2">
                      <div class="profile-dropdown position-relative" data-simplebar>
                        <div class=" py-3 border-bottom">
                          <div class="d-flex align-items-center px-3">
                            <img src="../assets/images/profile/user-2.jpg" class="rounded-circle round-50" alt="" />
                            <div class="ms-3">
                              <h5 class="mb-1 fs-4"><?= $row['fio'] ?></h5>
                            </div>
                          </div>
                        </div>
                        <div class="message-body pb-3">
                          <div class="px-3 pt-3">
                            <div class="h6 mb-0 dropdown-item py-8 px-3 rounded-2 link">
                              <a href="profile.php" class=" d-flex  align-items-center ">
                                Профиль
                              </a>
                            </div>
                            <div class="h6 mb-0 dropdown-item py-8 px-3 rounded-2 link">
                              <a href="logout.php" class=" d-flex  align-items-center ">
                                Выйти
                              </a>
                            </div>
                          </div>
                        </div>

                      </div>
                    </div>
                  </li>


                  <!-- ------------------------------- -->
                  <!-- end profile Dropdown -->
                  <!-- ------------------------------- -->
                </ul>
              </div>
            </div>
          </nav>
          <!-- ---------------------------------- -->
          <!-- End Vertical Layout Header -->
          <!-- ---------------------------------- -->

          <!-- ------------------------------- -->
          <!-- apps Dropdown in Small screen -->
          <!-- ------------------------------- -->
          <!--  Mobilenavbar -->
          <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="mobilenavbar" aria-labelledby="offcanvasWithBothOptionsLabel">
            <nav class="sidebar-nav scroll-sidebar">
              <div class="offcanvas-header justify-content-between">
                <a href="index.php" class="text-nowrap logo-img d-block">
                  <b class="logo-icon">
                    <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                    <!-- Dark Logo icon -->
                    <img src="../assets/images/new_logo.png" height="70px" alt="homepage">
                  </b>
                  <!--End Logo icon -->
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
              </div>
            </nav>
          </div>
        </div>
        <div class="app-header with-horizontal">
          <nav class="navbar navbar-expand-xl container-fluid">
            <ul class="navbar-nav gap-2 align-items-center">
              <li class="nav-item d-block d-xl-none">
                <a class="nav-link sidebartoggler ms-n3" id="sidebarCollapse" href="javascript:void(0)">
                  <iconify-icon icon="solar:hamburger-menu-line-duotone"></iconify-icon>
                </a>
              </li>
              <li class="nav-item d-none d-xl-block">
                <div class="brand-logo d-flex align-items-center justify-content-between">
                  <a href="index.php" class="text-nowrap logo-img d-flex align-items-center gap-2">
                    <b class="logo-icon">
                      <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                      <!-- Dark Logo icon -->
                      <img src="../assets/images/new_logo.png" height="70px" alt="homepage" class="dark-logo" />
                    </b>
                    <!--End Logo icon -->
                  </a>
                </div>
              </li>

              <li class="nav-item d-none d-lg-block search-box">
                <a class="nav-link nav-icon-hover d-none d-md-flex waves-effect waves-dark" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal">
                  <iconify-icon icon="solar:magnifer-linear"></iconify-icon>
                </a>
              </li>

              <li class="nav-item hover-dd d-none d-lg-block dropdown">
                <a class="nav-link nav-icon-hover" id="drop2" href="javascript:void(0)" aria-haspopup="true" aria-expanded="false">
                  <iconify-icon icon="solar:widget-3-line-duotone"></iconify-icon>
                </a>
              </li>
            </ul>


            <a class="navbar-toggler nav-icon-hover p-0 border-0 text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="p-2">
                <i class="ti ti-dots fs-7"></i>
              </span>
            </a>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
              <div class="d-flex align-items-center justify-content-between">
                <ul class="navbar-nav gap-2 flex-row ms-auto align-items-center justify-content-center">
                  <li class="nav-item nav-icon-hover-bg rounded-circle">
                    <a class="nav-link nav-icon-hover moon dark-layout" href="javascript:void(0)">
                      <iconify-icon icon="solar:moon-line-duotone" class="moon"></iconify-icon>
                    </a>
                    <a class="nav-link nav-icon-hover sun light-layout" href="javascript:void(0)">
                      <iconify-icon icon="solar:sun-2-line-duotone" class="sun"></iconify-icon>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </nav>
        </div>
      </header>
      <!--  Header End -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script>
var audio = new Audio('coin.mp3');
setInterval("checkUpdate()",10000); //poll every second


function checkUpdate()
{
	$.post("check_updates.php", { user_id: '<?= $row['id'] ?>', date_last: '<?= $row['active_time'] ?>' }, function(data, status)
    {
	   var res = data.toString();
       if (res=="true")
       {
          playSound();
		  console.log("sound played");
       }
	   console.log(res);
    });
}

function playSound()
{
    audio.play();
	$.post("notified_updates.php", { user_id: '<?= $row['id'] ?>' }, function(data, status)
    {
       console.log("notified");
    });
}
</script>
