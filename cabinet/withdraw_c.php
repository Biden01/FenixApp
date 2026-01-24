<?php

//header("Location: index.php");
//die();
// session_start(); // Убрано - вызывается в header.php
include("db_connect.php");
$title = 'Выводы';
$tablePageLayout = true;
include("header.php");
if (isset($_GET['type'])) $type = mysql_escape_string($_GET['type']); else $type = -1;
if (isset($_POST['f_search'])) $st = mysql_escape_string($_POST['f_search']); else $st = '';
// $row уже определен в header.php

	//if ($row['active'] == 1) {
	if ($row['status'] > 0) {
		if (isset($_POST['sub_btn2']) && isset($_POST['amount']) && intval($_POST['amount'])>=10 && isset($_POST['nomer']) && $_POST['nomer']!="" && $_POST['fio']!="" && $_POST['phone']!="") {
			//if ($amount <= $limits[$row['rang']]) {
			$amount = abs(intval($_POST["amount"]));
			$nomer = mysql_escape_string($_POST["nomer"]);
			$phone = mysql_escape_string($_POST["phone"]);
			$fio = mysql_escape_string($_POST["fio"]);
			$fee = 0;
			//$resx = mysql_query("select * from vyvod where login='".$_SESSION['login']."' and YEAR(post_time)=YEAR(CURDATE()) and MONTH(post_time)=MONTH(CURDATE())");
			//if (mysql_num_rows($resx) > 0) {
			if (($row['totalbonus'] - ($amount+$fee))  >= 0) {
				
				mysql_query("update users set totalbonus=totalbonus-".($amount+$fee)." where login='".$row['login']."'");
				mysql_query("insert into vyvod ( login, amount, karta, fio, phone, post_time ) values ( '".$row['login']."', ".($amount-$fee).", '".$nomer."', '".$fio."', '".$phone."', '".date('Y-m-d H:i:s')."')");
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
<style>
/* Card number: very small, cut with ... if too long */
.table .col-card {
    max-width: 50px;         /* you can try 100 / 80 */
    width: 50px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;      /* keep number on one line */
}

/* FIO: a bit wider but still small */
.table .col-fio {
    max-width: 50px;
    width: 50px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

</style>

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
	if ($_SESSION['login'] == '1') {

				$q = "";
				if ($st != "") $q = " where v.login = '".$st."'";
				if ($type >= 0) {
					if ($q != "") $q = $q + " and v.status = ".$type;
					else $q = " where v.status = ".$type;
				}
				$result2 = mysql_query("select v.*, u.type from vyvod as v left join users as u on u.login=v.login and u.type=0".$q." order by id desc");
			}
			?>
				<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header bg-transparent border-bottom border-warning border-opacity-25 d-flex justify-content-between align-items-center">
									<strong class="card-title text-white"><i class="ri-wallet-3-line me-2"></i>Выводы средств</strong>
									<div class="btn-group" role="group">
										<a href="withdraw_c.php?type=0" class="btn btn-sm btn-outline-warning <?= ($type == 0) ? 'active' : '' ?>">
											<i class="ri-time-line me-1"></i>В обработке
										</a>
										<a href="withdraw_c.php" class="btn btn-sm btn-outline-info <?= ($type == -1) ? 'active' : '' ?>">
											<i class="ri-file-list-line me-1"></i>Все
										</a>
									</div>
								</div>
								<div class="table-responsive bg-dark rounded-bottom p-3">
									<!-- Search will be auto-inserted by table-manager.js -->
									<table id="withdrawTable" class="table table-dark table-hover border-warning border-opacity-10 align-middle" data-table-manager='{"tableName": "withdrawals", "itemsPerPage": 40, "searchPlaceholder": "Поиск по логину, телефону, карте, ФИО..."}'>
									<thead class="table-light text-dark fw-bold">
										<tr>
											<th class="rounded-start">Логин</th>
											<th>Сумма</th>
											<th>Сумма в тг</th>
											<th>Тип партнера</th>
											<th>Телефон</th>
											<th class="col-card">Номер карты</th>
											<th class="col-fio">ФИО</th>
											<th>Время</th>
											<th>Статус</th>
											<?php if ($_SESSION['login'] == '1') echo '<th class="rounded-end">Действия</th>'; else echo '<th class="rounded-end"></th>'; ?>
										</tr>
									</thead>
										<tbody>
											<!-- Data will be loaded via AJAX -->
											<tr><td colspan="10" class="text-center py-4"><div class="spinner-border spinner-border-sm text-warning"></div></td></tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                    </div>


<?php
include("footer.php");
?>
