<?php

$title = 'Пополнения';
include('header.php');

if ($_SESSION['login'] != '1') {
	header('Location: index.php');
	die();
}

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
								<h4 class="mb-sm-0">Пополнения</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Пополнения</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->
					
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mt-5">
								<div class="card-header">
									<h5>Бонусы</h5>
								</div>
                                <div class="card-body">
									<div class="table-responsive">
									<table class="table table-bordered table-hover border-success">
										<thead class="bg-success text-white">
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center">Дата</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											
											<?php
											$i = 1;
											$res = mysql_query("select * from balance order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center">#<?= $rows['receiver'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['amount'] ?></td>
												<td class="align-middle text-center"><?= $rows['sent_time'] ?></td>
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