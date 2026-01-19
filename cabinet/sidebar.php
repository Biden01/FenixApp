<!-- ========== Fenix Premium Sidebar ========== -->
<style>
/* Override default sidebar styles */
.app-menu.navbar-menu {
    width: 280px !important;
    min-height: 100vh;
    background: linear-gradient(180deg, #0a0a0a 0%, #121212 100%) !important;
    border-right: 1px solid rgba(218, 165, 32, 0.15) !important;
    box-shadow: 4px 0 30px rgba(0, 0, 0, 0.3) !important;
}

.navbar-brand-box {
    padding: 20px 16px !important;
    text-align: center;
    border-bottom: 1px solid rgba(218, 165, 32, 0.15) !important;
    background: transparent !important;
}

.navbar-brand-box .logo img {
    filter: brightness(1.1) drop-shadow(0 2px 10px rgba(218, 165, 32, 0.3));
    transition: all 0.3s ease;
}

.navbar-brand-box .logo:hover img {
    transform: scale(1.05);
    filter: brightness(1.2) drop-shadow(0 4px 20px rgba(218, 165, 32, 0.5));
}

/* Sidebar User Dropdown */
.sidebar-user {
    background: rgba(218, 165, 32, 0.08) !important;
    border: 1px solid rgba(218, 165, 32, 0.15) !important;
    border-radius: 12px !important;
    margin: 12px !important;
    padding: 4px !important;
    transition: all 0.3s ease !important;
}

.sidebar-user:hover {
    background: rgba(218, 165, 32, 0.15) !important;
    box-shadow: 0 4px 20px rgba(218, 165, 32, 0.2) !important;
}

.sidebar-user .btn {
    padding: 10px 12px !important;
}

.sidebar-user .header-profile-user {
    width: 44px !important;
    height: 44px !important;
    border: 2px solid #DAA520 !important;
    box-shadow: 0 0 15px rgba(218, 165, 32, 0.3) !important;
}

.sidebar-user-name-text {
    color: #ffffff !important;
    font-family: 'Montserrat', sans-serif !important;
    font-weight: 600 !important;
    font-size: 14px !important;
}

.sidebar-user-name-sub-text {
    color: rgba(255, 255, 255, 0.6) !important;
    font-size: 12px !important;
}

.sidebar-user-name-sub-text .ri-circle-fill {
    color: #2ecc71 !important;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* Menu Title */
.menu-title {
    padding: 20px 24px 10px !important;
    color: #DAA520 !important;
    font-family: 'Montserrat', sans-serif !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 1.5px !important;
    opacity: 0.9 !important;
}

/* Navigation Items */
.navbar-nav .nav-item {
    margin: 4px 12px !important;
    opacity: 0;
    animation: menuSlideIn 0.5s ease forwards;
}

.navbar-nav .nav-item:nth-child(1) { animation-delay: 0.1s; }
.navbar-nav .nav-item:nth-child(2) { animation-delay: 0.15s; }
.navbar-nav .nav-item:nth-child(3) { animation-delay: 0.2s; }
.navbar-nav .nav-item:nth-child(4) { animation-delay: 0.25s; }
.navbar-nav .nav-item:nth-child(5) { animation-delay: 0.3s; }
.navbar-nav .nav-item:nth-child(6) { animation-delay: 0.35s; }
.navbar-nav .nav-item:nth-child(7) { animation-delay: 0.4s; }
.navbar-nav .nav-item:nth-child(8) { animation-delay: 0.45s; }
.navbar-nav .nav-item:nth-child(9) { animation-delay: 0.5s; }
.navbar-nav .nav-item:nth-child(10) { animation-delay: 0.55s; }

@keyframes menuSlideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.navbar-nav .nav-link.menu-link {
    display: flex !important;
    align-items: center !important;
    gap: 14px !important;
    padding: 14px 16px !important;
    color: rgba(255, 255, 255, 0.7) !important;
    font-family: 'Montserrat', sans-serif !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    border-radius: 12px !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    position: relative !important;
    overflow: hidden !important;
    background: transparent !important;
}

.navbar-nav .nav-link.menu-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, #B8860B 0%, #FFD700 100%);
    border-radius: 0 3px 3px 0;
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.navbar-nav .nav-link.menu-link:hover {
    background: rgba(218, 165, 32, 0.12) !important;
    color: #ffffff !important;
    transform: translateX(4px);
}

.navbar-nav .nav-link.menu-link:hover::before {
    transform: scaleY(1);
}

.navbar-nav .nav-link.menu-link:hover i {
    color: #DAA520 !important;
    transform: scale(1.15);
}

.navbar-nav .nav-link.menu-link.active, 
.navbar-nav .nav-item.active > .nav-link.menu-link {
    background: linear-gradient(135deg, #B8860B 0%, #DAA520 50%, #FFD700 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 20px rgba(218, 165, 32, 0.4) !important;
}

.navbar-nav .nav-link.menu-link.active::before {
    display: none;
}

.navbar-nav .nav-link.menu-link i {
    font-size: 20px !important;
    width: 24px !important;
    text-align: center !important;
    color: rgba(255, 255, 255, 0.5) !important;
    transition: all 0.3s ease !important;
}

.navbar-nav .nav-link.menu-link.active i {
    color: #ffffff !important;
}

/* Scrollbar Styling */
#scrollbar::-webkit-scrollbar {
    width: 6px;
}

#scrollbar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

#scrollbar::-webkit-scrollbar-thumb {
    background: rgba(218, 165, 32, 0.3);
    border-radius: 3px;
}

#scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(218, 165, 32, 0.5);
}

/* Sidebar Background */
.sidebar-background {
    background: linear-gradient(180deg, rgba(218, 165, 32, 0.03) 0%, transparent 100%) !important;
}

/* Vertical Overlay */
.vertical-overlay {
    background: rgba(0, 0, 0, 0.7) !important;
    backdrop-filter: blur(4px);
}

/* Dropdown Menu Styling */
.sidebar-user .dropdown-menu {
    background: #1a1a1a !important;
    border: 1px solid rgba(218, 165, 32, 0.2) !important;
    border-radius: 12px !important;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5) !important;
    padding: 8px !important;
}

.sidebar-user .dropdown-item {
    color: rgba(255, 255, 255, 0.8) !important;
    border-radius: 8px !important;
    padding: 10px 16px !important;
    transition: all 0.2s ease !important;
}

.sidebar-user .dropdown-item:hover {
    background: rgba(218, 165, 32, 0.15) !important;
    color: #ffffff !important;
}

.sidebar-user .dropdown-header {
    color: #DAA520 !important;
    font-weight: 600 !important;
}

.sidebar-user .dropdown-divider {
    border-color: rgba(218, 165, 32, 0.15) !important;
}
</style>

<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index.php" class="logo logo-dark mt-1">
            <span class="logo-sm">
                <img src="assets/images/fenix_fav.png" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="assets/images/fenix_logo.png" alt="" height="60">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.php" class="logo logo-light mt-1">
            <span class="logo-sm">
                <img src="assets/images/fenix_fav.png" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="assets/images/fenix_logo.png" alt="" height="60">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>
    
    <!-- User Profile Section -->
    <div class="dropdown sidebar-user m-1 rounded">
        <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center gap-2">
                <img class="rounded-circle header-profile-user" src="assets/images/users/avatar-1.jpg" alt="Avatar">
                <span class="text-start">
                    <span class="d-block fw-medium sidebar-user-name-text"><?= isset($row['login']) ? $row['login'] : 'Пользователь' ?></span>
                    <span class="d-block fs-14 sidebar-user-name-sub-text">
                        <i class="ri ri-circle-fill fs-10 text-success align-baseline"></i> 
                        <span class="align-middle">Онлайн</span>
                    </span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <h6 class="dropdown-header">👋 Добро пожаловать!</h6>
            <a class="dropdown-item" href="profile.php">
                <i class="ri-user-line text-muted fs-16 align-middle me-2"></i>
                <span class="align-middle">Мой профиль</span>
            </a>
            <a class="dropdown-item" href="orders.php">
                <i class="ri-shopping-bag-line text-muted fs-16 align-middle me-2"></i>
                <span class="align-middle">Мои заказы</span>
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="report.php">
                <i class="ri-wallet-line text-muted fs-16 align-middle me-2"></i>
                <span class="align-middle">Баланс: <b style="color: #DAA520;"><?= isset($row['balance']) ? number_format($row['balance'], 0, '', ' ') : '0' ?> ₸</b></span>
            </a>
            <a class="dropdown-item" href="profile.php">
                <i class="ri-settings-3-line text-muted fs-16 align-middle me-2"></i>
                <span class="align-middle">Настройки</span>
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="logout.php" style="color: #e74c3c !important;">
                <i class="ri-logout-box-r-line fs-16 align-middle me-2"></i>
                <span class="align-middle">Выйти</span>
            </a>
        </div>
    </div>
    
    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Главное</span></li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="ri-dashboard-3-line"></i>
                        <span data-key="t-dashboards">Бэк-Офис</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?= basename($_SERVER['PHP_SELF']) == 'plans.php' ? 'active' : '' ?>" href="plans.php">
                        <i class="ri-store-2-line"></i>
                        <span data-key="t-dashboards">Маркет</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>" href="orders.php">
                        <i class="ri-shopping-bag-3-line"></i>
                        <span data-key="t-dashboards">Заказы</span>
                    </a>
                </li>
                
                <li class="menu-title"><span data-key="t-menu">Финансы</span></li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?= basename($_SERVER['PHP_SELF']) == 'report.php' ? 'active' : '' ?>" href="report.php">
                        <i class="ri-line-chart-line"></i>
                        <span data-key="t-dashboards">Бонусы</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?= basename($_SERVER['PHP_SELF']) == 'withdraw.php' ? 'active' : '' ?>" href="withdraw.php">
                        <i class="ri-bank-card-line"></i>
                        <span data-key="t-dashboards">Вывод средств</span>
                    </a>
                </li>
                
                <?php if (isset($_SESSION['login']) && $_SESSION['login'] == '1') { ?>
                <li class="menu-title"><span data-key="t-menu">Администратор</span></li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?= basename($_SERVER['PHP_SELF']) == 'binary_transfer.php' ? 'active' : '' ?>" href="binary_transfer.php">
                        <i class="ri-add-circle-line"></i>
                        <span data-key="t-dashboards">Пополнить баланс</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?= basename($_SERVER['PHP_SELF']) == 'clients.php' ? 'active' : '' ?>" href="clients.php">
                        <i class="ri-search-2-line"></i>
                        <span data-key="t-dashboards">Поиск партнера</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link <?= basename($_SERVER['PHP_SELF']) == 'balances.php' ? 'active' : '' ?>" href="balances.php">
                        <i class="ri-file-list-3-line"></i>
                        <span data-key="t-dashboards">Пополнения</span>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->

<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>

<!-- Load Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">