<?php
session_start();
include("db_connect.php");
include "smsc_api.php";
$result = mysql_query("select * from users where phone='".$_SESSION['phone']."'");

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
}
else {
	header("Location: ../index.php");
	die();
}

include("header.php");
?>
<script>
$(document).ready(function () {
	$('#bootstrap-data-table-export').DataTable({
		"order": [[ 2, "asc" ]]
	});
}
</script>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h1 class="page-header">Отчет</h1>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
			
                <div class="row">
                    <div class="col-md-12">
                        
						 <div class="card">
                            <div class="card-header">
                                <strong class="card-title">Поступления</strong>
                            </div>
                            <div class="card-body">
								<?= ($message2!="")?$message2:""; ?>
								<?php
								$total = mysql_result(mysql_query("select sum(amount) as total from transfer where user_id=".$row['id']." order by id desc"),0);
								?>
								<h5 class="text-danger font-weight-bold">Общий доход - <?= $total ?> тг</h5>
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Сумма</th>
                                            <th>Тип трансфера</th>
											<th>Время</th>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php
										$result2 = mysql_query("select * from transfer where user_id=".$row['id']." order by id desc");
										$total = 0;
										if (mysql_num_rows($result2)>0) {

											while ($row2 = mysql_fetch_array($result2)) {
												echo '<tr>';												
												echo '<td>'.$row2['amount'].' тг</td>';
												echo '<td>'.$row2['product'].'</td>';
												echo '<td>'.$row2['sent_time'].'</td>';
												echo '</tr>';
											}
										}
										else echo '<tr><td colspan="3">Нет транзакции</td></tr>';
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