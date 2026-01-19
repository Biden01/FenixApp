<?php

//header("Location: index.php");
//die();
// session_start(); // Убрано - вызывается в header.php
include("db_connect.php");
$title = 'Выводы';
$tablePageLayout = true;
include("header.php");
if (isset($_POST['f_search'])) $st = mysql_escape_string($_POST['f_search']); else $st = '';
// $row уже определен в header.php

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
                            <div class="card-header bg-transparent border-bottom border-warning border-opacity-25">
                                <strong class="card-title text-white">Запрос на вывод</strong>
                            </div>
                            <div class="card-body rounded-bottom">
                                <!-- Credit Card -->
                                <div id="pay-invoice">
                                    <div class="card-body">
                                        <form action="withdraw_b.php" method="post">
                                            <div class="form-group mb-3 text-center">
                                                <label for="cc-payment" class="control-label mb-1 text-muted">Сумма</label>
                                                <input name="amount" type="number" class="form-control" min="10" placeholder="Введите сумму QV (мин. 10)" onkeypress="return isNumberKey(event)">
                                            </div>
											<div class="form-group mb-3 text-center">
                                                <label for="cc-payment" class="control-label mb-1 text-muted">ФИО</label>
                                                <input name="fio" type="text" class="form-control" placeholder="Введите свой ФИО">
                                            </div>
											<div class="form-group mb-3 text-center">
                                                <label for="cc-payment" class="control-label mb-1 text-muted">Телефон</label>
                                                <input name="phone" type="text" class="form-control" placeholder="Введите телефон">
                                            </div>
                                                <div class="form-group has-success mb-4 text-center">
                                                    <label for="cc-name" class="control-label mb-1 text-muted">Номер карты</label>
                                                    <input name="nomer" type="text" class="form-control" placeholder="Введите номер карты" onkeypress="return isNumberKey(event)">
													
                                                </div>
                                                <div>
                                                    <input id="payment-button" name="sub_btn" type="submit" class="btn btn-warning w-100 fw-bold" value="Отправить">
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
				$result2 = mysql_query("select * from vyvod_b".$q." order by id desc LIMIT 40");
			}
			?>
				<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header bg-transparent border-bottom border-warning border-opacity-25">
									<strong class="card-title text-white">Выводы</strong>
								</div>
								<div class="table-responsive rounded-bottom p-3">
									<form method="post" action="withdraw_b.php" class="mb-3">
									<div class="input-group">
									<input type="text" class="form-control" name="f_search" placeholder="Введите логин партнера" value="<?= $st ?>">
									<button type="submit" name="sub_btn" class="btn btn-warning fw-bold">Поиск</button>
									</div>
									</form>
									<table id="withdraw_bTable" class="table table-hover border-warning border-opacity-10 align-middle" data-table-manager='{"tableName": "withdraw_b", "itemsPerPage": 40, "searchPlaceholder": "Поиск..."}'>
                  						<thead class="table-light text-dark fw-bold">
											<tr>
												<th class="rounded-start">Логин</th>
												<th>Сумма</th>
												<th>Телефон</th>
												<th>Номер карты</th>
												<th>ФИО</th>
												<th>Время</th>
												<th>Статус</th>
												<?php if ($_SESSION['login'] == '1') echo '<th class="rounded-end">Действия</th>'; else echo '<th class="rounded-end"></th>'; ?>
											</tr>
										</thead>
										<tbody>
											<!-- Data will be loaded via AJAX -->
											<tr><td colspan="8" class="text-center py-4"><div class="spinner-border spinner-border-sm text-warning"></div></td></tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                    </div>


<?php
include("footer.php");
?>
