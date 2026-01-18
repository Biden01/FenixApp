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
	
function showChilds(elem) {
	var id = parseInt(elem.id);
	var queryString = 'user_id='+id;
	jQuery.ajax({
	url: "get_childs.php",
	data:queryString,
	type: "POST",
	success:function(data){
		var res = data;
		var refElement = document.getElementById("row_"+id);
		refElement.firstChild.innerHTML = '<button id="' + id + '_childs" onclick="removeChilds(this)"><i class="fa fa-minus"></i></button>';
		var parent = refElement.parentNode;
		for (let i = 0; i < res.length; i++) {
			var tr = document.createElement('tr');
			tr.setAttribute("id", "row_" + res[i].id);
			tr.innerHTML = '<td>&nbsp;&nbsp;<button id="' + res[i].id + '_childs" onclick="showChilds(this)"><i class="fa fa-plus"></i></button></td>' +
				'<td>' + res[i].id + '</td>' +
				'<td>' + res[i].phone + '</td>' +
				'<td>' + res[i].reg_time + '</td>';
			parent.insertBefore(tr, refElement.nextSibling);
		}
	},
	error:function (){}
	});	
}
	
function removeChilds(elem) {
	var id = parseInt(elem.id);
	var queryString = 'user_id='+id;
	jQuery.ajax({
	url: "get_childs.php",
	data:queryString,
	type: "POST",
	success:function(data){
		var res = data;
		var refElement = document.getElementById("row_"+id);
		refElement.firstChild.innerHTML = '<button id="' + id + '_childs" onclick="showChilds(this)"><i class="fa fa-plus"></i></button>';
		var parent = refElement.parentNode;
		for (let i = 0; i < res.length; i++) {
			document.getElementById("row_"+res[i].id).remove();
		}
	},
	error:function (){}
	});	
}

</script>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h1 class="page-header">Структура</h1>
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
											<th></th>
                                            <th>ID</th>
											<th>Телефон</th>
                                            <th>Дата регистрации</th>
                                        </tr>
                                    </thead>
                                    <tbody>
										<?php
										$result2 = mysql_query("select * from users where sponsor=".$row['id']." order by id desc");
										$total = 0;
										if (mysql_num_rows($result2)>0) {

											while ($row2 = mysql_fetch_array($result2)) {
												echo '<tr id="row_'.$row2['id'].'">';				
												echo '<td><button id="'.$row2['id'].'_childs" onclick="showChilds(this)"><i class="fa fa-plus"></i></button></td>';
												echo '<td>'.$row2['id'].'</td>';
												echo '<td>'.$row2['phone'].'</td>';
												echo '<td>'.$row2['reg_time'].'</td>';
												echo '</tr>';
											}
										}
										else echo '<tr><td colspan="3">Нет личников</td></tr>';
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