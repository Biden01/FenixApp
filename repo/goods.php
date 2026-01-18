<?php
session_start();
include("db_connect.php");
include("header.php");
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");

$goods = ['', '', '2шт Спируллина 120 таблетка, 1шт 12 Трав масло полифитовое', '2шт Спируллина 120 таблетка, 2шт 12 Трав масло полифитовое', '3шт Спируллина 120 таблетка, 3шт 12 Трав масло полифитовое, 1шт Lion Man, 1шт Rich Heart, 1шт Super Lady, 1шт Strong Man', '4шт Спируллина 120 таблетка, 4шт 12 Трав масло полифитовое, 1шт Lion Man, 1шт Red Star, 1шт Rich Heart, 1шт Zhantaq, 1шт Super Lady, 1шт Strong Man', '5шт Спируллина 120 таблетка, 4шт 12 Трав масло полифитовое, 2шт Lion Man, 2шт Red Star, 1шт Rich Heart, 1шт Zhantaq, 1шт Luxury Lady, 1шт Super Lady, 1шт Strong Man'];

$goods2 = ['', '', '2шт Крем-карандаш АСД-2 Фракция, 1шт 12 Трав масло полифитовое', '2шт Крем-карандаш АСД-2 Фракция, 2шт 12 Трав масло полифитовое', '3шт Крем-карандаш АСД-2 Фракция, 3шт 12 Трав масло полифитовое, 1шт Lion Man, 1шт Rich Heart, 1шт Super Lady, 1шт Strong Man', '4шт Крем-карандаш АСД-2 Фракция, 4шт 12 Трав масло полифитовое, 1шт Lion Man, 1шт Red Star, 1шт Rich Heart, 1шт Zhantaq, 1шт Super Lady, 1шт Strong Man', '5шт Крем-карандаш АСД-2 Фракция, 4шт 12 Трав масло полифитовое, 2шт Lion Man, 2шт Red Star, 1шт Rich Heart, 1шт Zhantaq, 1шт Luxury Lady, 1шт Super Lady, 1шт Strong Man'];

$sirop_choice = ['', '1шт Rich Heart', '1шт Zhantaq', '1шт Luxury Lady', '1шт Super Lady', '1шт Strong Man']; 
$sirop_choice2 = ['', '2шт Rich Heart', '2шт Zhantaq', '2шт Luxury Lady', '2шт Super Lady', '2шт Strong Man']; 
$goods_choice = ['', '1шт 12 Трав масло полифитовое', '1шт Спируллина 120 таблетка']; 
$goods_choice2 = ['', '1шт 12 Трав масло полифитовое', '1шт Крем-карандаш АСД-2 Фракция']; 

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
        <div class="content-page">

            <!-- Start content -->
            <div class="content">

                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Получение товара</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Получение товара</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->

<?php
	if ($_SESSION['login'] != 'admin') {
				$result2 = mysql_query("select * from users where login='".$row['login']."'");
			}
			else {
				$result2 = mysql_query("select * from users where status > 0 order by goods asc, id asc");
			}
			?>
				<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<strong class="card-title">Получение товара</strong>
								</div>
								<div class="card-body table-responsive">
									<table id="bootstrap-data-table-export" class="table table-striped table-bordered">
										<thead>
											<tr>
												<th>ID</th>
												<th>ФИО</th>
												<th>Корзина</th>
												<th>Телефон</th>
												<th>Город</th>
												<th>Адрес</th>
												<th>Статус</th>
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
													echo '<td>'.$row2['fio'].'</td>';
													if ($row2['mongol'] == 0) {
														if ($row2['status2'] == 1) echo '<td>'.$sirop_choice[$row2['sirop1']].','.$goods_choice[$row2['sirop2']].'</td>';
														else if ($row2['status2'] == 2) echo '<td>'.$sirop_choice[$row2['sirop1']].','.$goods[$row2['status2']].'</td>';
														else if ($row2['status2'] == 3) echo '<td>'.$sirop_choice2[$row2['sirop1']].','.$goods[$row2['status2']].'</td>';
														else echo '<td>'.$goods[$row2['status2']].'</td>';
													}
													else {
														if ($row2['status2'] == 1) echo '<td>'.$sirop_choice[$row2['sirop1']].','.$goods_choice2[$row2['sirop2']].'</td>';
														else if ($row2['status2'] == 2) echo '<td>'.$sirop_choice[$row2['sirop1']].','.$goods2[$row2['status2']].'</td>';
														else if ($row2['status2'] == 3) echo '<td>'.$sirop_choice2[$row2['sirop1']].','.$goods2[$row2['status2']].'</td>';
														else echo '<td>'.$goods2[$row2['status2']].'</td>';
													}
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


<?php
include("footer.php");
?>
