<?php

$title = 'Бонусы';
$tablePageLayout = true;
include('header.php');

$user_id = 0;
$st = isset($_POST['f_search']) ? mysql_escape_string($_POST['f_search']) : '';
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
								<h4 class="mb-sm-0">Бонусы</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Бонусы</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->
					
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mt-4">
								<div class="card-body">
                                    <h5 class="card-title mb-4">История начислений</h5>
									<div class="table-responsive">
									<table class="table table-hover align-middle text-nowrap">
										<thead class="table-light">
                                            <tr>
												<th scope="col" class="text-center rounded-start">#</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center">Тип бонуса</th>
												<th scope="col" class="text-center rounded-end">Дата</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											
											<?php
											$i = 1;
											$res = mysql_query("select * from m_transfer where login_id=".$row['id']." order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center text-muted"><?= $i++ ?></td>
                                                <td class="align-middle text-center">#<?= $rows['user_login'] ?></td>
                                                <td class="align-middle text-center fw-bold text-primary"><?= $rows['amount'] ?> QV</td>
												<td class="align-middle text-center"><span class="badge bg-warning text-dark">Реферальный</span></td>
												<td class="align-middle text-center text-muted"><?= $rows['sent_time'] ?></td>
                                            </tr>
											<?php
											}
											}
											
											$res = mysql_query("select * from binarybonus where user_id='".$row['id']."' and totalsum>0 order by id desc");
											if (mysql_num_rows($res) > 0 && $row['type'] != 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center text-muted"><?= $i++ ?></td>
                                                <td class="align-middle text-center">#<?= $row['id'] ?></td>
                                                <td class="align-middle text-center fw-bold text-primary"><?= $rows['totalsum']*$rates[$row['status2']] ?> QV</td>
												<td class="align-middle text-center"><span class="badge bg-success">Бинар</span></td>
												<td class="align-middle text-center text-muted"><?= $rows['post_date'] ?></td>
                                            </tr>
											<?php
											}
											}
											
											$res = mysql_query("select * from client_passive_bonus where user_id=".$row['id']."  order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center text-muted"><?= $i++ ?></td>
                                                <td class="align-middle text-center">#<?= $row['id'] ?></td>
                                                <td class="align-middle text-center fw-bold text-primary"><?= $rows['qv'] ?> QV</td>
												<td class="align-middle text-center"><span class="badge bg-info">Клиентский кешбэк</span></td>
												<td class="align-middle text-center text-muted"><?= $rows['paid_at'] ?></td>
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