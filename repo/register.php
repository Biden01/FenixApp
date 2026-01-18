<?php
session_start();
include('db_connect.php');

$fio = ''; $login = ''; $email = ''; $phone = ''; $child = 0; $address = ''; $city = '';
if (isset($_GET['rel'])) $sponsor_login = base64_decode($_GET['rel']); else $sponsor_login = '';
if (isset($_GET['child'])) $child = intval($_GET['child']); else $child = 0;
if (isset($_POST['sub_btn'])) {
		$fio = mysql_escape_string($_POST["r_fio"]);
		$login = mysql_escape_string($_POST["r_login"]);
		$email = mysql_escape_string($_POST["r_email"]);
		$password = mysql_escape_string($_POST["r_password"]);
		$phone = mysql_escape_string($_POST["r_phone"]);
		if ($child == 0) $child = intval($_POST["r_child"]);
		$sponsor_login = mysql_escape_string($_POST["r_sponsor"]);
		$address = mysql_escape_string($_POST["r_address"]);
		$city = mysql_escape_string($_POST["r_city"]);
	if (isset($_POST['r_sponsor']) && isset($_POST['r_login']) && isset($_POST['r_password']) && isset($_POST['r_email']) && isset($_POST['r_address']) && isset($_POST['r_city']) && isset($_POST['r_fio']) && intval($_POST['r_child'])>0) {
		if ($_POST['r_password']==$_POST['r_password2'] && strlen($_POST['r_password']) > 3) {

		//if (isset($_POST['valid'])) $valid = 1; else $valid = 0;
		date_default_timezone_set('Asia/Almaty');

			$result = mysql_query("select login from users where login='".$login."'");
			if (mysql_num_rows($result) == 0) {
				$result_x = mysql_query("select id from users where login='".$sponsor_login."'");
				if (mysql_num_rows($result_x) > 0) {				
					$sponsor = intval(mysql_result($result_x,0));
					//if (mysql_num_rows($result_x)<=2) {*/
						mysql_query("insert into users ( fio, login, pass, phone, sponsor, sponsor_login, email, child, address, city, active, reg_time ) values ('".$fio."', '".$login."', '".$password."', '".$phone."', ".$sponsor.", '".$sponsor_login."', '".$email."', ".$child.", '".$address."', '".$city."', 1, '".date('Y-m-d H:i:s')."')", $con);
						//echo mysql_error();
						$message2 = "<font color='green'>Вы успешно зарегистрировались.</font>";
						$fio = ''; $login = ''; $email = ''; $phone = ''; $child = 0; $sponsor_login = ''; $address = ''; $city = '';
					/*}
					else $message2 = "У этого спонсора достаточно партнеров. Пожалуйста, введите логин другого спонсора.";*/
				}
				else $message2 = "<font color='red'>Спонсора с таким логином не существует.</font>";
			}
			else $message2 = "<font color='red'>Этот логин уже существует.</font>";
		}
		else $message2 = "<font color='red'>Пароли не совпадают.</font>";
	}
	else $message2 = "<font color='red'>Пожалуйста, заполните все поля.</font>";
}

?>

<style>
* {
  box-sizing: border-box;
}

html {
  height: 100%;
}

body {
  background-color: #354152;
  color: #7e8ba3;
  font: 300 1rem/1.5 Helvetica Neue, sans-serif;
  margin: 0;
  min-height: 100%;
}

.align {
  align-items: center;
  display: flex;
  flex-direction: row;
}
.align__item--start {
  align-self: flex-start;
}
.align__item--end {
  align-self: flex-end;
}

.site__logo {
  margin-bottom: 2rem;
}

input, select {
  border: 0;
  font: inherit;
}
input::placeholder, input::placeholder {
  color: #7e8ba3;
}

.form__field {
  margin-bottom: 1rem;
}
.form input, select {
  outline: 0;
  padding: 0.5rem 1rem;
}
.form input[type=email], input[type=text], .form input[type=password], .form select {
  width: 100%;
}

.grid {
  margin: 0 auto;
  max-width: 25rem;
  width: 100%;
}

h2 {
  font-size: 2.75rem;
  font-weight: 100;
  margin: 0 0 1rem;
  text-transform: uppercase;
}

svg {
  height: auto;
  max-width: 100%;
  vertical-align: middle;
}

a {
  color: #7e8ba3;
}

.register {
  box-shadow: 0 0 250px #000;
  text-align: center;
  padding: 4rem 2rem;
}
.register input, select {
  border: 1px solid #242c37;
  border-radius: 999px;
  background-color: transparent;
  text-align: center;
  color: #ede1e1;
}
.register select option {
  background-color: #999;
}
select {
  text-align-last: center;	
}
.register input[type=text], input[type=email], .register input[type=password], .register select {
  background-repeat: no-repeat;
  background-size: 1.5rem;
  background-position: 1rem 50%;
}
.register input[type=email], input[type=text] {
  background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#242c37"><path d="M256.017 273.436l-205.17-170.029h410.904l-205.734 170.029zm-.034 55.462l-205.983-170.654v250.349h412v-249.94l-206.017 170.245z"/></svg>');
}
.register input[type=password] {
  background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="#242c37"><path d="M195.334 223.333h-50v-62.666c0-61.022 49.645-110.667 110.666-110.667 61.022 0 110.667 49.645 110.667 110.667v62.666h-50v-62.666c0-33.452-27.215-60.667-60.667-60.667-33.451 0-60.666 27.215-60.666 60.667v62.666zm208.666 30v208.667h-296v-208.667h296zm-121 87.667c0-14.912-12.088-27-27-27s-27 12.088-27 27c0 7.811 3.317 14.844 8.619 19.773 4.385 4.075 6.881 9.8 6.881 15.785v22.942h23v-22.941c0-5.989 2.494-11.708 6.881-15.785 5.302-4.93 8.619-11.963 8.619-19.774z"/></svg>');
}
.register input[type=submit] {
  background-image: linear-gradient(160deg, #eb8526 0%, #db8526 100%);
  color: #fff;
  margin-bottom: 6rem;
  width: 100%;
}
	
</style>

<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
  <title>RichStar | Регистрация</title>
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body class="align">
  <div class="grid align__item">

    <div class="register">

      <img style="margin-bottom: 15px;" src="assets/images/rs_logo.png" width="150px">

      <form action="register.php" method="post" class="form">
		  
		<div class="form__field">
          <input type="text" name="r_sponsor" placeholder="Логин спонсора"  value="<?= $sponsor_login ?>" required="true">
        </div>
		  
		<div class="form__field">
          <input type="text" name="r_fio" placeholder="Фамилия, Имя, Отчество" value="<?= $fio ?>" required="true">
        </div>
		  
		<div class="form__field">
          <input type="text" name="r_login" id="login" placeholder="Логин" value="<?= $login ?>" minlength="2" required="true">
        </div>
		  
		<div class="form__field">
          <input type="email" name="r_email" placeholder="E-mail" value="<?= $email ?>" required="true">
        </div>

        <div class="form__field">
          <input type="text" name="r_phone" placeholder="Телефон" value="<?= $phone ?>" minlength="10" required="true">
        </div>
		  
		<div class="form__field">
          <input type="text" name="r_city" placeholder="Город" value="<?= $city ?>" minlength="2" required="true">
        </div>
		  
		<div class="form__field">
          <input type="text" name="r_address" placeholder="Адрес, Почтовый индекс" value="<?= $address ?>">
        </div>
		  
        <input type="hidden" name="r_child" value="<?= $child ?>">

        <div class="form__field">
          <input type="password" name="r_password" minlength="4" placeholder="Пароль" required="true">
        </div>
		  
		<div class="form__field">
          <input type="password" name="r_password2" minlength="4" placeholder="Повторите пароль" required="true">
        </div>

        <div class="form__field">	
		  <input type="submit" name="sub_btn" class="btn btn-warning" value="Создать аккаунт" <?= ($child==0)?' disabled':'' ?>>
        </div>
		
		<?php
		 	if ($message2 != "") echo $message2; 
		?>
      </form>

      <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>

    </div>

  </div>
</body>
</html>