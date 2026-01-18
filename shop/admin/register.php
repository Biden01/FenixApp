<?php
session_start();
include('db_connect.php');
//include "smsc_api.php";
//header("Location: index.php");
//die();
$rel = ''; $message2 = ''; $s = '';
if (isset($_GET['rel'])) $rel = $_GET['rel'];
if ($rel!="") $rel = base64_decode($rel); else $rel = 1;

if (isset($_POST['sub_reg'])) {
	if (strlen($_POST['login'])>2 & $_POST['login']!="" && strlen($_POST['sponsor'])>0 && isset($_POST['password'])) {
if ($_POST['password'] == $_POST['password2'] && $_POST['password']!="") {
    $rel = mysql_escape_string($_POST['sponsor']);
    $login = mysql_escape_string($_POST["login"]);
    $password = mysql_escape_string($_POST["password"]);
    //if (isset($_POST['valid'])) $valid = 1; else $valid = 0;
    date_default_timezone_set('Asia/Almaty');

        $result = mysql_query("select phone from users where phone='".$login."'");
        if (mysql_num_rows($result) == 0) {
            $result = mysql_query("select phone from users where id='".$rel."'");
            if (mysql_num_rows($result) > 0) {
                //$password = rand(100000,999999);
                
                mysql_query("insert into users ( phone, pass, akwa, sponsor, reg_time ) values ('".$login."', '".$password."', 500,  '".$rel."', '".date('Y-m-d H:i:s')."')");
				$id = mysql_insert_id();
				//mysql_query("update users set akwa=akwa+100 where id='".$rel."'");
				mysql_query("insert into transfer ( u_id, amount, line, user_id, product, sent_time ) values ( 1, 500, 1, ".$id.", 'Бонус', '".date('Y-m-d H:i:s')."') ");
                echo mysql_error();
                //$sms_body = 'Ваш код активации: '.$password;
                //$ph = '7'.substr($phone,1,strlen($phone)-1);
                //list($sms_id, $sms_cnt, $cost, $balance) = send_sms($ph, $sms_body, 0, 0, 0, 0, false, "maxsms=3");
				
                $message2 = '<div class="alert alert-success" role="alert">
                                                Поздравляю Ваш ID - '.$id.'
                                            </div>';
            }
            else {
                $message2 = '<div class="alert alert-danger" role="alert">
                                                Спонсора с таким ID не существует.
                                            </div>';
            }
        }
        else {
            $message2 = '<div class="alert alert-danger" role="alert">
                                            Этот телефон уже существует.
                                        </div>';
        }
    }
    else {
            $message2 = '<div class="alert alert-danger" role="alert">
                                            Пароли не совпадают.
                                        </div>';
        }
}
else {
            $message2 = '<div class="alert alert-danger" role="alert">
                                            Пожалуйста, заполните все поля.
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

        <title>AI Shop - Регистрация</title>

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
                            <h3 class="panel-title">Регистрация</h3>
                        </div>
                        <div class="panel-body">
                            <form role="form" method="post" action="register.php">
                                <div class="row">
					<div class="form-group col-md-6">
                      <label for="sponsor">ID спонсора</label>
                      <input id="sponsor" type="text" minlength="1" class="form-control" value="<?= $rel ?>" name="sponsor">
                    </div>
					<div class="form-group col-md-6">
                      <label>Телефон</label>
                      <input type="tel" minlength="10" class="form-control" name="login">
                    </div>
                  </div>

                  <div class="row">
                    <div class="form-group col-md-6">
                      <label for="password" class="d-block">Пароль</label>
                      <input id="password" type="password" minlength="3" class="form-control pwstrength" data-indicator="pwindicator" name="password">
                      <div id="pwindicator" class="pwindicator">
                        <div class="bar"></div>
                        <div class="label"></div>
                      </div>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="password2" class="d-block">Повторите пароль</label>
                      <input id="password2" type="password" class="form-control" name="password2">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" name="agree" checked="checked" class="custom-control-input" id="agree">
                      <label class="custom-control-label" for="agree">Согласен с <a href="oferta.pdf">офертой</a></label>
                    </div>
                  </div>

                  <div class="form-group">
                    <input type="submit" class="btn btn-warning btn-lg btn-block" name="sub_reg" value="Создать аккаунт" />
					<?= $message2 ?>
                  </div>
					<div class="text-center">
						<a class="small" href="login.php">Уже есть аккаунт? Войти</a>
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
