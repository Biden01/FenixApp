<?php
session_start();
include("admin/db_connect.php");
?>

<!DOCTYPE html>
<html lang="ru" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <title>Fenix Shop - Премиум интернет-магазин</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Fenix International Shop - интернет-магазин натуральной косметики и витаминов" name="keywords">
    <meta content="Fenix International Shop - интернет-магазин натуральной косметики и витаминов" name="description">

    <!-- Favicon -->
    <link href="../assets/images/fenix_fav.png" rel="icon">

    <!-- Google Web Fonts - Raleway + Lato -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;500;600;700;800&family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Premium Theme Stylesheet -->
    <link href="css/custom.css" rel="stylesheet">
</head>

<body>

<!-- Theme Toggle Button -->
<button class="theme-toggle-shop" onclick="toggleShopTheme()" title="Переключить тему">
  <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
  </svg>
  <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
  </svg>
</button>

<script>

function quantityPlus(elem) {
	var id = parseInt(elem.id);
	var elem = document.getElementById("qty_"+id);
	elem.value = parseInt(elem.value) + 1;
	cartAction('add', id);
}

function quantityMinus(elem) {
	var id = parseInt(elem.id);
	var elem = document.getElementById("qty_"+id);
	if (elem.value > 1) elem.value = parseInt(elem.value) - 1;
	cartAction('add', id);
}

function cartAction(action,product_code) {
var queryString = "";
	if(action != "") {
		switch(action) {
			case "add":
				var elem = document.getElementById("qty_"+product_code);
				var quantity = 1;
				if (elem != null) quantity = elem.value;
				queryString = 'action='+action+'&code='+ product_code+'&quantity='+quantity;
			break;
			case "remove":
				queryString = 'action='+action+'&code='+ product_code;
			break;
			case "empty":
				queryString = 'action='+action;
			break;
		}
	}
	jQuery.ajax({
	url: "ajax_action.php",
	data:queryString,
	type: "POST",
	success:function(data){
		$("#cart-item").html(data);
		if(action != "") {
			switch(action) {
				case "add":
					$("#add_"+product_code).hide();
					$("#added_"+product_code).show();
					var dataDiv = document.getElementById("added_"+product_code);
					if(dataDiv.style.visibility == "hidden")
					{
					dataDiv.style.visibility = "visible";
					}
					else
					{
					dataDiv.style.visibility = "hidden";
					}
				break;
				case "remove":
					$("#add_"+product_code).show();
					$("#added_"+product_code).hide();
					location.reload();
				break;
				case "empty":
					$(".btnAddAction").show();
					$(".btnAdded").hide();
					location.reload();
				break;
			}
		}
	},
	error:function (){}
	});
}

function toggleCart()
{
	var dataDiv = document.getElementById("cart-item");
	if(dataDiv.style.visibility == "hidden")
	{
	dataDiv.style.visibility = "visible";
	}
	else
	{
	dataDiv.style.visibility = "hidden";
	}
}
</script>

    <!-- Topbar Start -->
    <div class="container-fluid">
        <div class="row bg-secondary py-2 px-xl-5">
            <div class="col-lg-6 d-none d-lg-block">
                <div class="d-inline-flex align-items-center h-100">
                    <a class="text-body mr-3" href="oferta_web.pdf"><i class="fas fa-file-contract mr-2"></i>Оферта</a>
                    <a class="text-body mr-3" href="cloudpayments.php"><i class="fas fa-credit-card mr-2"></i>Платежи</a>
                    <a class="text-body mr-3" href="contact.php"><i class="fas fa-envelope mr-2"></i>Контакты</a>
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <div class="btn-group">
                        <?php
                        if (isset($_SESSION['phone'])) {
                        ?>
                        <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">
                            <i class="fas fa-user mr-2"></i>ID: <?= $_SESSION['phone'] ?>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a href="../cabinet/index.php" class="dropdown-item" type="button"><i class="fas fa-tachometer-alt mr-2"></i>Бэк-офис</a>
                            <a href="../cabinet/logout.php" class="dropdown-item" type="button"><i class="fas fa-sign-out-alt mr-2"></i>Выйти</a>
                        </div>
                        <?php
                        }
                        else {
                        ?>
                        <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">
                            <i class="fas fa-user mr-2"></i>Аккаунт
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a href="../cabinet/login.php" class="dropdown-item" type="button"><i class="fas fa-sign-in-alt mr-2"></i>Войти</a>
                            <a href="../cabinet/register.php" class="dropdown-item" type="button"><i class="fas fa-user-plus mr-2"></i>Регистрация</a>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="d-inline-flex align-items-center d-block d-lg-none">
                    <a href="cart.php" class="btn px-0 ml-2">
                        <i class="fas fa-shopping-cart" style="color: var(--gold);"></i>
                        <span class="badge badge-primary rounded-circle" style="padding: 5px 8px;"><?= count($_SESSION['cart_item']) ?></span>
                    </a>
                </div>
            </div>
        </div>
        <div class="row align-items-center bg-light py-3 px-xl-5 d-none d-lg-flex">
            <div class="col-lg-4">
                <a href="../front/index.html" class="text-decoration-none">
                    <img src="../assets/images/new_logo.png" width="100px" alt="Fenix International">
                </a>
            </div>
            <div class="col-lg-4 col-6 text-left">
                <form action="shop.php" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Поиск товаров...">
                        <div class="input-group-append">
                            <button class="input-group-text bg-transparent text-primary" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 text-right">
                <p class="m-0" style="color: var(--gold);"><i class="fas fa-phone-alt mr-2"></i>+7 707 449 5649</p>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid bg-dark mb-30">
        <div class="row px-xl-5">
            <div class="col-lg-3 d-lg-block d-none">
                <a class="btn d-flex align-items-center justify-content-between w-100" data-toggle="collapse" href="#navbar-vertical" style="height: 65px; padding: 0 30px; background: var(--gold-gradient); color: #0a0a0a;">
                    <h6 class="m-0" style="color: #0a0a0a;"><i class="fa fa-bars mr-2"></i>Категории</h6>
                    <i class="fa fa-angle-down" style="color: #0a0a0a;"></i>
                </a>
                <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0" id="navbar-vertical" style="width: calc(100% - 30px); z-index: 999; background: var(--bg-surface); border: 1px solid var(--border-color);">
                    <div class="navbar-nav w-100">
                        <?php
                        $resc = mysql_query("select * from category");
                        while ($rowc = mysql_fetch_array($resc)) {
                            echo '<a href="shop.php?category_id='.$rowc['id'].'" class="nav-item nav-link">'.$rowc['name'].'</a>';
                        }
                        ?>
                    </div>
                </nav>
            </div>
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">
                    <a href="../front/index.html" class="text-decoration-none d-block d-lg-none">
                        <img src="../assets/images/new_logo.png" width="100px" alt="Fenix International">
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="index.php" class="nav-item nav-link active">Главная</a>
                            <a href="shop.php" class="nav-item nav-link">Магазин</a>
                            <a href="cart.php" class="nav-item nav-link">Корзина</a>
                            <a href="contact.php" class="nav-item nav-link">Контакты</a>
                        </div>
                        <div class="navbar-nav ml-auto py-0 d-none d-lg-block">
                            <a href="cart.php" class="btn px-0 ml-3">
                                <i class="fas fa-shopping-cart" style="color: var(--gold); font-size: 20px;"></i>
                                <span class="badge badge-primary rounded-circle ml-1" style="padding: 6px 10px;"><?= count($_SESSION['cart_item']) ?></span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->
