<?php

include('db_connect.php');
include "smsc_api.php";

if (isset($_POST['sub_btn'])) {
	//echo 'test';
	$login = mysql_escape_string($_POST['login']);
	$result = mysql_query("select login, pass, phone, email from users where login='".$login."'");
	if (mysql_num_rows($result) > 0) {
		//echo $login;
		$row = mysql_fetch_array($result);
		$phone = preg_replace('/\s+/', '', $row['phone']);
		$phone = str_replace('+7', '7', $phone);
		$ph = '7'.substr($phone,1,strlen($phone)-1);
		$res = mysql_query("select * from reset_password where login='".$row['login']."' and date(post_time)=date(now())");
		//echo $ph;
		if (mysql_num_rows($res) <= 1) {
			mysql_query("insert into reset_password (login, phone, post_time) values ('".$row['login']."', '".$ph."', '".date('Y-m-d H:i:s')."')");
			if ($row['email'] <> "" && strlen($row['email']) > 5) {
				$sms_body = "Ваш пароль: ".$row['pass'];
				$to = $row['email'];
         $subject = "Восстановление пароля";
         $message = "<p>Уважаемый партнер, </p>";
         $message .= "<p><b>".$sms_body.".</b></p>";
         $message .= "<p>С уважением, <br>Администрация Abis Organic</p>";
         
         $header = "From:noreply@abisorganic.kz \r\n";
         $header .= "MIME-Version: 1.0\r\n";
         $header .= "Content-type: text/html\r\n";
         
         $retval = mail ($to,$subject,$message,$header);
         
				//list($sms_id, $sms_cnt, $cost, $balance) = send_sms($ph, $sms_body, 0, 0, 0, 0, false, "maxsms=1");
				//list($sms_id, $sms_cnt, $cost, $balance) = send_sms($ph, $sms_body, 1);
				$message2 = "<div class='alert alert-success'>Пароль отправлен. Вы должны получить пароль по почте.</div>";
			}
			else $message2 = "<div class='alert alert-danger'>Ваш е-майл указан неправильно. Обращайтесь к администратору.</div>";
		}
		else $message2 = "<div class='alert alert-danger'>Вы превысили лимит восстановления пароля.</div>";
	}
	else $message2 = "<div class='alert alert-danger'>Такого логина не существует.</div>";
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Favicon icon-->
  <link rel="shortcut icon" type="image/png" href="../assets/images/fenix_fav.png" />

  <!-- Core Css -->
  <link rel="stylesheet" href="../assets/css/styles.css" />

  <title>Fenix International - Возобновить пароль</title>
</head>

<body>
  <!-- Preloader -->
  <div class="preloader">
    <img src="../assets/images/new_logo.png" height="100px" alt="loader" class="lds-ripple img-fluid" />
  </div>
  <div id="main-wrapper" class="auth-customizer-none">
    <div class="position-relative overflow-hidden radial-gradient min-vh-100 w-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3 auth-card">
            <div class="card mb-0">
              <div class="card-body">
                <a href="../index.php" class="text-nowrap logo-img d-flex align-items-center justify-content-center gap-2 mb-4 w-100">
                  <b class="logo-icon">
                    <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                    <!-- Dark Logo icon -->
                    <img src="../assets/images/new_logo.png" alt="homepage" width="100px" class="dark-logo" />
                  </b>
                </a>
                <div class="position-relative text-center my-4">
                  <p class="mb-0 fs-4 px-3 d-inline-block bg-white text-dark z-index-5 position-relative">Возобновить пароль</p>
                  <span class="border-top w-100 position-absolute top-50 start-50 translate-middle"></span>
                </div>
                <form method="post" action="forgot_password.php.php">

                                        <div class="mb-3">
                                            <label for="username" class="form-label">Логин</label>
                                            <input type="text" class="form-control" name="login" id="username" placeholder="Введите логин">
                                        </div>

                                        <div class="mt-4">
                                            <input class="btn btn-success w-100" name="sub_btn" type="submit" value="Возобновить" />
                                        </div>
										<?= $message2 ?>
										<div class="mt-4 text-center">
											<p class="mb-0">Вспомнили пароль? <a href="login.php" class="fw-semibold text-primary text-decoration-underline"> Войти </a> </p>
										</div>
                                    </form>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
			

                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->

<?php
	include("footer.php");
?>