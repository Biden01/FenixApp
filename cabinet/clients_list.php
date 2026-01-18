<?php
session_start();
include("db_connect.php");

if ($_SESSION['login'] != '1') {
	header("Location: index.php");
	die();
}

$title = 'Клиенты';
include("header.php");

$st = mysql_escape_string($_POST['f_search']);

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
			url: "change_type.php",
			data: { 
				user_id: id
			},
			success: function(result) {
				$('#'+id+'type').html(result);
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
								<h4 class="mb-sm-0">Список клиентов</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Список клиентов</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->
				
		<?php
			if ($st == "") {
				$result2 = mysql_query("select * from users where type = 0 and id > 1 and status>0 order by id desc");
			}
			else {
				$q = " where login = '".$st."'";
				$result2 = mysql_query("select * from users".$q." order by id desc");
			}
		?>
				<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header bg-success-subtle">
									<strong class="card-title">Список клиентов</strong>
								</div>
								<div class="table-responsive border rounded-1" data-bs-theme="dark">
									<form method="post" action="clients_list.php">
									<div class="input-group">
									<input type="text" class="form-control rounded-0" name="f_search" placeholder="Введите логин клиента" value="<?= $st ?>">
									<input type="submit" name="sub_btn" class="btn btn-success rounded-0" value="Поиск">
									</div>
									</form>
									<table class="table table-dark table-bordered text-nowrap table-hover customize-table mb-0 align-middle">
                  						<thead class="text-dark fs-4">
											<tr>
												<th>Логин</th>
												<th>ФИО</th>
												<th>Телефон</th>
												<th>Тип партнера</th>
												<th>Время покупки</th>
												<th>Пакет</th>
												<th>Действия</th>
											</tr>
										</thead>
										<tbody>
											<?php
											if (mysql_num_rows($result2)>0) {
												
												while ($row2 = mysql_fetch_array($result2)) {
													echo '<tr>';
													echo '<td>'.$row2['login'].'</td>';
													echo '<td>'.$row2['fio'].'</td>';
													echo '<td>'.$row2['phone'].'</td>';
													echo '<td><span id="'.$row2['id'].'type">'.($row2['type']==1?'Лидер':'Клиент').'</span></td>';
													echo '<td>'.$row2['paid_time'].'</td>';
													echo '<td>'.$statuses[$row2['status']].'</td>';
													echo '<td><button type="submit" class="btn btn-success withdr" id="'.$row2['id'].'btn" data-id="'.$row2['id'].'">Изменить</button></td>';
													echo '</tr>';
												}
												
											}
											else echo '<tr><td colspan="7">Нет клиентов</td></tr>';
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
