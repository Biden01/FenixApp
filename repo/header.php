<?php
session_start();
include('db_connect.php');

	//header("Location: comingsoon/index.html");
	//die();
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

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>RStar - маркетинговая компания качественных продукции</title>
    <meta name="description" content="BRILLIANT LIFE - маркетинговая компания качественных продукции">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Your website">

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/logo_rs_new.png">

    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

    <!-- Font Awesome CSS -->
    <link href="assets/font-awesome/css/all.css" rel="stylesheet" type="text/css" />

    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet" type="text/css" />

    <!-- BEGIN CSS for this page -->
    <link rel="stylesheet" type="text/css" href="assets/plugins/chart.js/Chart.min.css" />
    <link rel="stylesheet" type="text/css" href="assets/plugins/datatables/datatables.min.css" />
    <!-- END CSS for this page -->
	<!-- BEGIN CSS for this page -->
    <link href="assets/css/pricing-tables_last.css" rel="stylesheet" type="text/css" />
    <!-- END CSS for this page -->
</script>
</head>

<body class="adminbody">

    <div id="main">

        <!-- top bar navigation -->
        <div class="headerbar">

            <!-- LOGO -->
            <div class="headerbar-left">
                <a href="index.php" class="logo">
                    <img src="assets/images/rs_logo.png" width="150px">
                </a>
            </div>

            <nav class="navbar-custom">

                <ul class="list-inline float-right mb-0">

                    <li class="list-inline-item dropdown notif">
                        <a class="nav-link dropdown-toggle nav-user" data-toggle="dropdown" href="#" aria-haspopup="false" aria-expanded="false">
							<?php
							if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png';
							else $avatar = 'assets/images/avatars/avatar.png';
							?>
                            <img src="<?= $avatar ?>" alt="Profile image" class="avatar-rounded">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                            <!-- item-->
                            <div class="dropdown-item noti-title">
                                <h5 class="text-overflow">
                                    <small>Привет, <?= $_SESSION['login'] ?></small>
                                </h5>
                            </div>

                            <!-- item-->
                            <a href="profile.php" class="dropdown-item notify-item">
                                <i class="fas fa-id-card"></i>
                                <span>Профиль</span>
                            </a>

                            <!-- item-->
                            <a href="logout.php" class="dropdown-item notify-item">
                                <i class="fas fa-power-off"></i>
                                <span>Выйти</span>
                            </a>
                        </div>
                    </li>

                </ul>

                <ul class="list-inline menu-left mb-0">
                    <li class="float-left">
                        <button class="button-menu-mobile open-left">
                            <i class="fas fa-bars"></i>
                        </button>
                    </li>
                </ul>

            </nav>

        </div>
        <!-- End Navigation -->

        <!-- Left Sidebar -->
        <div class="left main-sidebar">

            <div class="sidebar-inner leftscroll">

                <div id="sidebar-menu">

                    <ul>
                        <li class="submenu">
                            <a href="index.php">
                                <i class="fas fa-bars"></i>
                                <span> Бэк-офис </span>
                            </a>
                        </li>
						
						<li class="submenu">
                            <a href="team.php">
                                <i class="fas fa-sitemap"></i>
                                <span> Моя команда </span>
                            </a>
                        </li>

                        <li class="submenu">
                            <a href="structure.php">
                                <i class="fas fa-users"></i>
                                <span> Бинар </span>
                            </a>
                        </li>
						<?php
						if ($_SESSION['login'] == 'admin') {
						?>
						<li class="submenu">
                            <a href="adamdar.php">
                                <i class="fas fa-search"></i>
                                <span> Поиск партнера </span>
                            </a>
                        </li>
						<?php } ?>
						<li class="submenu">
                            <a href="upgrade.php">
                                <i class="fas fa-upload"></i>
                                <span> Апгрэйд </span>
                            </a>
                        </li>
						
						<li class="submenu">
                            <a href="https://pay.kaspi.kz/pay/i8obnzjd">
                                <i class="fas fa-qrcode"></i>
                                <span> Оплата Kaspi QR </span>
                            </a>
                        </li>
						
						<li class="submenu">
                            <a href="https://pay.kaspi.kz/pay/i8obnzjd">
                                <i class="fas fa-credit-card"></i>
                                <span> Оплата Kaspi Red </span>
                            </a>
                        </li>
						
						<li class="submenu">
                            <a href="goods.php">
                                <i class="fas fa-shopping-bag"></i>
                                <span> Товар </span>
                            </a>
                        </li>
						
						<?php
						if ($login == 'admin') {
							echo '<li class="submenu">
									<a href="binary_transfer.php">
										<i class="fas fa-download"></i>
										<span> Отправить баланс </span>
									</a>
								</li>';	
						}
						?>
						
						<li class="submenu">
                            <a id="tables" href="#">
                                <i class="fas fa-table"></i>
                                <span> Отчеты </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul class="list-unstyled">
                                <li>
                                    <a href="team_history.php">Прогресс команды</a>
                                </li>
                                <li>
                                    <a href="finance.php">Мои доходы</a>
                                </li>
								<li>
                                    <a href="report.php">Все транзакции</a>
                                </li>
                            </ul>
                        </li>
						
						<li class="submenu">
                            <a href="withdraw.php">
                                <i class="fas fa-coins"></i>
                                <span> Вывод средств </span>
                            </a>
                        </li>
						
						<li class="submenu">
                            <a href="plans.php">
                                <i class="fas fa-list-alt"></i>
                                <span> Пакеты (Kazakhstan) </span>
                            </a>
                        </li>
						
						<li class="submenu">
                            <a href="plans2.php">
                                <i class="fas fa-list-alt"></i>
                                <span> Пакеты (Mongolia) </span>
                            </a>
                        </li>
						
						<li class="submenu">
                            <a href="binary_transfer.php">
                                <i class="fas fa-arrow-right"></i>
                                <span> Перевод </span>
                            </a>
                        </li>
						
						<li class="submenu">
                            <a href="profile.php">
                                <i class="fas fa-id-card"></i>
                                <span> Профиль </span>
                            </a>
                        </li>


                    </ul>

                    <div class="clearfix"></div>

                </div>

                <div class="clearfix"></div>

            </div>

        </div>
        <!-- End Sidebar -->