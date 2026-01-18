<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index.php" class="logo logo-dark mt-1">
            <span class="logo-sm">
                <img src="assets/images/ab_favicon.png" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="assets/images/ab_logo.png" alt="" height="80">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.php" class="logo logo-light mt-1">
            <span class="logo-sm">
                <img src="assets/images/ab_favicon.png" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="assets/images/ab_logo.png" alt="" height="80">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>
    
    <div class="dropdown sidebar-user m-1 rounded">
        <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center gap-2">
                <img class="rounded header-profile-user" src="assets/images/users/avatar-1.jpg" alt="Header Avatar">
                <span class="text-start">
                    <span class="d-block fw-medium sidebar-user-name-text"><?= $row['login'] ?></span>
                    <span class="d-block fs-14 sidebar-user-name-sub-text"><i class="ri ri-circle-fill fs-10 text-success align-baseline"></i> <span class="align-middle">Online</span></span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <!-- item-->
            <h6 class="dropdown-header">Welcome Anna!</h6>
            <a class="dropdown-item" href="pages-profile.html"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Profile</span></a>
            <a class="dropdown-item" href="apps-chat.html"><i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Messages</span></a>
            <a class="dropdown-item" href="apps-tasks-kanban.html"><i class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Taskboard</span></a>
            <a class="dropdown-item" href="pages-faqs.html"><i class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Help</span></a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="pages-profile.html"><i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Balance : <b>$5971.67</b></span></a>
            <a class="dropdown-item" href="pages-profile-settings.html"><span class="badge bg-success-subtle text-success mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a>
            <a class="dropdown-item" href="auth-lockscreen-basic.html"><i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Lock screen</span></a>
            <a class="dropdown-item" href="auth-logout-basic.html"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
        </div>
    </div>
    <div id="scrollbar">
        <div class="container-fluid">


            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Меню</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="index.php">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Бэк-Офис</span>
                    </a>
                </li> <!-- end Dashboard Menu -->
                <li class="nav-item">
                    <a class="nav-link menu-link" href="plans.php">
                        <i class="ri-shopping-cart-fill"></i> <span data-key="t-dashboards">Маркет</span>
                    </a>
                </li>
				<li class="nav-item">
                    <a class="nav-link menu-link" href="orders.php">
                        <i class="ri-shopping-bag-fill"></i> <span data-key="t-dashboards">Заказы</span>
                    </a>
                </li>
				<li class="nav-item">
                    <a class="nav-link menu-link" href="report.php">
                        <i class="ri-bar-chart-2-fill"></i> <span data-key="t-dashboards">Бонусы</span>
                    </a>
                </li>
				<li class="nav-item">
                    <a class="nav-link menu-link" href="withdraw.php">
                        <i class="ri-contract-right-fill"></i> <span data-key="t-dashboards">Вывод</span>
                    </a>
                </li>
				<?php
				if ($_SESSION['login'] == '1') {
				?>
				<li class="nav-item">
                    <a class="nav-link menu-link" href="binary_transfer.php">
                        <i class="ri-share-2-fill"></i> <span data-key="t-dashboards">Пополнить баланс</span>
                    </a>
                </li>
				<li class="nav-item">
                    <a class="nav-link menu-link" href="clients.php">
                        <i class="ri-search-fill"></i> <span data-key="t-dashboards">Поиск партнера</span>
                    </a>
                </li>
				<li class="nav-item">
                    <a class="nav-link menu-link" href="balances.php">
                        <i class="ri-grid-fill"></i> <span data-key="t-dashboards">Пополнения</span>
                    </a>
                </li>
				<?php } ?>
            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>