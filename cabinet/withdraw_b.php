<?php

//header("Location: index.php");
//die();
session_start();
include("db_connect.php");
$title = 'Выводы';
include("header.php");
$st = mysql_escape_string($_POST['f_search']);
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");

	//if ($row['active'] == 1) {
	if ($row['status'] > -1) {
		if (isset($_POST['sub_btn']) && isset($_POST['amount']) && intval($_POST['amount'])>=10 && isset($_POST['nomer']) && $_POST['nomer']!="" && $_POST['fio']!="" && $_POST['phone']!="") {
			$amount = abs(intval($_POST["amount"]));
			$nomer = mysql_escape_string($_POST["nomer"]);
			$phone = mysql_escape_string($_POST["phone"]);
			$fio = mysql_escape_string($_POST["fio"]);
			$fee = 0;
			if (($row['akwa'] - ($amount+$fee))  >= 0) {
				
				mysql_query("update users set akwa=akwa-".($amount+$fee)." where login='".$row['login']."'");
				mysql_query("insert into vyvod_b ( login, amount, karta, fio, phone, post_time ) values ( '".$row['login']."', ".($amount-$fee).", '".$nomer."', '".$fio."', '".$phone."', '".date('Y-m-d H:i:s')."')");
				$message2 = '<div class="alert alert-success" role="alert">
												Запрос успешно отправлен. <br>Деньги поступят в ближайщее время.
											</div>';
			}
			else {
				$message2 = '<div class="alert alert-danger" role="alert">
												Недостаточно средств.
											</div>';
			}
		}
	}
	/*}
	else {
				$message2 = '<div class="alert alert-danger" role="alert">
												Пожалуйста, активируйте свой аккаунт.
											</div>';
			}*/
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script>
function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}
<?php
	if ($_SESSION['login'] == '1') {
?>

$.noConflict();
jQuery( document ).ready(function( $ ) {
	$(".withdr").on('click',function(e) {
		e.preventDefault();
		var id = $(this).data('id');
		$.ajax({
			type: "POST",
			url: "confirm_withdraw_b.php",
			data: { 
				vyvod_id: id
			},
			success: function(result) {
				$('#'+id+'btn').attr("disabled","true");
				$('#'+id+'btn').html("Выполнен&nbsp<i class='fa fa-check-circle'></i>");
			},
			error: function(result) {
				alert( id+'error');
			}
		});
	});	  
	$(".canc").on('click',function(e) {
		e.preventDefault();
		var id = $(this).data('id');
		$.ajax({
			type: "POST",
			url: "cancel_withdraw_b.php",
			data: { 
				vyvod_id: id
			},
			success: function(result) {
				$('#'+id+'btn').attr("disabled","true");
				$('#'+id+'btn2').attr("disabled","true");
				$('#'+id+'btn2').html("Возврат сделан&nbsp<i class='fa fa-check-circle'></i>");
			},
			error: function(result) {
				alert( id+'error');
			}
		});
	});	  
});
<?php } ?>
</script>

       <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
					<div class="row">
						<div class="col-12">
							<div class="page-title-box d-sm-flex align-items-center justify-content-between">
								<h4 class="mb-sm-0">Вывод средств</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Вывод средств</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->

<?php
	if ($_SESSION['login'] != '1') {
?>
                <div class="row">

                     <div class="col-lg-6">
                        <div class="card mt-5">
                            <div class="card-header bg-success-subtle">
                                <strong class="card-title">Запрос на вывод</strong>
                            </div>
                            <div class="card-body">
                                <!-- Credit Card -->
                                <div id="pay-invoice">
                                    <div class="card-body">
                                        <form action="withdraw_b.php" method="post">
                                            <div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">Сумма</label>
                                                <input name="amount" type="number" class="form-control" min="10" placeholder="Введите сумму QV (мин. 10)" onkeypress="return isNumberKey(event)">
                                            </div>
											<div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">ФИО</label>
                                                <input name="fio" type="text" class="form-control" placeholder="Введите свой ФИО">
                                            </div>
											<div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">Телефон</label>
                                                <input name="phone" type="text" class="form-control" placeholder="Введите телефон">
                                            </div>
                                                <div class="form-group has-success" style="text-align: center">
                                                    <label for="cc-name" class="control-label mb-1">Номер карты</label>
                                                    <input name="nomer" type="text" class="form-control" placeholder="Введите номер карты" onkeypress="return isNumberKey(event)">
													
                                                </div>
                                                <div>
                                                    <input id="payment-button" name="sub_btn" type="submit" class="btn btn-lg btn-primary btn-block" value="Отправить">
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
					</div>
			<?php
				$result2 = mysql_query("select * from vyvod_b where login='".$row['login']."'");
			}
			else {
				$q = "";
				if ($st != "") $q = " where login = '".$st."'";
				$result2 = mysql_query("select * from vyvod_b".$q." order by id desc");
			}
			?>
				<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header bg-success-subtle">
									<strong class="card-title">Выводы</strong>
								</div>
								<div class="table-responsive border rounded-1" data-bs-theme="dark">
									<form method="post" action="withdraw_b.php">
									<div class="input-group">
									<input type="text" class="form-control rounded-0" name="f_search" placeholder="Введите логин партнера" value="<?= $st ?>">
									<input type="submit" name="sub_btn" class="btn btn-success rounded-0" value="Поиск">
									</div>
									</form>
									<table class="table table-dark table-bordered text-nowrap table-hover customize-table mb-0 align-middle">
                  						<thead class="text-dark fs-4">
											<tr>
												<th>Логин</th>
												<th>Сумма</th>
												<th>Телефон</th>
												<th>Номер карты</th>
												<th>ФИО</th>
												<th>Время</th>
												<th>Статус</th>
												<?php if ($_SESSION['login'] == '1') echo '<th>Действия</th>'; ?>
											</tr>
										</thead>
										<tbody>
											<?php
											$statuses = ['<span class="badge bg-warning">В обработке</span>','<span class="badge bg-success">Завершено</span>','<span class="badge bg-danger">Возвращен</span>'];
											if (mysql_num_rows($result2)>0) {
												
												while ($row2 = mysql_fetch_array($result2)) {
													echo '<tr>';
													echo '<td>'.$row2['login'].'</td>';
													echo '<td>'.$row2['amount'].'</td>';
													echo '<td>'.$row2['phone'].'</td>';
													echo '<td>'.$row2['karta'].'</td>';
													echo '<td>'.$row2['fio'].'</td>';
													echo '<td>'.$row2['post_time'].'</td>';
													echo '<td>'.($statuses[$row2['status']]).'</td>';
													if ($_SESSION['login'] == '1') echo '<td><button type="submit" class="btn btn-success withdr" id="'.$row2['id'].'btn" data-id="'.$row2['id'].'" '.(($row2['status']>=1)?'disabled':'').'>Выдача</button></td>';
													echo '</tr>';
												}
												
											}
											else echo '<tr><td colspan="7">Нет запросов</td></tr>';
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                    </div>


<?php
include("footer.php");
?>
