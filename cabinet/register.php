<?php
session_start();
include('db_connect.php');

$fio = ''; $login = ''; $email = ''; $phone = ''; $child = 0; $address = ''; $city = '';
$message2 = '';
if (isset($_GET['rel'])) $sponsor_login = base64_decode($_GET['rel']); else $sponsor_login = '';
if (isset($_GET['child'])) $child = intval($_GET['child']); else $child = 0;
if (isset($_POST['sub_btn'])) {
        $fio = mysql_escape_string($_POST["r_fio"]);
        $email = mysql_escape_string($_POST["r_email"]);
        $password = mysql_escape_string($_POST["r_pass"]);
        $phone = mysql_escape_string($_POST["r_phone"]);
        $sponsor_login = mysql_escape_string($_POST["r_sponsor"]);
        $address = mysql_escape_string($_POST["r_address"]);
        $city = mysql_escape_string($_POST["r_city"]);
        $child = intval($_POST["r_child"]);
        $type = intval($_POST["r_type"]);
    if (isset($_POST['r_sponsor']) && isset($_POST['r_pass']) && isset($_POST['r_email']) && isset($_POST['r_fio'])  && isset($_POST['r_city'])) {
        if ($_POST['r_pass']==$_POST['r_pass2'] && strlen($_POST['r_pass']) > 3) {

        date_default_timezone_set('Asia/Almaty');

            $result = mysql_query("select login from users where login='".$login."'");
            if (mysql_num_rows($result) == 0) {
                $result_x = mysql_query("select id from users where login='".$sponsor_login."'");
                if (mysql_num_rows($result_x) > 0) {                
                    $sponsor = intval(mysql_result($result_x,0));
                        mysql_query("insert into users ( fio, login, pass, phone, sponsor, sponsor_login, email, address, child, city, type, active, reg_time ) values ('".$fio."', 'test', '".$password."', '".$phone."', ".$sponsor.", '".$sponsor_login."', '".$email."', '".$address."', ".$child.", '".$city."', ".$type.", 0, '".date('Y-m-d H:i:s')."')", $con);
                        $id = mysql_insert_id();
                        mysql_query("update users set login='".$id."' where id=".$id);
                        $message2 = "<div class='fenix-alert fenix-alert-success'><i class='ri-checkbox-circle-line'></i> Вы успешно зарегистрировались!</div>";
                        $fio = ''; $login = ''; $email = ''; $phone = ''; $child = 0; $sponsor_login = ''; $address = ''; $city = '';
                    
                        $_SESSION['login'] = $id;
                        header("Location: index.php");
                        die();
                }
                else $message2 = "<div class='fenix-alert fenix-alert-danger'><i class='ri-error-warning-line'></i> Спонсора с таким ID не существует.</div>";
            }
            else $message2 = "<div class='fenix-alert fenix-alert-danger'><i class='ri-error-warning-line'></i> Этот логин уже существует.</div>";
        }
        else $message2 = "<div class='fenix-alert fenix-alert-danger'><i class='ri-error-warning-line'></i> Пароли не совпадают или слишком короткие.</div>";
    }
    else $message2 = "<div class='fenix-alert fenix-alert-danger'><i class='ri-error-warning-line'></i> Пожалуйста, заполните все поля.</div>";
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fenix International - Регистрация</title>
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
            flex: 0.8;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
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
            width: 180px;
            height: auto;
            margin-bottom: 30px;
            filter: brightness(1.2) drop-shadow(0 0 30px rgba(218, 165, 32, 0.4));
            animation: float 4s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 12px;
            background: linear-gradient(135deg, #FFD700 0%, #DAA520 50%, #B8860B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .brand-subtitle {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            max-width: 350px;
            line-height: 1.6;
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
        .particle:nth-child(2) { left: 25%; animation-delay: 2s; animation-duration: 15s; }
        .particle:nth-child(3) { left: 40%; animation-delay: 4s; animation-duration: 18s; }
        .particle:nth-child(4) { left: 55%; animation-delay: 1s; animation-duration: 14s; }
        .particle:nth-child(5) { left: 70%; animation-delay: 3s; animation-duration: 16s; }
        .particle:nth-child(6) { left: 85%; animation-delay: 5s; animation-duration: 13s; }
        
        @keyframes particleFloat {
            0% {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% {
                transform: translateY(-100vh) scale(1);
                opacity: 0;
            }
        }
        
        /* Right Panel - Form */
        .auth-form-panel {
            flex: 1.2;
            background: #fafafa;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 60px;
            overflow-y: auto;
        }
        
        .form-container {
            width: 100%;
            max-width: 520px;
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
            margin-bottom: 32px;
        }
        
        .form-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 8px;
        }
        
        .form-header p {
            font-size: 14px;
            color: #666;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: span 2;
        }
        
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group label i {
            margin-right: 4px;
            color: #B8860B;
        }
        
        .form-group label .required {
            color: #e74c3c;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            color: #1a1a1a;
            background: #fff;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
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
            padding-right: 45px;
        }
        
        .password-toggle {
            position: absolute;
            right: 14px;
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
        
        /* Radio Buttons */
        .radio-group {
            display: flex;
            gap: 12px;
        }
        
        .radio-option {
            flex: 1;
        }
        
        .radio-option input[type="radio"] {
            display: none;
        }
        
        .radio-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 16px;
            background: #fff;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px !important;
            font-weight: 500 !important;
            text-transform: none !important;
            color: #555;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .radio-option input[type="radio"]:checked + label {
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 100%);
            border-color: #B8860B;
            color: #fff;
            box-shadow: 0 4px 15px rgba(218, 165, 32, 0.4);
        }
        
        .radio-option label:hover {
            border-color: #DAA520;
        }
        
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }
        
        .checkbox-wrapper input {
            width: 18px;
            height: 18px;
            accent-color: #B8860B;
        }
        
        .checkbox-wrapper label {
            font-size: 13px !important;
            color: #555;
            cursor: pointer;
            text-transform: none !important;
            font-weight: 400 !important;
        }
        
        .checkbox-wrapper a {
            color: #B8860B;
            text-decoration: none;
        }
        
        .submit-btn {
            width: 100%;
            padding: 16px 32px;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #fff;
            background: linear-gradient(135deg, #B8860B 0%, #DAA520 50%, #FFD700 100%);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(218, 165, 32, 0.4);
            margin-top: 24px;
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
            margin-top: 24px;
            padding-top: 24px;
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
        }
        
        /* Alert Messages */
        .fenix-alert {
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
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
                padding: 30px 20px;
                min-height: 30vh;
            }
            
            .brand-logo {
                width: 120px;
                margin-bottom: 16px;
            }
            
            .brand-title {
                font-size: 24px;
            }
            
            .auth-form-panel {
                padding: 30px 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .form-group.full-width {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Left Panel - Brand -->
        <div class="auth-brand-panel">
            <div class="particles">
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
                <p class="brand-subtitle">Создайте аккаунт и начните свой путь к финансовой независимости</p>
            </div>
        </div>
        
        <!-- Right Panel - Form -->
        <div class="auth-form-panel">
            <div class="form-container">
                <div class="form-header">
                    <h1>Создайте аккаунт</h1>
                    <p>Присоединяйтесь к команде Fenix International</p>
                </div>
                
                <?= $message2 ?>
                
                <form method="post" action="register.php">
                    <div class="form-row">
                        <div class="form-group full-width">
                            <label><i class="ri-user-line"></i> ФИО <span class="required">*</span></label>
                            <input type="text" name="r_fio" class="form-input" placeholder="Введите ваше полное имя" value="<?= htmlspecialchars($fio) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="ri-mail-line"></i> Email <span class="required">*</span></label>
                            <input type="email" name="r_email" class="form-input" placeholder="email@example.com" value="<?= htmlspecialchars($email) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="ri-phone-line"></i> Телефон <span class="required">*</span></label>
                            <input type="tel" name="r_phone" id="r_phone" class="form-input" placeholder="+7 (___) ___-__-__" value="<?= htmlspecialchars($phone) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="ri-group-line"></i> ID Спонсора <span class="required">*</span></label>
                            <input type="text" name="r_sponsor" class="form-input" placeholder="Введите ID спонсора" value="<?= htmlspecialchars($sponsor_login) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="ri-map-pin-line"></i> Город <span class="required">*</span></label>
                            <input type="text" name="r_city" class="form-input" placeholder="Ваш город" value="<?= htmlspecialchars($city) ?>" required>
                        </div>
                        
                        <input type="hidden" name="r_child" value="<?= $child ?>">
                        
                        <div class="form-group">
                            <label><i class="ri-lock-line"></i> Пароль <span class="required">*</span></label>
                            <div class="password-wrapper">
                                <input type="password" name="r_pass" id="r_pass" class="form-input" placeholder="Минимум 4 символа" minlength="4" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('r_pass', 'icon1')">
                                    <i class="ri-eye-line" id="icon1"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="ri-lock-2-line"></i> Подтверждение <span class="required">*</span></label>
                            <div class="password-wrapper">
                                <input type="password" name="r_pass2" id="r_pass2" class="form-input" placeholder="Повторите пароль" minlength="4" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('r_pass2', 'icon2')">
                                    <i class="ri-eye-line" id="icon2"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <label><i class="ri-vip-crown-line"></i> Тип партнерства <span class="required">*</span></label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" name="r_type" id="type_leader" value="1" required>
                                    <label for="type_leader"><i class="ri-medal-line"></i>&nbsp; Лидер</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" name="r_type" id="type_client" value="0" required>
                                    <label for="type_client"><i class="ri-user-heart-line"></i>&nbsp; Клиент</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="terms" required>
                                <label for="terms">Я соглашаюсь с <a href="#">правилами сайта</a></label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" name="sub_btn" class="submit-btn">
                        <i class="ri-rocket-line"></i> Создать аккаунт
                    </button>
                    
                    <div class="form-footer">
                        <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'ri-eye-off-line';
            } else {
                input.type = 'password';
                icon.className = 'ri-eye-line';
            }
        }
        
        // Password match validation
        document.getElementById('r_pass2').addEventListener('input', function() {
            const pass1 = document.getElementById('r_pass').value;
            const pass2 = this.value;
            
            if (pass2 && pass1 !== pass2) {
                this.style.borderColor = '#e74c3c';
            } else if (pass2 && pass1 === pass2) {
                this.style.borderColor = '#2ecc71';
            } else {
                this.style.borderColor = '';
            }
        });
        
        // Phone mask
        document.getElementById('r_phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value[0] === '8') value = '7' + value.slice(1);
                if (value[0] !== '7') value = '7' + value;
            }
            
            let formatted = '';
            if (value.length > 0) formatted = '+' + value[0];
            if (value.length > 1) formatted += ' (' + value.slice(1, 4);
            if (value.length > 4) formatted += ') ' + value.slice(4, 7);
            if (value.length > 7) formatted += '-' + value.slice(7, 9);
            if (value.length > 9) formatted += '-' + value.slice(9, 11);
            
            e.target.value = formatted;
        });
    </script>
</body>
</html>