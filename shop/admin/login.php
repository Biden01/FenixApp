<?php
session_start();
include('db_connect.php');

if (isset($_POST['sub_log']) && isset($_POST['phone']) && isset($_POST['password'])) {

$phone = mysql_escape_string($_POST["phone"]);
$id = intval($_POST["phone"]);
$password = mysql_escape_string($_POST["password"]);

$result = mysql_query("select login from users where login='".$phone."' and pass='".$password."'");
echo mysql_error();
if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
	date_default_timezone_set('Asia/Aqtau');
	$date = date('Y-m-d H:i:s', strtotime('+1 month'));
	$date_now = date('Y-m-d H:i:s');
    $_SESSION['login'] = $row['login'];
	$_SESSION['phone'] = $row['login'];
	header("Location: index.php");
}
else {
	$message2 = '<div class="alert alert-danger" role="alert">
                                        Login или пароль неверен.
                                    </div>';
}

}

mysql_close($con);

?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>AbisOrganic - Авторизация</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>

    <body>

        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="login-panel panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Авторизация</h3>
                        </div>
                        <div class="panel-body">
                            <form role="form" method="post" action="login.php">
                                <div class="form-group">
                            <label>Login</label>
                            <input pattern="[0-9]*" type="text" name="phone" class="form-control" placeholder="Login">
                        </div>
                            <div class="form-group">
                                <label>Пароль</label>
                                <input type="password" name="password" class="form-control" placeholder="Пароль">
                        </div>
                                <div class="checkbox">
                                    <label>
                                <input type="checkbox"> Запомнить меня
                            </label>
							<div class="form-group">
								<input type="submit" class="btn btn-warning btn-lg btn-block" value="Войти" name="sub_log" />
								<?= $message2 ?>
							  </div>
                                <div class="register-link m-t-15 text-center">
                                    <p>Нет аккаунта ? <a href="register.php"> Зарегистрируйся</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>

</html>

