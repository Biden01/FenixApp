<?php
require_once('db_connect.php');
require_once('constants.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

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

<script>
    // Theme Loader - prevents flash of unstyled content
    // Ported from front/index.html
    (function() {
        const theme = localStorage.getItem('fenix-theme') || 'dark';
        document.documentElement.setAttribute('data-bs-theme', theme);
        // Also set data-theme for compatibility with front styles
        document.documentElement.setAttribute('data-theme', theme);
    })();
</script>

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $title ?> | Fenix International - лучшие продукции</title>
  <meta content="Fenix International - лучшие продукции" name="description" />
  <!-- Favicon icon-->
  <link rel="shortcut icon" type="image/png" href="../assets/images/fenix_fav.png" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Remix Icons -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

  <!-- Core Css -->
  <link rel="stylesheet" href="../assets/css/styles.css" />
  <link rel="stylesheet" href="../assets/libs/owl.carousel/dist/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="../assets/libs/sweetalert2/dist/sweetalert2.min.css">
  
  <!-- Fenix Premium Design -->
  <link rel="stylesheet" href="../assets/css/fenix-premium.css" />
  <link rel="stylesheet" href="../assets/css/fenix-cabinet.css?v=<?= time() ?>_v2" />
  <style>
    /* CRITICAL STYLE OVERRIDES FOR THEME VISIBILITY */
    /* Logo Visibility Control */
    [data-bs-theme="dark"] .logo-img img,
    [data-bs-theme="dark"] .logo-icon img,
    [data-bs-theme="dark"] .dark-logo {
        /* Invert colors to make black logo white in dark mode */
        filter: invert(1) brightness(200%) drop-shadow(0 0 5px rgba(255, 215, 0, 0.2)) !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: inline-block !important;
    }
    
    [data-bs-theme="light"] .logo-img img,
    [data-bs-theme="light"] .logo-icon img,
    [data-bs-theme="light"] .dark-logo {
        filter: none !important;
        visibility: visible !important;
        display: inline-block !important;
    }
    
    /* Navigation Icons Color */
    [data-bs-theme="dark"] .topbar .nav-link,
    [data-bs-theme="dark"] .sidebartoggler,
    [data-bs-theme="dark"] iconify-icon {
        color: #ffffff !important;
    }

    [data-bs-theme="light"] .topbar .nav-link,
    [data-bs-theme="light"] .sidebartoggler,
    [data-bs-theme="light"] iconify-icon {
        color: #2c3e50 !important;
    }
    
    /* Theme Toggle Button Visibility - CSS Driven to prevent FOUC */
    [data-bs-theme="dark"] .moon.dark-layout { display: none !important; }
    [data-bs-theme="dark"] .sun.light-layout { display: block !important; }
    
    [data-bs-theme="light"] .moon.dark-layout { display: block !important; }
    [data-bs-theme="light"] .sun.light-layout { display: none !important; }
    
    .logo-img img {
        transition: none !important; /* Remove transition to avoid blending state */
    }

    /* ============================================ */
    /* TABLE THEME SYSTEM - CRITICAL FIX */
    /* ============================================ */

    /* Dark Theme Tables */
    [data-bs-theme="dark"] .table-dark {
        --bs-table-bg: #1a1d29 !important;
        --bs-table-striped-bg: #1f2232 !important;
        --bs-table-hover-bg: #242838 !important;
        --bs-table-color: #ffffff !important;
        --bs-table-border-color: rgba(218, 165, 32, 0.15) !important;
        color: #ffffff !important;
    }

    [data-bs-theme="dark"] .table-dark tbody tr {
        background-color: #1a1d29 !important;
        color: #ffffff !important;
    }

    [data-bs-theme="dark"] .table-dark tbody td {
        color: #ffffff !important;
        border-color: rgba(218, 165, 32, 0.1) !important;
    }

    [data-bs-theme="dark"] .table-light {
        --bs-table-bg: #2a2d3a !important;
        --bs-table-color: #DAA520 !important;
        background-color: #2a2d3a !important;
        color: #DAA520 !important;
    }

    [data-bs-theme="dark"] .table-light th {
        background-color: #2a2d3a !important;
        color: #DAA520 !important;
        border-color: rgba(218, 165, 32, 0.3) !important;
    }

    /* Light Theme Tables */
    [data-bs-theme="light"] .table-dark {
        --bs-table-bg: #f8f9fa !important;
        --bs-table-striped-bg: #e9ecef !important;
        --bs-table-hover-bg: #dee2e6 !important;
        --bs-table-color: #212529 !important;
        --bs-table-border-color: rgba(218, 165, 32, 0.2) !important;
        color: #212529 !important;
    }

    [data-bs-theme="light"] .table-dark tbody tr {
        background-color: #ffffff !important;
        color: #212529 !important;
    }

    [data-bs-theme="light"] .table-dark tbody td {
        color: #212529 !important;
        border-color: rgba(218, 165, 32, 0.15) !important;
    }

    [data-bs-theme="light"] .table-light {
        --bs-table-bg: #fff9e6 !important;
        --bs-table-color: #856404 !important;
        background-color: #fff9e6 !important;
        color: #856404 !important;
    }

    [data-bs-theme="light"] .table-light th {
        background-color: #fff9e6 !important;
        color: #856404 !important;
        border-color: rgba(218, 165, 32, 0.3) !important;
        font-weight: 700 !important;
    }

    /* Backgrounds for table containers */
    [data-bs-theme="dark"] .bg-dark {
        background-color: #1a1d29 !important;
    }

    [data-bs-theme="light"] .bg-dark {
        background-color: #f8f9fa !important;
    }

    /* Form controls in tables */
    [data-bs-theme="dark"] .form-control.bg-dark {
        background-color: #2a2d3a !important;
        color: #ffffff !important;
        border-color: rgba(218, 165, 32, 0.3) !important;
    }

    [data-bs-theme="light"] .form-control.bg-dark {
        background-color: #ffffff !important;
        color: #212529 !important;
        border-color: #ced4da !important;
    }

    /* Text color overrides */
    [data-bs-theme="dark"] .text-white {
        color: #ffffff !important;
    }

    [data-bs-theme="light"] .text-white {
        color: #212529 !important;
    }

    [data-bs-theme="dark"] .text-dark {
        color: #ffffff !important;
    }

    [data-bs-theme="light"] .text-dark {
        color: #212529 !important;
    }

    /* Card headers */
    [data-bs-theme="dark"] .card-title.text-white {
        color: #DAA520 !important;
    }

    [data-bs-theme="light"] .card-title.text-white {
        color: #856404 !important;
    }

    /* Badges visibility */
    .badge {
        font-weight: 600 !important;
    }

    /* Table specific text colors */
    [data-bs-theme="dark"] .table .text-muted {
        color: #adb5bd !important;
    }

    [data-bs-theme="light"] .table .text-muted {
        color: #6c757d !important;
    }

    [data-bs-theme="dark"] .table .text-warning {
        color: #DAA520 !important;
    }

    [data-bs-theme="light"] .table .text-warning {
        color: #856404 !important;
    }

    [data-bs-theme="dark"] .table .fw-medium,
    [data-bs-theme="dark"] .table .fw-bold {
        color: #ffffff !important;
    }

    [data-bs-theme="light"] .table .fw-medium,
    [data-bs-theme="light"] .table .fw-bold {
        color: #212529 !important;
    }

    /* Card backgrounds */
    [data-bs-theme="dark"] .card {
        background-color: transparent !important;
    }

    [data-bs-theme="light"] .card {
        background-color: #ffffff !important;
        border: 1px solid rgba(218, 165, 32, 0.2) !important;
    }

    [data-bs-theme="dark"] .card-header {
        background-color: transparent !important;
    }

    [data-bs-theme="light"] .card-header {
        background-color: #fff9e6 !important;
    }

    /* Card body dark background */
    [data-bs-theme="dark"] .card-body.bg-dark {
        background-color: #1a1d29 !important;
    }

    [data-bs-theme="light"] .card-body.bg-dark {
        background-color: #f8f9fa !important;
    }

    /* Border utilities */
    [data-bs-theme="light"] .border-warning {
        border-color: rgba(218, 165, 32, 0.4) !important;
    }

    /* Title colors */
    [data-bs-theme="light"] h5.text-white,
    [data-bs-theme="light"] .card-title {
        color: #856404 !important;
    }

    /* ============================================ */
    /* TABLE SEARCH & PAGINATION SYSTEM */
    /* ============================================ */

    /* Search box styling */
    .table-search-container {
        margin-bottom: 1rem;
    }

    .table-search-container .input-group-text {
        background-color: var(--bs-body-bg);
        border-color: rgba(218, 165, 32, 0.25);
    }

    [data-bs-theme="dark"] .table-search-container .form-control {
        background-color: #2a2d3a !important;
        color: #ffffff !important;
        border-color: rgba(218, 165, 32, 0.25) !important;
    }

    [data-bs-theme="light"] .table-search-container .form-control {
        background-color: #ffffff !important;
        color: #212529 !important;
        border-color: rgba(218, 165, 32, 0.3) !important;
    }

    .table-search-container .form-control:focus {
        border-color: var(--gold-primary) !important;
        box-shadow: 0 0 0 0.2rem rgba(218, 165, 32, 0.25) !important;
    }

    /* Table counter */
    .table-counter {
        padding: 0.5rem 0;
        text-align: center;
    }

    [data-bs-theme="dark"] .table-counter {
        color: #adb5bd !important;
    }

    [data-bs-theme="light"] .table-counter {
        color: #6c757d !important;
    }

    .table-counter strong {
        color: var(--gold-primary) !important;
    }

    /* Row fade-in animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fadeIn 0.3s ease-out;
    }

    /* Loading indicator */
    #table-loading-indicator {
        padding: 1rem;
        text-align: center;
    }

    [data-bs-theme="dark"] #table-loading-indicator .text-muted {
        color: #adb5bd !important;
    }

    [data-bs-theme="light"] #table-loading-indicator .text-muted {
        color: #6c757d !important;
    }

    /* Make table-responsive scrollable with max-height */
    .table-responsive {
        max-height: 600px;
        overflow-y: auto;
        position: relative;
    }

    /* Custom scrollbar for tables */
    .table-responsive::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    [data-bs-theme="dark"] .table-responsive::-webkit-scrollbar-track {
        background: #1a1d29;
    }

    [data-bs-theme="light"] .table-responsive::-webkit-scrollbar-track {
        background: #f8f9fa;
    }

    [data-bs-theme="dark"] .table-responsive::-webkit-scrollbar-thumb {
        background: rgba(218, 165, 32, 0.3);
        border-radius: 4px;
    }

    [data-bs-theme="light"] .table-responsive::-webkit-scrollbar-thumb {
        background: rgba(218, 165, 32, 0.4);
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: var(--gold-primary);
    }

    /* ============================================ */
    /* ENHANCED TABLE VISUALS */
    /* ============================================ */

    /* Table hover effects */
    .table-hover tbody tr {
        transition: all 0.2s ease;
    }

    [data-bs-theme="dark"] .table-hover tbody tr:hover {
        background-color: rgba(218, 165, 32, 0.08) !important;
        transform: translateX(2px);
        box-shadow: -3px 0 0 var(--gold-primary);
    }

    [data-bs-theme="light"] .table-hover tbody tr:hover {
        background-color: rgba(218, 165, 32, 0.1) !important;
        transform: translateX(2px);
        box-shadow: -3px 0 0 var(--gold-primary);
    }

    /* Badge improvements */
    .badge {
        padding: 0.35em 0.65em;
        font-weight: 600;
        font-size: 0.85em;
        letter-spacing: 0.3px;
    }

    /* Button improvements in tables */
    .table .btn {
        transition: all 0.2s ease;
        font-weight: 500;
    }

    .table .btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .table .btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Card title with icons */
    .card-title i {
        opacity: 0.8;
    }

    /* Striped table effect (optional) */
    [data-bs-theme="dark"] .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(255, 255, 255, 0.02);
    }

    [data-bs-theme="light"] .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, 0.02);
    }

    /* Loading state improvements */
    .table tbody tr td .spinner-border {
        margin: 0 auto;
    }

    /* Empty state */
    .table tbody tr td[colspan] {
        font-style: italic;
        opacity: 0.7;
    }

    /* Improved button groups */
    .btn-group .btn {
        position: relative;
    }

    .btn-group .btn.active {
        z-index: 1;
        font-weight: 600;
    }

    /* Table cell text colors for better readability */
    [data-bs-theme="dark"] .table td {
        color: rgba(255, 255, 255, 0.9) !important;
    }

    [data-bs-theme="light"] .table td {
        color: rgba(0, 0, 0, 0.87) !important;
    }

    /* Status badge color fixes */
    [data-bs-theme="dark"] .badge.bg-warning {
        color: #000 !important;
    }

    [data-bs-theme="light"] .badge.bg-warning {
        color: #000 !important;
    }

    /* Card improvements */
    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    /* Alert improvements */
    .alert {
        border-radius: 8px;
        border-left: 4px solid;
    }

    .alert-success {
        border-left-color: #10b981;
    }

    .alert-danger {
        border-left-color: #ef4444;
    }

    .alert-warning {
        border-left-color: var(--gold-primary);
    }

    .alert-info {
        border-left-color: #3b82f6;
    }

    /* ============================================ */
    /* PREMIUM TABLE DESIGN IMPROVEMENTS */
    /* ============================================ */

    /* Modern card design */
    .card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    [data-bs-theme="dark"] .card {
        background: linear-gradient(135deg, #1a1d29 0%, #1f2232 100%);
        border: 1px solid rgba(218, 165, 32, 0.15);
    }

    [data-bs-theme="light"] .card {
        background: #ffffff;
        border: 1px solid rgba(218, 165, 32, 0.2);
    }

    /* Premium card header */
    .card-header {
        padding: 1.25rem 1.5rem;
        border: none;
        backdrop-filter: blur(10px);
    }

    [data-bs-theme="dark"] .card-header {
        background: rgba(42, 45, 58, 0.5) !important;
        border-bottom: 1px solid rgba(218, 165, 32, 0.2) !important;
    }

    [data-bs-theme="light"] .card-header {
        background: linear-gradient(135deg, #fff9e6 0%, #fffbf0 100%) !important;
        border-bottom: 1px solid rgba(218, 165, 32, 0.25) !important;
    }

    .card-header .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    [data-bs-theme="dark"] .card-header .card-title {
        color: #FFD700 !important;
    }

    [data-bs-theme="light"] .card-header .card-title {
        color: #856404 !important;
    }

    .card-header .card-title i {
        font-size: 1.3rem;
        opacity: 0.9;
    }

    /* Modern table header */
    .table thead th {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 1rem 1rem;
        border: none;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    [data-bs-theme="dark"] .table thead th {
        background: linear-gradient(135deg, #2a2d3a 0%, #32364a 100%) !important;
        color: #FFD700 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    [data-bs-theme="light"] .table thead th {
        background: linear-gradient(135deg, #fff9e6 0%, #fffbf0 100%) !important;
        color: #856404 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    /* Table cell improvements */
    .table tbody td {
        padding: 1rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid;
        font-size: 0.9rem;
    }

    [data-bs-theme="dark"] .table tbody td {
        border-color: rgba(218, 165, 32, 0.08) !important;
    }

    [data-bs-theme="light"] .table tbody td {
        border-color: rgba(218, 165, 32, 0.12) !important;
    }

    /* Enhanced hover effect */
    [data-bs-theme="dark"] .table-hover tbody tr:hover {
        background: linear-gradient(90deg, rgba(218, 165, 32, 0.08) 0%, rgba(218, 165, 32, 0.04) 100%) !important;
        transform: translateX(0);
        box-shadow: inset 3px 0 0 var(--gold-primary);
        cursor: pointer;
    }

    [data-bs-theme="light"] .table-hover tbody tr:hover {
        background: linear-gradient(90deg, rgba(218, 165, 32, 0.12) 0%, rgba(218, 165, 32, 0.06) 100%) !important;
        transform: translateX(0);
        box-shadow: inset 3px 0 0 var(--gold-primary);
        cursor: pointer;
    }

    /* Premium badge styling */
    .badge {
        padding: 0.4em 0.8em;
        font-weight: 600;
        font-size: 0.8em;
        letter-spacing: 0.5px;
        border-radius: 6px;
        text-transform: capitalize;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .badge.bg-info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
        color: #ffffff !important;
    }

    .badge.bg-primary {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%) !important;
        color: #ffffff !important;
    }

    .badge.bg-warning {
        background: linear-gradient(135deg, #FFD700 0%, #DAA520 100%) !important;
        color: #000000 !important;
    }

    .badge.bg-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        color: #ffffff !important;
    }

    /* Premium button styling */
    .table .btn {
        padding: 0.4rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 6px;
        border: none;
        transition: all 0.3s ease;
        text-transform: capitalize;
        letter-spacing: 0.3px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .table .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
    }

    .table .btn-success:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .table .btn i {
        font-size: 1rem;
    }

    /* Table container improvements */
    .table-responsive {
        border-radius: 0 0 12px 12px;
        position: relative;
    }

    [data-bs-theme="dark"] .table-responsive {
        background: #1a1d29;
    }

    [data-bs-theme="light"] .table-responsive {
        background: #ffffff;
    }

    /* Scrollbar premium styling */
    .table-responsive::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    [data-bs-theme="dark"] .table-responsive::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 4px;
    }

    [data-bs-theme="light"] .table-responsive::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.05);
        border-radius: 4px;
    }

    [data-bs-theme="dark"] .table-responsive::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, rgba(218, 165, 32, 0.4) 0%, rgba(218, 165, 32, 0.6) 100%);
        border-radius: 4px;
    }

    [data-bs-theme="light"] .table-responsive::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, rgba(218, 165, 32, 0.5) 0%, rgba(218, 165, 32, 0.7) 100%);
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: var(--gold-primary);
    }

    /* Search box premium styling */
    .table-search-container {
        padding: 1rem 1.5rem;
        position: sticky;
        top: 0;
        z-index: 9;
        backdrop-filter: blur(10px);
    }

    [data-bs-theme="dark"] .table-search-container {
        background: rgba(26, 29, 41, 0.95);
        border-bottom: 1px solid rgba(218, 165, 32, 0.15);
    }

    [data-bs-theme="light"] .table-search-container {
        background: rgba(255, 255, 255, 0.95);
        border-bottom: 1px solid rgba(218, 165, 32, 0.2);
    }

    .table-search-box {
        position: relative;
    }

    .table-search-box input {
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        border-radius: 8px;
        border: 1px solid;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        width: 100%;
    }

    [data-bs-theme="dark"] .table-search-box input {
        background: #2a2d3a;
        border-color: rgba(218, 165, 32, 0.2);
        color: #ffffff;
    }

    [data-bs-theme="light"] .table-search-box input {
        background: #ffffff;
        border-color: rgba(218, 165, 32, 0.3);
        color: #212529;
    }

    .table-search-box input:focus {
        outline: none;
        border-color: var(--gold-primary);
        box-shadow: 0 0 0 3px rgba(218, 165, 32, 0.1);
    }

    .table-search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gold-primary);
        font-size: 1.1rem;
    }

    /* Loading spinner premium */
    .spinner-border-sm {
        border-width: 0.15em;
    }

    /* No data state */
    .table tbody tr td[colspan] {
        padding: 3rem 1rem;
        text-align: center;
        font-style: italic;
        opacity: 0.6;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .table thead th {
            font-size: 0.7rem;
            padding: 0.75rem 0.5rem;
        }

        .table tbody td {
            font-size: 0.85rem;
            padding: 0.75rem 0.5rem;
        }

        .badge {
            font-size: 0.7em;
            padding: 0.3em 0.6em;
        }

        .table .btn {
            padding: 0.3rem 0.7rem;
            font-size: 0.8rem;
        }
    }
  </style>
</script>
</head>

<?php
// Проверяем нужен ли класс table-page для полноэкранного режима таблиц
$bodyClass = isset($tablePageLayout) && $tablePageLayout ? 'table-page' : '';
?>
<body class="<?= $bodyClass ?>">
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
          <div class="user-profile position-relative">
            <!-- User profile image -->
            <div class="profile-img">
              <img src="<?= $avatar ?>" alt="user" class="w-100 rounded-circle overflow-hidden" />
            </div>
            <!-- User profile text-->
            <div class="profile-text hide-menu pt-1 dropdown">
              <a href="javascript:void(0)" class="dropdown-toggle u-dropdown w-100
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
              <a class="sidebar-link" href="linear_structure.php">
                <i class="ri-git-branch-line aside-icon"></i>
                <span class="hide-menu">Ветка</span>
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
                    <img src="../assets/images/new_logo.png" height="70px" alt="homepage" class="dark-logo" />
                  </b>
                  <!--End Logo icon -->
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
                      <i class="ri-moon-line"></i>
                    </a>
                    <a class="nav-link nav-icon-hover sun light-layout" href="javascript:void(0)">
                      <i class="ri-sun-line"></i>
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
                  <!-- Notifications Bell -->
                  <li class="nav-item nav-icon-hover-bg rounded-circle">
                    <a class="nav-link nav-icon-hover moon dark-layout" href="javascript:void(0)">
                      <i class="ri-moon-line"></i>
                    </a>
                    <a class="nav-link nav-icon-hover sun light-layout" href="javascript:void(0)">
                      <i class="ri-sun-line"></i>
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
// Theme Switcher Logic
document.addEventListener('DOMContentLoaded', function() {
    // Select ALL instances of the buttons (mobile, desktop, etc.)
    const moonBtns = document.querySelectorAll('.moon.dark-layout');
    const sunBtns = document.querySelectorAll('.sun.light-layout');
    
    function setTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        document.documentElement.setAttribute('data-theme', theme); // for front compatibility
        localStorage.setItem('fenix-theme', theme);
        // Visibility is now handled by CSS in fenix-cabinet.css
    }

    // Initialize state
    const currentTheme = localStorage.getItem('fenix-theme') || 'dark';
    setTheme(currentTheme);

    // Add click listeners to ALL moon buttons
    moonBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            setTheme('dark');
        });
    });

    // Add click listeners to ALL sun buttons
    sunBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            setTheme('light');
        });
    });
});

// Original Update Check Logic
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
