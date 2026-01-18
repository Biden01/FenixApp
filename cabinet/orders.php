<?php

$title = 'Заказы';
include("header.php");
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");

$goods = ['', '1 упаковка на выбор', '2 упаковки на выбор', '4 упаковки на выбор', '8 упаковки на выбор'];

?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script>
function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}

$.noConflict();
jQuery( document ).ready(function( $ ) {
	$(".withdr").on('click',function(e) {
		e.preventDefault();
		var id = $(this).data('id');
		var status = $(this).data('status');
		$.ajax({
			type: "POST",
			url: "goods_status.php",
			data: { 
				user_id: id,
				goods_status: status
			},
			success: function(result) {
				$('#'+id+'btn').attr("disabled","true");
				$('#'+id+'btn').html("<i class='fa fa-check-circle'></i>");
			},
			error: function(result) {
				alert( id+'error');
			}
		});
	});	 
});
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
								<h4 class="mb-sm-0">Заказы</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Заказы</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->

<?php
	if ($_SESSION['login'] != 'admin') {
				$result2 = mysql_query("select * from users where login='".$row['login']."'");
			}
			else {
				$result2 = mysql_query("select * from users where status > 0 and id>1 order by goods asc, id asc");
			}
			?>
				<div class="row">
						<div class="col-md-12">
							<div class="card mt-5">
								<div class="card-header bg-success-subtle">
									<h5>Заказы</h5>
								</div>
								<div class="card-body">
									<div class="table-responsive">
									<table class="table table-bordered table-hover border-success">
										<thead class="bg-success text-white">
											<tr>
												<th>Номер заказа</th>
												<th>Дата</th>
												<th>Статус</th>
												<th>Покупатель</th>
												<th>Товары</th>
												<th>Телефон</th>
												<th>Город</th>
												<th>Адрес</th>
												<th>Действия</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$statuses = ['Ждет отправки','Отправлен','Получен'];
											if (mysql_num_rows($result2)>0) {
												
												while ($row2 = mysql_fetch_array($result2)) {
													echo '<tr>';													
													echo '<td>'.$row2['id'].'</td>';
													echo '<td>'.$row2['paid_time'].'</td>';
													echo '<td>'.$goods[$row2['status2']].'</td>';
													echo '<td>'.$row2['fio'].'</td>';
													echo '<td>'.$row2['phone'].'</td>';
													echo '<td>'.$row2['city'].'</td>';
													echo '<td>'.$row2['address'].'</td>';
													echo '<td>'.$statuses[$row2['goods']].'</td>';								
													if ($_SESSION['login'] == 'admin') echo '<td><button type="submit" class="btn btn-warning withdr" id="'.$row2['id'].'btn" data-id="'.$row2['id'].'" data-status="1" '.(($row2['goods']>=1)?'disabled':'').'>Отправить</button></td>';
													else echo '<td><button type="submit" class="btn btn-warning withdr" id="'.$row2['id'].'btn" data-id="'.$row2['id'].'" data-status="2" '.(($row2['goods']!=1)?'disabled':'').'>Подтвердить получение</button></td>';
													echo '</tr>';
												}
												
											}
											?>
										</tbody>
									</table>
									</div>
								</div>
							</div>
						</div>
                    </div>


<?php
include("footer.php");
?>
