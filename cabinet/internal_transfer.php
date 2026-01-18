<?php

header('Location: index.php');
		die();

session_start();

include('db_connect.php');

$message = ""; $error = "";
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");
if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);	
	date_default_timezone_set('Asia/Almaty');
	$date = date('Y-m-d H:i:s');
	if (isset($_POST['sub_btn'])) {
	
		$amount = abs(intval($_POST['amount']));
		$user_login = mysql_escape_string($_POST['user_login']);
		
		if ($row['totalbonus'] - $amount >= 0) {
			$res = mysql_query("select * from users where login='".$user_login."'");
			if (mysql_num_rows($res) > 0) {

				mysql_query("update users set totalbonus = totalbonus+".$amount." where login='".$user_login."'");
				mysql_query("update users set totalbonus = totalbonus-".$amount." where id=".$row['id']);
				mysql_query("insert into int_transfer (sender, receiver, amount, sent_time) values ('".$_SESSION['login']."', '".$user_login."', ".$amount.", '".date('Y-m-d H:i:s')."')");
				mysql_query("insert into notifications (title, user_id, category, post_time) values ('Вам поступил внутренний перевод от ID ".$row['id']." на сумму ".$amount." QV', ".intval($user_login).", 'internal transfer', '".$date."')");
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
                    	<form action="internal_transfer.php" method="post">
										
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label>ID партнера</label>
										<input class="form-control" type="text" name="user_login" />
									</div>
								</div>

								<div class="col-lg-6">
									<div class="form-group">
										<label>Сумма</label>
										<input class="form-control" type="number" name="amount"/>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-lg-12">
									<hr>
									<input type="submit" name="sub_btn" class="btn btn-success" value="Отправить" />
								</div>
							</div>

							<?php
							if ($message != "") echo '<div><span class="alert alert-success">'.$message.'</span></div>';
							if ($error != "") echo '<div><span class="alert alert-danger">'.$error.'</span></div>';
							?>
							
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
