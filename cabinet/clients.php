<?php
session_start();
include("db_connect.php");
include "smsc_api.php";
$liders = array('Olzha888', 'Millionersha777', 'Bankir888', 'Admin1', 'sholpan81', 'Umigold', 'Jaksa', 'magnat789', 'Mariam0909');
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
	if ($row['login'] != '1') {
		header("Location: ../index.php");
		die();
	}
	if (isset($_POST['sub_btn'])) {
		$st = mysql_escape_string($_POST['f_search']); 
		$st2 = mysql_escape_string($_POST['f_search2']);
	}
	else { $st = ""; $st2 = ""; }
}
else {
	header("Location: ../index.php");
	die();
}

	if (strlen($st) > 0 && $_SESSION['login'] != '1') {
		$parent_login = $st;
		while ($parent_login != $_SESSION['login'] && $parent_login != '') {
			$res = mysql_query("select * from users where login='".$parent_login."'");
			if (mysql_num_rows($res) > 0) {
				$row_s = mysql_fetch_array($res);
				$parent_login = $row_s["sponsor"];
			}
			else {
				break;	
			}
		}
		if ($parent_login != $_SESSION['login']) {
			$st = '';
			$message2 = '<div class="alert alert-danger">Данный логин не является Вашим партнером</div>';
		}
	}

function is_in_binary($st, $m) {
	$arr = array();
	$arr[0] = $st;
	$i = 0; $n = 1; $flag_s = false;
	while ($arr[$i] != $_SESSION['login'] && $arr[$i] != 'admin' && $i < $n && !$flag_s) {
		$result2 = mysql_query("select sponsor_login from ".$m." where user_login='".$arr[$i]."'");

		if (mysql_num_rows($result2) > 0) {
			while ($row2 = mysql_fetch_array($result2)) {
				$arr[$n] = trim($row2['sponsor_login']);
				//echo $arr[$n].'<br>';
				if ($arr[$n] == $_SESSION['login']) {
					$flag_s = true;
					break;
				}
				$n++;
			}
		}
		$i++;
	}
	return $flag_s;
}

include("header.php");
?>
<script>
		$('table').dataTable({bFilter: false, bInfo: false});	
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
								<h4 class="mb-sm-0">Поиск партнера</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Поиск партнера</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->
                    <div class="row">

                    <div class="col-md-12">
                        
						 <div class="card mt-5">
                            <div class="card-header bg-success-subtle">
                                <strong class="card-title">Поиск пользователя</strong>
                            </div>
                            <div class="card-body">
								<form method="post" action="clients.php">
								<div class="input-group">
									<input type="text" class="form-control" name="f_search" placeholder="Введите ID партнера" value="<?= $st ?>">
									<input type="text" class="form-control" name="f_search2" placeholder="Введите ФИО партнера" value="<?= $st2 ?>">
									<input type="submit" name="sub_btn" class="btn btn-success rounded-0" value="Поиск">
								</div>
								</form>
								<?= ($message2!="")?$message2:""; ?>
								<table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                    <thead class="bg-success">
                                        <tr>
                                            <th>ID</th>		
                                            <th>Пароль</th>
											<th>ФИО</th>
                                            <th>Телефон</th>
											<th>Действие</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                
										<?php
																			if (strlen($st) > 0) $result2 = mysql_query("select * from users where id<>1 and login = '".$st."' order by id asc");
										else if (strlen($st2) > 0) $result2 = mysql_query("select * from users where id<>1 and fio like '%".$st2."%' order by id asc");

																			if (mysql_num_rows($result2)>0) {

																				while ($row2 = mysql_fetch_array($result2)) {
																					echo '<tr>';
																					echo '<td>'.$row2['id'].'</td>';
																					echo '<td>'.$row2['pass'].'</td>';
																					echo '<td>'.$row2['fio'].'</td>';
																					echo '<td>'.$row2['phone'].'</td>';
																					echo '<td><a href="user_detail.php?uid='.$row2['login'].'" class="btn btn-warning">Изменить</a></td>';
																					echo '</tr>';
																				}

																			}
																			else echo '<tr><td colspan="5">Нет пользователя</td></tr>';
										?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div>
            </div><!-- .animated -->
			</div>
            <!-- End of Main Content -->

<?php
	include("footer.php");
?>
