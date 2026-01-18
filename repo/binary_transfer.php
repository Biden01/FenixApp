<?php

session_start();

include('db_connect.php');

if ($_SESSION['login'] != 'admin') {
	header('Location: index.php');
	die();
}

$message = ""; $error = "";
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");
if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);	
	date_default_timezone_set('Asia/Almaty');
	$date = date('Y-m-d H:i:s');
	if (isset($_POST['sub_btn'])) {
	
		$amount = abs(intval($_POST['amount']));
		$user_login = mysql_escape_string($_POST['user_login']);
		
		if ($row['akwa'] - $amount >= 0) {
			$res = mysql_query("select * from users where login='".$user_login."'");
			if (mysql_num_rows($res) > 0) {

				mysql_query("update users set akwa = akwa+".$amount." where login='".$user_login."'");
				mysql_query("update users set akwa = akwa-".$amount." where id=".$row['id']);
				mysql_query("insert into balance (sender, receiver, amount, sent_time) values ('".$_SESSION['login']."', '".$user_login."', ".$amount.", '".date('Y-m-d H:i:s')."')");
				$message = 'Вы успешно отправили средства';
			} 
			else $error = 'Пользователя с таким ID не существует.';
		}
		else $error = 'На Вашем балансе не хватает средств.';

	}
}
else {
	header("Location: index.php");
	die();
}

mysql_close();
include('header.php');
?>
		<div class="content-page">

            <!-- Start content -->
            <div class="content">

                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Внутренний перевод</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Внутренний перевод</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->
                    <div class="row">
                    	<form action="binary_transfer.php" method="post">
										
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label>Логин партнера</label>
										<input class="form-control" type="text" name="user_login" />
									</div>
								</div>

								<div class="col-lg-6">
									<div class="form-group">
										<label>Сумма</label>
										<input class="form-control" type="number" name="amount" min="1"/>
									</div>
								</div>
							</div>

							<?php
							if ($message != "") echo '<span class="alert alert-success">'.$message.'</span>';
							if ($error != "") echo '<span class="alert alert-danger">'.$error.'</span>';
							?>
							<div class="row">
								<div class="col-lg-12">
									<hr>
									<input type="submit" name="sub_btn" class="btn btn-primary" value="Отправить" />
								</div>
							</div>

						</form>

					</div>
					<!-- end card-body -->

				</div>
				<!-- end card -->

			</div>
</div>
			
<?php
include('footer.php');
?>
