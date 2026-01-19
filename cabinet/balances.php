<?php

$title = 'Пополнения';
$tablePageLayout = true;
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
                            <div class="card mt-5 bg-transparent border-0">
								<div class="card-header bg-transparent border-bottom border-warning border-opacity-25">
									<h5 class="text-white mb-0"><i class="ri-funds-line me-2"></i>Пополнения баланса</h5>
								</div>
                                <div class="card-body bg-dark rounded-bottom p-0 mt-3 rounded">
									<div class="table-responsive">
									<!-- Search will be auto-inserted by table-manager.js -->
									<table id="balancesTable" class="table table-dark table-hover border-warning border-opacity-10 align-middle mb-0 rounded" data-table-manager='{"tableName": "balances", "itemsPerPage": 40, "searchPlaceholder": "Поиск по ID, сумме..."}'>
										<thead class="table-light text-dark fw-bold">
                                            <tr>
												<th scope="col" class="text-center rounded-start">#</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center rounded-end">Дата</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<!-- Data will be loaded via AJAX -->
											<tr><td colspan="4" class="text-center py-4"><div class="spinner-border spinner-border-sm text-warning"></div></td></tr>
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