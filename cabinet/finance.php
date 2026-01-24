<?php
$tablePageLayout = true;
include('header.php');

$user_id = 0;
$resu = mysql_query("select user_id from matrix_v where login_id=".$row['id']);
if (mysql_num_rows($resu) > 0) {
	$user_id = mysql_result($resu, 0);
	$directs = mysql_result(mysql_query("select count(*) from users where sponsor=".$row['id']." and status>0"), 0);
}

$limits = [0, 60000, 100000, 150000, 200000, 300000, 350000, 500000, 1000000];
$liders = [0, 0, 0, 0, 0, 0, 1000, 2000, 5000, 10000];
$bls = [0, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0];
$rates = [0, 0.05, 0.07, 0.07, 0.10, 0.10, 0.13, 0.13, 0.16, 0.16];
$milestones = [0, 0, 600, 5000, 15000, 30000, 100000, 500000, 1500000];
$statuses = ['', 'Start', 'Partner', 'Basic', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Shareholder'];

	if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png'; else $avatar = 'assets/images/avatars/avatar.png';

?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Мои доходы</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Мои доходы</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->
					
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">Логин</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center">Тип бонуса</th>
												<th scope="col" class="text-center">Время</th>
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
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $rows['user_login'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['user_id'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['amount'] ?> $</td>
												<td class="align-middle text-center"><?= $rows['product'] ?></td>
												<td class="align-middle text-center"><?= $rows['sent_time'] ?></td>
                                            </tr>
											<?php
											}
											}
											$res = mysql_query("select * from bbs where user_id=".$row['id']);
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $row['login'] ?></td>
                                                <td class="align-middle text-center"><?= $row['id'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['amount'] ?> $</td>
												<td class="align-middle text-center">Quick Start</td>
												<td class="align-middle text-center"><?= $rows['post_time'] ?></td>
                                            </tr>
											<?php
											}
											}
											if ($row['status2'] > 2) {
											?>
											<tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $row['login'] ?></td>
                                                <td class="align-middle text-center"><?= $row['id'] ?></td>
                                                <td class="align-middle text-center">8$</td>
												<td class="align-middle text-center">Welcome Bonus</td>
												<td class="align-middle text-center"><?= $row['reg_time'] ?></td>
                                            </tr>
											<?php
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
                            <div class="card mb-3">
								<div class="card-header">
									<h5>Доходы от Бинар, Матчинг, Аплайн</h5>
								</div>
                                <div class="card-body">

                                    <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center">Тип бонуса</th>
												<th scope="col" class="text-center">Дата</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php
											$i = 1;
											$res = mysql_query("select * from binarybonus where user_id='".$row['id']."' order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $row['id'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['totalkzt'] ?> $</td>
												<td class="align-middle text-center">Бинар</td>
												<td class="align-middle text-center"><?= $rows['post_date'] ?></td>
                                            </tr>
											<?php
											}
											}
											
											$res = mysql_query("select post_time, sum(amount) as total from upline where user_id='".$row['id']."' and amount>0 group by post_time order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $row['id'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['total'] ?> $</td>
												<td class="align-middle text-center">Аплайн</td>
												<td class="align-middle text-center"><?= $rows['post_time'] ?></td>
                                            </tr>
											<?php
											}
											}

											// REMOVED: Matching bonus section
											/*
											$res = mysql_query("select * from matchingbonus where user_id='".$row['id']."' order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $row['id'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['total'] ?> $</td>
												<td class="align-middle text-center">Матчинг</td>
												<td class="align-middle text-center"><?= $rows['post_date'] ?></td>
                                            </tr>
											<?php
											}
											}
											*/
											?>
                                        </tbody>
                                    </table>
                                    </div>

                                </div>
                            </div>
                            <!-- end card-->
                        </div>
					</div>

                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->
<?php
include('footer.php');
?>