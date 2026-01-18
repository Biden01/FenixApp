<?php
    ini_set('session.use_cookies', true);
    ini_set('session.save_path', '/var/lib/php5/');
    session_start();
    include('db_connect.php');
    $message2 = '';
    if (isset($_POST['sub_log']) && isset($_POST['user_id']) && isset($_POST['password'])) {

    $user_id = mysql_escape_string($_POST["user_id"]);
    $password = mysql_escape_string($_POST["password"]);

    $result = mysql_query("select login from users where login='".$user_id."' and pass='".$password."'");
    //echo mysql_error();
    if (mysql_num_rows($result) != 0) {
        $row = mysql_fetch_array($result);
        $_SESSION['login'] = $row['login'];
        header("Location: index.php");
        die();
    }
    else {
        $message2 = '<div class="alert alert-danger" role="alert">
                                            ID или пароль неверен.
                                        </div>';
    }

    }

    mysql_close($con);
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
                  <p class="mb-0 fs-4 px-3 d-inline-block bg-white text-dark z-index-5 position-relative">Авторизация</p>
                  <span class="border-top w-100 position-absolute top-50 start-50 translate-middle"></span>
                </div>
                <form method="post" action="login.php">
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">ID</label>
                    <input type="text" name="user_id" class="form-control" id="exampleInputEmail1">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>
                      <label class="form-check-label text-dark" for="flexCheckChecked">
                        Запомнить меня
                      </label>
                    </div>
                    <a class="text-primary fw-medium" href="forgot_password.php">Забыли пароль?</a>
                  </div>
                  <input type="submit" class="btn btn-success w-100 py-8 mb-4" value="Войти" name="sub_log" />
					<?= $message2 ?>
                  <div class="d-flex align-items-center justify-content-center">
                    <p class="fs-4 mb-0 fw-medium">Нет аккаунта?</p>&nbsp;
                    <a class="fw-semibold text-primary text-decoration-underline" href="register.php">Зарегистрируйтесь</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
	</div>
	
<?php
	include("footer.php");	
?>