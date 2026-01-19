<?php

//header("Location: index.php");
//die();
// session_start(); // Убрано - вызывается в header.php
include("db_connect.php");
$title = 'Выводы';
$tablePageLayout = true; // Включаем полноэкранный режим для таблицы
include("header.php");
if (isset($_GET['type'])) $type = mysql_escape_string($_GET['type']); else $type = -1;
if (isset($_POST['f_search'])) $st = mysql_escape_string($_POST['f_search']); else $st = '';
// $result уже определен в header.php как $row

	//if ($row['active'] == 1) {
	if ($row['status'] > 0) {
		if (isset($_POST['sub_btn']) && isset($_POST['amount']) && intval($_POST['amount'])>=10 && isset($_POST['nomer']) && $_POST['nomer']!="" && $_POST['fio']!="" && $_POST['iin']!="" && $_POST['phone']!="") {
			//if ($amount <= $limits[$row['rang']]) {
			$amount = abs(intval($_POST["amount"]));
			$nomer = mysql_escape_string($_POST["nomer"]);
			$phone = mysql_escape_string($_POST["phone"]);
			$fio = mysql_escape_string($_POST["fio"]);
			$iin = mysql_escape_string($_POST["iin"]);
			$fee = 0;
			//$resx = mysql_query("select * from vyvod where login='".$_SESSION['login']."' and YEAR(post_time)=YEAR(CURDATE()) and MONTH(post_time)=MONTH(CURDATE())");
			//if (mysql_num_rows($resx) > 0) {
			if (($row['totalbonus'] - ($amount+$fee))  >= 0) {
				
				mysql_query("update users set totalbonus=totalbonus-".($amount+$fee)." where login='".$row['login']."'");
				mysql_query("insert into vyvod ( login, amount, karta, iin, fio, phone, post_time ) values ( '".$row['login']."', ".($amount-$fee).", '".$nomer."', '".$iin."', '".$fio."', '".$phone."', '".date('Y-m-d H:i:s')."')");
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
<!-- Table column styles moved to fenix-cabinet.css for better text wrapping -->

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
                                        <form action="withdraw.php" method="post">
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
											<div class="form-group mb-3 text-center">
                                                <label for="cc-payment" class="control-label mb-1 text-muted">ИИН</label>
                                                <input name="iin" type="text" class="form-control" placeholder="Введите свой ИИН" onkeypress="return isNumberKey(event)">
                                            </div>
                                                <div class="form-group has-success mb-4 text-center">
                                                    <label for="cc-name" class="control-label mb-1 text-muted">IBAN номер (KZXXXXXXXXXXXXXXXXX) 20-значный</label>
                                                    <input name="nomer" type="text" class="form-control" placeholder="Введите номер IBAN (KZXXXXXXXXXXXXXXXXX) 20-значный">
													
                                                </div>
                                                <div>
                                                    <input id="payment-button" name="sub_btn" type="submit" class="btn btn-lg btn-primary btn-block" value="Отправить">
													<?php
													//if ($_SESSION['login'] == '1349') echo '<input id="payment-button" name="sub_btn" type="submit" class="btn btn-lg btn-primary btn-block" value="Отправить">';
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
				$result2 = mysql_query("select v.*, u.type from vyvod as v left join users as u on u.login=v.login where v.login='".$row['login']."'");
			}
			else {
				$q = "";
				if ($st != "") $q = " where v.login = '".$st."'";
				if ($type >= 0) {
					if ($q != "") $q = $q + " and v.status = ".$type;
					else $q = " where v.status = ".$type;
				}
				$result2 = mysql_query("select v.*, u.type from vyvod as v left join users as u on u.login=v.login".$q." order by id desc LIMIT 40");
			}
			?>
				<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header bg-transparent border-bottom border-warning border-opacity-25">
									<strong class="card-title text-white">Выводы</strong>
								</div>
								<div class="table-responsive rounded-bottom p-3">
									<form method="post" action="withdraw.php" class="mb-3">
									<div class="input-group">
									<input type="text" class="form-control" name="f_search" placeholder="Введите логин партнера" value="<?= $st ?>">
									<button type="submit" name="sub_btn" class="btn btn-warning fw-bold">Поиск</button>
									<a href="withdraw.php?type=0" class="btn btn-outline-warning">В обработке</a>
									<a href="withdraw.php" class="btn btn-outline-info">Все</a>
									</div>
									</form>
									<table id="withdrawalsTable" class="table table-hover border-warning border-opacity-10 align-middle" data-table-manager='{"tableName": "withdrawals", "itemsPerPage": 40, "searchPlaceholder": "Поиск по логину..."}'>
									<thead class="table-light text-dark fw-bold">
										<tr>
											<th class="rounded-start">Логин</th>
											<th>Сумма</th>
											<th>Сумма в тг</th>
											<th>Тип партнера</th>
											<th>Телефон</th>

											<!-- make these two small -->
											<th class="col-card">Номер карты/IBAN</th>
											<th class="col-fio">ФИО</th>
											
											<th>ИИН</th>
											<th>Время</th>
											<th>Статус</th>
											<?php if ($_SESSION['login'] == '1') echo '<th class="rounded-end">Действия</th>'; else echo '<th class="rounded-end"></th>'; ?>
										</tr>
									</thead>
										<tbody>
											<!-- Data will be loaded via AJAX -->
											<tr><td colspan="11" class="text-center py-4"><div class="spinner-border spinner-border-sm text-warning"></div></td></tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                    </div>


<?php
include("footer.php");
?>
