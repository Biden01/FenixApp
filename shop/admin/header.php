<?php
$cities = array('Выберите город','Алматы','Нур-Султан','Шымкент','Тараз','Атырау','Кызылорда','Актобе','Караганда','Павлодар','Талдыкорган','Актау','Уральск','Жезказган','Кокшетау','Петропавловск','Усть-Каменогорск','Семей');
?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>AI Shop - интернет магазин нового формата</title>

        <!-- Bootstrap Core CSS -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>

    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <div class="navbar-header">
                    <a class="navbar-brand" href="index.php">AI Shop</a>
                </div>

                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>


                <ul class="nav navbar-right navbar-top-links">
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="fa fa-user fa-fw"></i> <?= $row['phone'] ?> <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-user">
                            <li>
                                <a href="profile.php"><i class="fa fa-user fa-fw"></i> Профиль</a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Выйти</a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <!-- /.navbar-top-links -->
            </nav>

            <aside class="sidebar navbar-default" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="active">
							<a href="index.php"> <i class="fa fa-dashboard fa-fw"></i>Личный кабинет </a>
						</li>
						<li class="active">
							<a href="../index.php"> <i class="fa fa-building fa-fw"></i>Главный магазин </a>
						</li>
						<li>
							<a href="purchases.php"> <i class="fa fa-shopping-bag fa-fw"></i>Покупки</a>
						</li>
						<li>
							<a href="structure.php"> <i class="fa fa-users fa-fw"></i>Структура</a>
						</li>
						<li>
							<a href="report.php"> <i class="fa fa-bar-chart fa-fw"></i>Транзакции</a>
						</li>
						<?php
						if ($_SESSION['login'] == '1') {
						?>
						<li>
							<a href="categories.php"><i class="fa fa-folder fa-fw"></i>Категории</a>
						</li>
						<li>
							<a href="products.php"><i class="fa fa-shopping-cart fa-fw"></i>Товары</a>
						</li>
						<?php } ?>
						<li>
							<a href="profile.php"> <i class="fa fa-tasks fa-fw"></i>Изменить Данные</a>
						</li>
						<li>
							<a href="logout.php"> <i class="fa fa-sign-out fa-fw"></i>Выйти</a>
						</li>
                    </ul>
                </div>
            </aside>
            <!-- /.sidebar -->