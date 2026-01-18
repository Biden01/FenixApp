<?php
session_start();
include("db_connect.php");
$result = mysql_query("select * from users where login='".$_SESSION['phone']."'");

if (mysql_num_rows($result) != 0 && ($_SESSION['phone']=='1')) {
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
                            <h1 class="page-header">Категории</h1>
						<a href="category_add.php" class="btn btn-success">Добавить категорию</a>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
			
                <div class="row">
                    <div class="col-md-12">
                        
						 <div class="card">
                            <div class="card-body">
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
											<th>ID</th>
                                            <th>Название</th>
											<th>Фото</th>
                                            <th>Дата изменения</th>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php
										$result2 = mysql_query("select * from category order by id desc");
										$total = 0;
										if (mysql_num_rows($result2)>0) {

											while ($row2 = mysql_fetch_array($result2)) {
												echo '<tr>';					
												echo '<td>'.$row2['id'].'</td>';
												echo '<td><a href="category_edit.php?id='.$row2['id'].'">'.$row2['name'].'</a></td>';
												echo '<td><img class="d-block img-fluid" src="images/categories/'.$row2['id'].'.jpg" width="130px" /></td>';
												echo '<td>'.$row2['update_time'].'</td>';
												echo '</tr>';
											}
										}
										else echo '<tr><td colspan="5">Нет категории</td></tr>';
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