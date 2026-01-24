<?php
session_start(); // Оставляем, т.к. header.php не подключается
include("db_connect.php");
include "smsc_api.php";
$liders = array('Olzha888', 'Millionersha777', 'Bankir888', 'Admin1', 'sholpan81', 'Umigold', 'Jaksa', 'magnat789', 'Mariam0909');

if (!isset($_SESSION['login'])) {
	header("Location: login.php");
	die();
}

$result = mysql_query("select * from users where login='".$_SESSION['login']."'");

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
	if ($row['login'] != '1') {
		header("Location: index.php");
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

$tablePageLayout = true;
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
                            <div class="card-header bg-transparent border-bottom border-warning border-opacity-25">
                                <strong class="card-title text-white"><i class="ri-user-search-line me-2"></i>Поиск пользователя</strong>
                            </div>
                            <div class="card-body bg-dark rounded-bottom">
								<?= ($message2!="")?$message2:""; ?>
								<div class="table-responsive">
								<!-- Search will be auto-inserted by table-manager.js -->
								<table id="clientsTable" class="table table-dark table-hover border-warning border-opacity-10 align-middle" data-table-manager='{"tableName": "clients", "itemsPerPage": 40, "searchPlaceholder": "Поиск по логину, ФИО, телефону..."}'>
                                    <thead class="table-light text-dark fw-bold">
                                        <tr>
                                            <th class="rounded-start">Логин</th>
                                            <th>Пароль</th>
											<th>ФИО</th>
                                            <th>Телефон</th>
											<th class="rounded-end">Действие</th>
                                        </tr>
                                    </thead>
                                    <tbody>
										<!-- Data will be loaded via AJAX -->
										<tr><td colspan="5" class="text-center py-4"><div class="spinner-border spinner-border-sm text-warning"></div></td></tr>
                                    </tbody>
                                </table>
								</div>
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
