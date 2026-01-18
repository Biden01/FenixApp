<?php
//header('Location: index.php');
//die();
session_start();
include("db_connect.php");
include("header.php");
$st = mysql_escape_string($_POST['f_search']);
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");

	//if ($row['active'] == 1) {
	if ($row['status'] > 0) {
		if (isset($_POST['sub_btn']) && isset($_POST['amount']) && intval($_POST['amount'])>=1 && isset($_POST['nomer']) && $_POST['nomer']!="" && $_POST['fio']!="" && $_POST['phone']!="") {
			$amount = abs(intval($_POST["amount"]));
			$nomer = mysql_escape_string($_POST["nomer"]);
			$phone = mysql_escape_string($_POST["phone"]);
			$fio = mysql_escape_string($_POST["fio"]);
			if ($row['akwa'] - $amount >= 0) {
				$fee = intval($amount)*0.05;
				mysql_query("update users set akwa=akwa-".$amount." where login='".$row['login']."'");
				mysql_query("insert into vyvod ( login, amount, karta, fio, phone, post_time ) values ( '".$row['login']."', ".($amount-$fee).", '".$nomer."', '".$fio."', '".$phone."', '".date('Y-m-d H:i:s')."')");
				$message2 = '<div class="alert alert-success" role="alert">
												Запрос успешно отправлен. Комиссия составляет 5%.<br>Деньги поступят в ближайщее время.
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
	if ($_SESSION['login'] == 'admin') {
?>

$.noConflict();
jQuery( document ).ready(function( $ ) {
	$(".withdr").on('click',function(e) {
		e.preventDefault();
		var id = $(this).data('id');
		$.ajax({
			type: "POST",
			url: "confirm_withdraw.php",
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
			url: "cancel_withdraw.php",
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
        <div class="content-page">

            <!-- Start content -->
            <div class="content">

                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Вывод средств</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Вывод средств</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->

<?php
	if ($_SESSION['login'] != 'admin') {
?>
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
                                            <div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">Сумма</label>
                                                <input name="amount" type="number" class="form-control" min="1" placeholder="Введите сумму (мин. 100)" onkeypress="return isNumberKey(event)">
                                            </div>
											<div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">ФИО</label>
                                                <input name="fio" type="text" class="form-control" placeholder="Введите свой ФИО" onkeypress="return isNumberKey(event)">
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
				$result2 = mysql_query("select * from vyvod where login='".$row['login']."'");
			}
			else {
				$q = "";
				if ($st != "") $q = " where login = '".$st."'";
				$result2 = mysql_query("select * from vyvod".$q." order by id desc");
			}
			?>
				<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<strong class="card-title">Выводы</strong>
								</div>
								<div class="card-body table-responsive">
									<form method="post" action="withdraw.php">
									<input type="text" class="form-control" name="f_search" placeholder="Введите логин партнера" value="<?= $st ?>">
									<input type="submit" name="sub_btn" value="Поиск">
									</form>
									<table id="bootstrap-data-table-export" class="table table-striped table-bordered">
										<thead>
											<tr>
												<th>Логин</th>
												<th>Сумма</th>
												<th>Сумма в тг</th>
												<th>Телефон</th>
												<th>Номер карты</th>
												<th>ФИО</th>
												<th>Время</th>
												<th>Статус</th>
												<?php if ($_SESSION['login'] == 'admin') echo '<th>Действия</th>'; ?>
											</tr>
										</thead>
										<tbody>
											<?php
											$statuses = ['В обработке','Завершено','Возвращен'];
											if (mysql_num_rows($result2)>0) {
												
												while ($row2 = mysql_fetch_array($result2)) {
													echo '<tr>';
													echo '<td>'.$row2['login'].'</td>';
													echo '<td>'.$row2['amount'].'</td>';
													echo '<td>'.($row2['amount']*450).'</td>';
													echo '<td>'.$row2['phone'].'</td>';
													echo '<td>'.$row2['karta'].'</td>';
													echo '<td>'.$row2['fio'].'</td>';
													echo '<td>'.$row2['post_time'].'</td>';
													echo '<td>'.($statuses[$row2['status']]).'</td>';
													if ($_SESSION['login'] == 'admin') echo '<td><button type="submit" class="btn btn-success withdr" id="'.$row2['id'].'btn" data-id="'.$row2['id'].'" '.(($row2['status']>=1)?'disabled':'').'>Выдача</button></td>';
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
