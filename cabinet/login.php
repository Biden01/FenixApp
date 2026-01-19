<?php

    include('db_connect.php');
    session_start();
    $message2 = '';
    if (isset($_POST['sub_log']) && isset($_POST['user_id']) && isset($_POST['password'])) {

    $user_id = mysql_escape_string($_POST["user_id"]);
    $password = mysql_escape_string($_POST["password"]);

    $result = mysql_query("select login from users where login='".$user_id."' and pass='".$password."'");
    echo mysql_error();
    if (mysql_num_rows($result) != 0) {
        $row = mysql_fetch_array($result);
        $_SESSION['login'] = $row['login'];
        header("Location: index.php");
        die();
    }
    else {
        $message2 = '<div class="fenix-alert fenix-alert-danger">
                        <i class="ri-error-warning-line"></i> ID или пароль неверен.
                    </div>';
    }

    }

    mysql_close($con);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fenix International - Авторизация</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/fenix_fav.png">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Split Screen Container */
        .auth-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Left Panel - Image/Brand */
        .auth-brand-panel {
            flex: 1;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }
        
        .auth-brand-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(218, 165, 32, 0.1) 0%, transparent 50%);
            animation: rotate 30s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .brand-content {
            position: relative;
            z-index: 10;
            text-align: center;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .brand-logo {
            width: 200px;
            height: auto;
            margin-bottom: 40px;
            filter: brightness(1.2) drop-shadow(0 0 30px rgba(218, 165, 32, 0.4));
            animation: float 4s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #FFD700 0%, #DAA520 50%, #B8860B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .brand-subtitle {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.7);
            max-width: 400px;
            line-height: 1.6;
        }
        
        .brand-features {
            margin-top: 60px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .brand-feature {
            display: flex;
            align-items: center;
            gap: 16px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }
        
        .brand-feature i {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(218, 165, 32, 0.2) 0%, rgba(218, 165, 32, 0.1) 100%);
            border-radius: 10px;
            color: #DAA520;
            font-size: 18px;
        }
        
        /* Floating particles */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(218, 165, 32, 0.5);
            border-radius: 50%;
            animation: particleFloat 15s infinite;
        }
        
        .particle:nth-child(1) { left: 10%; animation-delay: 0s; animation-duration: 12s; }
        .particle:nth-child(2) { left: 20%; animation-delay: 2s; animation-duration: 15s; }
        .particle:nth-child(3) { left: 30%; animation-delay: 4s; animation-duration: 18s; }
        .particle:nth-child(4) { left: 40%; animation-delay: 1s; animation-duration: 14s; }
        .particle:nth-child(5) { left: 50%; animation-delay: 3s; animation-duration: 16s; }
        .particle:nth-child(6) { left: 60%; animation-delay: 5s; animation-duration: 13s; }
        .particle:nth-child(7) { left: 70%; animation-delay: 2s; animation-duration: 17s; }
        .particle:nth-child(8) { left: 80%; animation-delay: 4s; animation-duration: 11s; }
        .particle:nth-child(9) { left: 90%; animation-delay: 1s; animation-duration: 19s; }
        
        @keyframes particleFloat {
            0% {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) scale(1);
                opacity: 0;
            }
        }
        
        /* Right Panel - Form */
        .auth-form-panel {
            flex: 1;
            background: #fafafa;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            position: relative;
        }
        
        .form-container {
            width: 100%;
            max-width: 420px;
            animation: slideInRight 0.8s ease-out;
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .form-header {
            margin-bottom: 40px;
        }
        
        .form-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 8px;
        }
        
        .form-header p {
            font-size: 14px;
            color: #666;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group label i {
            margin-right: 6px;
            color: #B8860B;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            color: #1a1a1a;
            background: #fff;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            outline: none;
            transition: all 0.3s ease;
        }
        
        .form-input::placeholder {
            color: #999;
        }
        
        .form-input:hover {
            border-color: #DAA520;
        }
        
        .form-input:focus {
            border-color: #B8860B;
            box-shadow: 0 0 0 4px rgba(218, 165, 32, 0.15);
        }
        
        .password-wrapper {
            position: relative;
        }
        
        .password-wrapper .form-input {
            padding-right: 50px;
        }
        
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            padding: 4px;
            transition: color 0.3s;
        }
        
        .password-toggle:hover {
            color: #B8860B;
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }
        
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .checkbox-wrapper input {
            width: 18px;
            height: 18px;
            accent-color: #B8860B;
        }
        
        .checkbox-wrapper label {
            font-size: 14px;
            color: #555;
            cursor: pointer;
        }
        
        .forgot-link {
            font-size: 14px;
            color: #B8860B;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .forgot-link:hover {
            color: #DAA520;
        }
        
        .submit-btn {
            width: 100%;
            padding: 18px 32px;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #fff;
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 50%, #FFD700 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(218, 165, 32, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(218, 165, 32, 0.5);
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn i {
            margin-right: 8px;
        }
        
        .form-footer {
            text-align: center;
            margin-top: 32px;
            padding-top: 32px;
            border-top: 1px solid #e0e0e0;
        }
        
        .form-footer p {
            font-size: 14px;
            color: #666;
        }
        
        .form-footer a {
            color: #B8860B;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .form-footer a:hover {
            color: #DAA520;
        }
        
        /* Alert Messages */
        .fenix-alert {
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shake 0.5s ease-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }
        
        .fenix-alert-danger {
            background: rgba(231, 76, 60, 0.1);
            border: 1px solid rgba(231, 76, 60, 0.3);
            color: #c0392b;
        }
        
        .fenix-alert-success {
            background: rgba(46, 204, 113, 0.1);
            border: 1px solid rgba(46, 204, 113, 0.3);
            color: #27ae60;
        }
        
        /* Mobile Responsive */
        @media (max-width: 992px) {
            .auth-container {
                flex-direction: column;
            }
            
            .auth-brand-panel {
                padding: 40px 30px;
                min-height: 40vh;
            }
            
            .brand-logo {
                width: 140px;
                margin-bottom: 24px;
            }
            
            .brand-title {
                font-size: 28px;
            }
            
            .brand-features {
                display: none;
            }
            
            .auth-form-panel {
                padding: 40px 30px;
            }
        }
        
        @media (max-width: 480px) {
            .auth-brand-panel {
                padding: 30px 20px;
                min-height: 30vh;
            }
            
            .brand-title {
                font-size: 24px;
            }
            
            .auth-form-panel {
                padding: 30px 20px;
            }
            
            .form-input {
                padding: 14px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Left Panel - Brand -->
        <div class="auth-brand-panel">
            <!-- Floating Particles -->
            <div class="particles">
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
            </div>
            
            <div class="brand-content">
                <img src="../assets/images/fenix_logo.png" alt="Fenix International" class="brand-logo">
                <!-- Title removed as logo contains text -->
                <p class="brand-subtitle">Присоединяйтесь к команде успешных партнёров и создайте свой источник дохода</p>
                
                <div class="brand-features">
                    <div class="brand-feature">
                        <i class="ri-shield-check-line"></i>
                        <span>Надёжная система с 2020 года</span>
                    </div>
                    <div class="brand-feature">
                        <i class="ri-team-line"></i>
                        <span>Более 10,000 активных партнёров</span>
                    </div>
                    <div class="brand-feature">
                        <i class="ri-money-dollar-circle-line"></i>
                        <span>Прозрачная система начислений</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Panel - Form -->
        <div class="auth-form-panel">
            <div class="form-container">
                <div class="form-header">
                    <h1>Добро пожаловать</h1>
                    <p>Войдите в свой личный кабинет</p>
                </div>
                
                <?= $message2 ?>
                
                <form method="post" action="login.php">
                    <div class="form-group">
                        <label for="user_id">
                            <i class="ri-user-line"></i> Ваш ID
                        </label>
                        <input 
                            type="text" 
                            name="user_id" 
                            class="form-input" 
                            id="user_id" 
                            placeholder="Введите ваш ID"
                            autocomplete="username"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="ri-lock-line"></i> Пароль
                        </label>
                        <div class="password-wrapper">
                            <input 
                                type="password" 
                                name="password" 
                                class="form-input" 
                                id="password" 
                                placeholder="Введите пароль"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="ri-eye-line" id="password-icon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <div class="checkbox-wrapper">
                            <input type="checkbox" id="remember" checked>
                            <label for="remember">Запомнить меня</label>
                        </div>
                        <a href="forgot_password.php" class="forgot-link">Забыли пароль?</a>
                    </div>
                    
                    <button type="submit" name="sub_log" class="submit-btn">
                        <i class="ri-login-box-line"></i> Войти
                    </button>
                    
                    <div class="form-footer">
                        <p>Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.className = 'ri-eye-off-line';
            } else {
                passwordInput.type = 'password';
                passwordIcon.className = 'ri-eye-line';
            }
        }
    </script>
</body>
</html>