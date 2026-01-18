<?php
include('header.php');

$user_id = 0;
$st = mysql_escape_string($_POST['f_search']);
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


        <div class="content-page">

            <!-- Start content -->
            <div class="content">

                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Транзакции</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Транзакции</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mb-3">
								<div class="card-header">
									<h5>Доходы от Бинар, Матчинг, Аплайн</h5>
								</div>
                                <div class="card-body">

                                    <table class="table table-responsive-xl">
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
											?>
                                        </tbody>
                                    </table>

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
									<h5>Переводы</h5>
								</div>
                                <div class="card-body">
								<div class="table table-responsive">
									<form method="post" action="report.php">
									<input type="text" class="form-control" name="f_search" placeholder="Введите логин партнера" value="<?= $st ?>">
									<input type="submit" name="sub_btn" value="Поиск">
									</form>
                                    <table class="table table-responsive-xl">
                                        <thead>
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">Логин</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center">Время</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php
											$i = 1;
										    $q = "";
											if ($st != "") $q = " receiver = '".$st."'";
											$res = mysql_query("select * from balance where".$q." sender='".$row['login']."' order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $rows['receiver'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['amount'] ?> $</td>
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
                            <!-- end card-->
                        </div>
					</div>

                    <!-- end row-->
						
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mb-3">
								<div class="card-header">
									<h5>Входящие переводы</h5>
								</div>
                                <div class="card-body">
								<div class="table table-responsive">
                                    <table class="table table-responsive-xl">
                                        <thead>
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">Логин</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center">Время</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php
											$i = 1;
											$res = mysql_query("select * from balance where receiver='".$row['login']."' order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $rows['sender'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['amount'] ?> $</td>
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
                            <!-- end card-->
                        </div>
					</div>

                    <!-- end row-->
					
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mb-3">
								<div class="card-header">
									<h5>Входящие транзакции</h5>
								</div>
                                <div class="card-body">

                                    <table class="table table-responsive-xl">
                                        <thead>
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">Логин</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Сумма</th>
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
												<td class="align-middle text-center"><?= $rows['sent_time'] ?></td>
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
                            <!-- end card-->
                        </div>
					</div>

                    <!-- end row-->
					
					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mb-3">
								<div class="card-header">
									<h5>Исходящие транзакции</h5>
								</div>
                                <div class="card-body">

                                    <table class="table table-responsive-xl">
                                        <thead>
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">Логин</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Сумма</th>
												<th scope="col" class="text-center">Время</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php
											$i = 1;
											$res = mysql_query("select * from m_transfer where user_login=".$row['login']." order by id desc");
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $rows['user_login'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['user_id'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['amount'] ?> $</td>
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
                            <!-- end card-->
                        </div>
					</div>

                    <!-- end row-->
						
					
				<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<strong class="card-title">Выводы</strong>
								</div>
								<div class="card-body table-responsive">
									<table id="bootstrap-data-table-export" class="table table-striped table-bordered">
										<thead>
											<tr>
												<th>Логин</th>
												<th>Сумма</th>
												<th>Сумма в тг</th>
												<th>Телефон</th>
												<th>Номер карты</th>
												<th>ФИО</th>
												<th>Время</th>
												<th>Статус</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$result2 = mysql_query("select * from vyvod where login='".$row['login']."' order by id desc");
											$statuses = ['В обработке','Завершено','Возвращен'];
											if (mysql_num_rows($result2)>0) {
												
												while ($row2 = mysql_fetch_array($result2)) {
													echo '<tr>';
													echo '<td>'.$row2['login'].'</td>';
													echo '<td>'.$row2['amount'].'</td>';
													echo '<td>'.($row2['amount']*450).'</td>';
													echo '<td>'.$row2['phone'].'</td>';
													echo '<td>'.$row2['karta'].'</td>';
													echo '<td>'.$row2['fio'].'</td>';
													echo '<td>'.$row2['post_time'].'</td>';
													echo '<td>'.($statuses[$row2['status']]).'</td>';
													echo '</tr>';
												}
												
											}
											else echo '<tr><td colspan="7">Нет запросов</td></tr>';
											?>
										</tbody>
									</table>
								</div>
							</div>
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