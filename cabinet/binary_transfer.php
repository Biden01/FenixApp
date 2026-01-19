<?php

require_once('db_connect.php');
require_once('header.php');

if (!isset($_SESSION['login']) || $_SESSION['login'] != '1') {
	echo "<script>window.location.href='index.php';</script>";
	die();
}

$message = ""; $error = "";
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");
if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);	
	date_default_timezone_set('Asia/Almaty');
	$date = date('Y-m-d H:i:s');
	if (isset($_POST['sub_btn'])) {
	
		$amount = intval($_POST['amount']);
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
	echo "<script>window.location.href='index.php';</script>";
	die();
}

?>
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row mt-2">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Внутренний перевод</h1>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->
                    <div class="row mt-3">
                    	<div class="col-12 text-white">
                        <form action="binary_transfer.php" method="post" class="card bg-dark border-warning border-opacity-25">
							<div class="card-body">
								<div class="row">
									<div class="col-lg-6">
										<div class="form-group mb-3">
											<label class="text-muted">ID партнера</label>
											<input class="form-control bg-dark text-white border-secondary" type="text" name="user_login" placeholder="Введите логин" />
										</div>
									</div>

									<div class="col-lg-6">
										<div class="form-group mb-3">
											<label class="text-muted">Сумма</label>
											<input class="form-control bg-dark text-white border-secondary" type="number" name="amount" placeholder="0.00" />
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-lg-12">
										<hr class="border-secondary opacity-25">
										<input type="submit" name="sub_btn" class="btn btn-warning w-100 fw-bold" value="Отправить" />
									</div>
								</div>

								<?php
								if ($message != "") echo '<div class="alert alert-success mt-3 bg-success bg-opacity-10 border-success text-success">'.$message.'</div>';
								if ($error != "") echo '<div class="alert alert-danger mt-3 bg-danger bg-opacity-10 border-danger text-danger">'.$error.'</div>';
								?>
							</div>
						</form>
						</div>

					</div>
					<!-- end card-body -->

				</div>
				<!-- end card -->

			</div>
</div>
			
<?php
include('footer.php');
?>
