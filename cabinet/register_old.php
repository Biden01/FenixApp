<?php
session_start();
include('db_connect.php');

$fio = ''; $login = ''; $email = ''; $phone = ''; $child = 0; $address = ''; $city = '';
if (isset($_GET['rel'])) $sponsor_login = base64_decode($_GET['rel']); else $sponsor_login = '';
if (isset($_POST['sub_btn'])) {
		$fio = mysql_escape_string($_POST["r_fio"]);
		//$login = mysql_escape_string($_POST["r_login"]);
		$email = mysql_escape_string($_POST["r_email"]);
		$password = mysql_escape_string($_POST["r_pass"]);
		$phone = mysql_escape_string($_POST["r_phone"]);
		$sponsor_login = mysql_escape_string($_POST["r_sponsor"]);
		$address = mysql_escape_string($_POST["r_address"]);
		$city = mysql_escape_string($_POST["r_city"]);
		$type = intval($_POST["r_type"]);
		$parent = intval($_POST["r_parent"]);
	if (isset($_POST['r_sponsor']) && isset($_POST['r_parent']) && isset($_POST['r_pass']) && isset($_POST['r_email']) && isset($_POST['r_fio'])  && isset($_POST['r_city'])) {
		if ($_POST['r_pass']==$_POST['r_pass2'] && strlen($_POST['r_pass']) > 3) {

		//if (isset($_POST['valid'])) $valid = 1; else $valid = 0;
		date_default_timezone_set('Asia/Almaty');

			$result = mysql_query("select login from users where login='".$login."'");
			if (mysql_num_rows($result) == 0) {
				$result_x = mysql_query("select id from users where login='".$sponsor_login."'");
				if (mysql_num_rows($result_x) > 0) {				
					$sponsor = intval(mysql_result($result_x,0));
					//if (mysql_num_rows($result_x)<=2) {*/
						mysql_query("insert into users ( fio, login, pass, phone, sponsor, parent, sponsor_login, email, address, type, city, active, reg_time ) values ('".$fio."', 'test', '".$password."', '".$phone."', ".$sponsor.", ".$parent.", '".$sponsor_login."', '".$email."', '".$address."', ".$type.", '".$city."', 1, '".date('Y-m-d H:i:s')."')", $con);
						$id = mysql_insert_id();
						mysql_query("update users set login='".$id."' where id=".$id);
						//echo mysql_error();
						$message2 = "<div class='alert alert-success'>Вы успешно зарегистрировались.</div>";
						$fio = ''; $login = ''; $email = ''; $phone = ''; $child = 0; $sponsor_login = ''; $address = ''; $city = '';
					
						$_SESSION['login'] = $id;
						header("Location: index.php");
						die();
					/*}
					else $message2 = "У этого спонсора достаточно партнеров. Пожалуйста, введите логин другого спонсора.";*/
				}
				else $message2 = "<div class='alert alert-danger'>Спонсора с таким логином не существует.</div>";
			}
			else $message2 = "<div class='alert alert-danger'>Этот логин уже существует.</div>";
		}
		else $message2 = "<div class='alert alert-danger'>Пароли не совпадают.</div>";
	}
	else $message2 = "<div class='alert alert-danger'>Пожалуйста, заполните все поля.</div>";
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

  <title>Fenix International - Авторизация</title>
</head>

<body>
  <!-- Preloader -->
  <div class="preloader">
    <img src="../assets/images/fenix_logo.png" height="100px" alt="loader" class="lds-ripple img-fluid" />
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
                    <img src="../assets/images/fenix_logo.png" alt="homepage" width="100px" class="dark-logo" />
                  </b>
                </a>
                <div class="position-relative text-center my-4">
                  <p class="mb-0 fs-4 px-3 d-inline-block bg-white text-dark z-index-5 position-relative">Регистрация</p>
                  <span class="border-top w-100 position-absolute top-50 start-50 translate-middle"></span>
                </div>
                <form method="post" action="register.php">
					<div class="mb-3">
						<label for="username" class="form-label">ФИО <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="r_fio" id="username" placeholder="Введите ФИО" required>
						<div class="invalid-feedback">
							Введите ФИО
						</div>
					</div>
					<div class="mb-3">
						<label for="useremail" class="form-label">Email <span class="text-danger">*</span></label>
						<input type="email" class="form-control" name="r_email" id="useremail" placeholder="Введите электронную почту" required>
						<div class="invalid-feedback">
							Введите электронную почту
						</div>
					</div>
					<div class="mb-3">
						<label for="username" class="form-label">Телефон <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="r_phone" id="username" placeholder="Введите телефон" required>
						<div class="invalid-feedback">
							Введите телефон
						</div>
					</div>
					<div class="mb-3">
						<label for="username" class="form-label">Спонсор <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="r_sponsor" id="username" placeholder="Введите ID спонора" value="<?= $sponsor_login ?>" required>
						<div class="invalid-feedback">
							Введите ID спонора
						</div>
					</div>
					<div class="mb-3">
						<label for="parent" class="form-label">Попечитель <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="r_parent" id="parent" placeholder="Введите ID попечителя" required>
						<div class="invalid-feedback">
							Введите ID попечителя
						</div>
					</div>
					<div class="mb-3">
						<label for="username" class="form-label">Город <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="r_city" id="city" placeholder="Введите город" required>
						<div class="invalid-feedback">
							Введите город
						</div>
					</div>
					<input type="hidden" name="r_child" value="<?= $child ?>">
					<div class="mb-3">
						<label class="form-label" for="password-input">Пароль <span class="text-danger">*</span></label>
						<div class="position-relative auth-pass-inputgroup">
							<input type="password" name="r_pass" class="form-control pe-5 password-input" onpaste="return false" placeholder="Введите пароль" id="password-input" aria-describedby="passwordInput" minlength="4" required>
							<button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon material-shadow-none" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
							<div class="invalid-feedback">
								Введите пароль
							</div>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label" for="password-input">Пароль подтверждение <span class="text-danger">*</span></label>
						<div class="position-relative auth-pass-inputgroup">
							<input type="password" name="r_pass2" class="form-control pe-5 password-input" onpaste="return false" placeholder="Введите пароль повторно" id="password-input" aria-describedby="passwordInput" minlength="4" required>
							<button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon material-shadow-none" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
							<div class="invalid-feedback">
								Введите пароль повторно
							</div>
						</div>
					</div>
					<div class="mb-3">
						<label for="type" class="form-label">Тип партнерства <span class="text-danger">*</span></label>
						<input type="radio" class="form-control-radio" name="r_type" id="type" value="1" required> Лидер &nbsp;&nbsp;<input type="radio" class="form-control-radio" name="r_type" id="type" value="0" required> Клиент
						<div class="invalid-feedback">
							Выберите тип
						</div>
					</div>
					<div class="mb-4">
						<p class="mb-0 fs-12 text-muted fst-italic">Регистрируясь Вы соглашаетесь с <a href="#" class="text-primary text-decoration-underline fst-normal fw-medium">правилами сайта</a></p>
					</div>

					<div class="mt-4">
						<input type="submit" name="sub_btn" class="btn btn-success w-100" value="Создать" />
					</div>
					<?= $message2 ?>
					<div class="mt-4 text-center">
                            <p class="mb-0">Уже есть аккаунт ? <a href="login.php" class="fw-semibold text-primary text-decoration-underline"> Войти </a> </p>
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