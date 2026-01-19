<?php
// session_start(); // Убрано - вызывается в header.php
include("db_connect.php");
session_start(); // Временно добавляем для проверки

if (!isset($_SESSION['login']) || $_SESSION['login'] != '1') {
	header("Location: index.php");
	die();
}

$title = 'Клиенты';
$tablePageLayout = true; // Включаем полноэкранный режим для таблицы
include("header.php");

if (isset($_POST['f_search'])) $st = mysql_escape_string($_POST['f_search']); else $st = '';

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
	// Use event delegation for dynamically loaded content
	$(document).on('click', '.withdr', function(e) {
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
					<!-- Page Title Row -->
					<div class="row">
						<div class="col-12">
							<div class="page-title-box d-sm-flex align-items-center justify-content-between">
								<h4 class="mb-sm-0"><i class="ri-team-line me-2"></i>Список клиентов</h4>
							</div>
						</div>
					</div>
					<!-- Table Row -->
					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-body">
									<div class="table-responsive">
										<table id="clientsListTable" class="table table-hover align-middle" data-table-manager='{"tableName": "clients_list", "itemsPerPage": 100, "searchPlaceholder": "Поиск по логину, ФИО, телефону..."}'>
											<thead class="table-light">
												<tr>
													<th><i class="ri-user-line me-1"></i>Логин</th>
													<th class="col-fio"><i class="ri-account-box-line me-1"></i>ФИО</th>
													<th><i class="ri-phone-line me-1"></i>Телефон</th>
													<th><i class="ri-shield-star-line me-1"></i>Тип партнера</th>
													<th><i class="ri-time-line me-1"></i>Время покупки</th>
													<th><i class="ri-gift-line me-1"></i>Пакет</th>
													<th><i class="ri-settings-3-line me-1"></i>Действия</th>
												</tr>
											</thead>
											<tbody>
												<!-- Data will be loaded via AJAX -->
												<tr><td colspan="7" class="text-center py-5">
													<div class="spinner-border text-warning" role="status">
														<span class="visually-hidden">Загрузка...</span>
													</div>
													<p class="mt-3 text-muted">Загрузка данных...</p>
												</td></tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
                </div>


<?php
include("footer.php");
?>
