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
                            <h1 class="page-header">Покупки</h1>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
			
                <div class="row">
                    <div class="col-md-12">
                        
						 <div class="card">
                            <div class="card-body">
								<?= ($message2!="")?$message2:""; ?>
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Название</th>
											<th>Количество</th>
                                            <th>Цена</th>
											<th>Общая сумма</th>
											<th>Время</th>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php
										$result2 = mysql_query("select p.name, op.quantity, op.price, op.post_time from orders as o, orders_products as op, products as p where o.user_id='".$row['phone']."' and o.id=op.order_id and p.id=op.product_id order by op.id desc");
										if (mysql_num_rows($result2)>0) {

											while ($row2 = mysql_fetch_array($result2)) {
												echo '<tr>';
												echo '<td>'.$row2['name'].'</td>';
												echo '<td>'.$row2['quantity'].'</td>';
												echo '<td>'.$row2['price'].' тг</td>';
												echo '<td>'.($row2['quantity']*$row2['price']).' тг</td>';
												echo '<td>'.$row2['post_time'].'</td>';
												echo '</tr>';
											}
										}
										else echo '<tr><td colspan="5">Нет покупок</td></tr>';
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