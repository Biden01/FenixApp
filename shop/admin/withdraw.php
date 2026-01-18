<?php
session_start();
include("db_connect.php");
$result = mysql_query("select * from users where phone='".$_SESSION['phone']."'");

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
	date_default_timezone_set('Asia/Aqtau');
	//$res = mysql_query("select id from subscriptions where user_id=".$row['user_id']);
	if ($row['status'] == 1) {
		//echo 'test';
		if (isset($_POST['sub_btn'])) {
			if (intval($_POST['amount'])>=100) {
			$amount = abs(intval($_POST["amount"]));
			$nomer = mysql_escape_string($_POST["nomer"]);
			if ($nomer == "") $nomer = $row['karta'];
			if (($row['akwa'] - $amount >= 0) || ($row['akwa2'] - $amount >= 0)) {
				if ($row['akwa'] - $amount >= 0) mysql_query("update users set akwa=akwa-".$amount.", karta='".$nomer."' where user_id=".$row['user_id']);
				else mysql_query("update users set akwa2=akwa2-".$amount.", karta='".$nomer."' where user_id=".$row['user_id']);
				mysql_query("insert into vyvod ( user_id, amount, karta, post_time ) values ( ".$row['user_id'].", ".$amount.", '".$nomer."', '".date('Y-m-d H:i:s')."')");
				$message2 = '<div class="alert alert-success" role="alert">
												Запрос успешно отправлен.<br>Деньги поступят на карту в ближайщее время.
											</div>';
				$row['karta'] = $nomer;
			}
			else {
				$message2 = '<div class="alert alert-danger" role="alert">
												Недостаточно средств.
											</div>';
			}
			}
		}
	}
	/*else {
		header("refresh:0;url=index.php");
		echo '<script>alert("Вы не активировали аккаунт или не подписались ко всем своим спонсорам на Инстаграм.");</script>';
		die();
	}*/
}
else {
	header("Location: ../index.php");
	die();
}

include("header.php");
?>
<script>
function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}
</script>
        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Вывод средств</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Личный кабинет</a></li>
                            <li><a href="#">Операции</a></li>
                            <li class="active">Вывод средств</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">
            <div class="animated fadeIn">


                <div class="row">

                     <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title">Запрос на вывод</strong>
                            </div>
                            <div class="card-body">
                                <!-- Credit Card -->
                                <div id="pay-invoice">
                                    <div class="card-body">
                                        <form action="withdraw.php" method="post">
                                            <div class="form-group">
                                                <label for="cc-payment" class="control-label mb-1">Сумма</label>
                                                <input name="amount" type="number" class="form-control" min="100" placeholder="Введите сумму (мин. 100)" onkeypress="return isNumberKey(event)">
                                            </div>
                                                <div class="form-group has-success">
                                                    <label for="cc-name" class="control-label mb-1">Номер карты KaspiGold</label>
                                                    <input name="nomer" type="text" class="form-control" placeholder="Введите номер карты" value="<?= $row['karta'] ?>" <?= ($row['karta']!='')?' disabled':'' ?> onkeypress="return isNumberKey(event)"><?= ($row['karta']!='')?'<span class="badge badge-success">верифицировано</span>':'' ?>
                                                </div>
                                                <div>
                                                    <input id="payment-button" name="sub_btn" type="submit" class="btn btn-lg btn-success btn-block" value="Отправить">
													<div class="alert alert-success" role="alert">
												Деньги поступят в течении 7 часов.
											</div>
													<?php
													if ($message2!="") echo $message2;
													?>
                                                </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div> <!-- .card -->
						</div>
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<strong class="card-title">Выводы</strong>
								</div>
								<div class="card-body">
									<table id="bootstrap-data-table-export" class="table table-striped table-bordered">
										<thead>
											<tr>
												<th>Сумма</th>
												<th>Номер карты</th>
												<th>Время</th>
												<th>Статус</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$result2 = mysql_query("select * from vyvod where user_id=".$row['user_id']);
											if (mysql_num_rows($result2)>0) {
												
												while ($row2 = mysql_fetch_array($result2)) {
													echo '<tr>';
													echo '<td>'.$row2['amount'].'</td>';
													echo '<td>'.$row2['karta'].'</td>';
													echo '<td>'.$row2['post_time'].'</td>';
													echo '<td>'.($row2['status']==0?'В обработке':'Завершено').'</td>';
													echo '</tr>';
												}
												
											}
											else echo '<tr><td colspan="4">Нет запросов</td></tr>';
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                    </div>
                    </div>
				</div><!-- .animated -->
			</div><!-- .content -->
</div><!-- /#right-panel -->
<!-- Right Panel -->


<script src="vendors/jquery/dist/jquery.min.js"></script>
<script src="vendors/popper.js/dist/umd/popper.min.js"></script>

<script src="vendors/jquery-validation/dist/jquery.validate.min.js"></script>
<script src="vendors/jquery-validation-unobtrusive/dist/jquery.validate.unobtrusive.min.js"></script>

<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
