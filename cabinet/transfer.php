<?php

$title = 'Переводы';
$tablePageLayout = true;
include('header.php');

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
								<h4 class="mb-sm-0">Переводы</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Переводы</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->
					
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mt-5">
								<div class="card-header bg-transparent border-bottom border-warning border-opacity-25">
									<h5 class="text-white mb-0">Входящие переводы</h5>
								</div>
                                <div class="card-body rounded-bottom">
									<div class="table-responsive">
									<table class="table table-hover border-warning border-opacity-10 align-middle">
										<thead class="table-light text-dark fw-bold">
                                            <tr>
												<th scope="col" class="text-center rounded-start">#</th>
                                                <th scope="col" class="text-center">ID отправителя</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center rounded-end">Дата</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											
											<?php
											$i = 1;
											$res = mysql_query("select * from int_transfer where receiver=".$row['login']." order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center text-muted"><?= $i++ ?></td>
                                                <td class="align-middle text-center fw-medium text-warning">#<?= $rows['sender'] ?></td>
                                                <td class="align-middle text-center fw-bold"><?= $rows['amount'] ?> QV</td>
												<td class="align-middle text-center text-muted"><?= $rows['sent_time'] ?></td>
                                            </tr>
											<?php
											}
											} else {
                                                echo '<tr><td colspan="4" class="text-center text-muted py-4">Нет входящих переводов</td></tr>';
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
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mt-5">
								<div class="card-header bg-transparent border-bottom border-warning border-opacity-25">
									<h5 class="text-white mb-0">Исходящие переводы</h5>
								</div>
                                <div class="card-body rounded-bottom">
									<div class="table-responsive">
									<table class="table table-hover border-warning border-opacity-10 align-middle">
										<thead class="table-light text-dark fw-bold">
                                            <tr>
												<th scope="col" class="text-center rounded-start">#</th>
                                                <th scope="col" class="text-center">ID получателя</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center rounded-end">Дата</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											
											<?php
											$i = 1;
											$res = mysql_query("select * from int_transfer where sender=".$row['login']." order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center text-muted"><?= $i++ ?></td>
                                                <td class="align-middle text-center fw-medium text-warning">#<?= $rows['receiver'] ?></td>
                                                <td class="align-middle text-center fw-bold"><?= $rows['amount'] ?> QV</td>
												<td class="align-middle text-center text-muted"><?= $rows['sent_time'] ?></td>
                                            </tr>
											<?php
											}
											} else {
                                                echo '<tr><td colspan="4" class="text-center text-muted py-4">Нет исходящих переводов</td></tr>';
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