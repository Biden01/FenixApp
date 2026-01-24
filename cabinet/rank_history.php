<?php

$title = 'Бонусы';
$tablePageLayout = true;
include('header.php');

$user_id = 0;
$st = mysql_escape_string($_POST['f_search']);
$resu = mysql_query("select user_id from matrix_v where login_id=".$row['id']);
if (mysql_num_rows($resu) > 0) {
	$user_id = mysql_result($resu, 0);
	$directs = mysql_result(mysql_query("select count(*) from users where sponsor=".$row['id']." and status>0"), 0);
}

	if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png'; else $avatar = 'assets/images/avatars/avatar.png';

?>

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
								<h4 class="mb-sm-0">Историю рангов</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Историю рангов</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->
					
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mt-5">
								<div class="card-header bg-success-subtle">
									<h5>Историю рангов</h5>
								</div>
                                <div class="card-body">
									<div class="table-responsive">
									<table class="table table-bordered table-hover border-success">
										<thead class="bg-success text-white">
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Ранг</th>
												<th scope="col" class="text-center">Дата</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											
											<?php
											$i = 1;
											$res = mysql_query("select * from rangs where login=".$_SESSION['login']." order by id asc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center">#<?= $rows['login'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['rang'] ?></td>
												<td class="align-middle text-center"><?= $rows['post_time'] ?></td>
                                            </tr>
											<?php
											}
											}
											?>
                                        </tbody>
                                    </table>
									</div>
                                </div>
                            </div>
                            <!-- end card-->
                        </div>
					</div>

                    <!-- end row-->
					
                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->
<?php
include('footer.php');
?>