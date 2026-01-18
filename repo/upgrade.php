<?php
//header('Location: index.php');
//die();
session_start();
include("db_connect.php");
include("header.php");

$limits = [0, 75, 150, 300, 500, 1500, 2500, 3000, 3500, 4500, 5000, 6000, 8000, 10000];
$bls = [0, 12, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0, 0];
$rates = [0, 0.08, 0.08, 0.08, 0.10, 0.10, 0.10, 0.13, 0.15, 0.16, 0.16, 0.17, 0.17, 0.20];
$liders = [0, 0, 0, 0, 0, 0, 0, 0, 300, 800, 1000, 5000, 10000];
$apartments = [0, 0, 0, 0, 0, 0, 0, 0, 200, 300, 500, 0, 0];
$bonus_rates = [0, 0.15, 0.15, 0.15, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20];
$quickstart = [0, 1.8, 3.75, 7.5, 24, 48, 96, 0, 0, 0, 0, 0];
$amounts = [0, 25, 50, 90, 160, 350, 670, 0, 0, 0, 0, 0];
$milestones = [0, 150, 300, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Guest', 'Beginner', 'Consultant', 'Advisor', 'Partner', 'Manager', 'Director', 'Gold Director', 'President', 'Council', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Rich Holder'];

	if ($row['status'] > 0) {
		if (isset($_POST['sub_btn'])) {
			$status = intval($_POST["to_status"]);
			if ($row['status'] < $status) {
				$amount = $amounts[$status] - $amounts[$row['status']];
				$bls = $bls[$status] - $bls[$row['status']];
				if ($row['akwa'] - $amount >= 0) {
					$product_sponsor = mysql_result(mysql_query("select status from users where id=".$row['sponsor']),0);
					mysql_query("update users set ref_bon = ref_bon+".($bls*$bonus_rates[$product_sponsor]).", akwa=akwa+".($bls*$bonus_rates[$product_sponsor])." where id=".$row['sponsor']);
					mysql_query("update users set akwa=akwa-".$amount.", status=".$status." where id='".$row['id']."'");
					//mysql_query("update users set akwa=akwa+".$bonus.", ref_bon = ref_bon+".$bonus." where id=".$row['sponsor']);
					//mysql_query("update m_transfer set amount=".$bonuses[$status].", line=".$bls[$status].", status=".$status." where user_id=".$row['id']);
					mysql_query("insert into m_transfer ( login_id, amount, line, status, user_login, user_id, product, sent_time ) values (".$row['sponsor'].", ".($bls*$bonus_rates[$product_sponsor]).", '".($bls[$status] - $bls[$row['status']])."', ".$status.", '".$row['login']."', ".$row['id'].", 'реферальный', '".date('Y-m-d H:i:s')."') ");
					mysql_query("update matrix_s set status=".$status.", revenue=revenue+".($bls[$status]-$bls[$row['status']])." where login_id=".$row['id']);
					mysql_query("insert into upgrades (user_id, old_status, new_status, post_time) values (".$row['id'].", ".$row['status'].", ".$status.", '".date('Y-m-d H:i:s')."')");
					$sponsor = $row['sponsor'];
					$flag_s = true;
					while ($sponsor > 0 && $flag_s) {			
						$res_sponsor = mysql_query("select * from users where id=".$sponsor);
						if (mysql_num_rows($res_sponsor) > 0) {
							$row_sponsor = mysql_fetch_array($res_sponsor);
							$eligible = 0;
							$resx = mysql_query("select status from users where sponsor=".$sponsor." order by status desc, id asc limit 0,3");
							while ($rowx = mysql_fetch_array($resx)) {
								if ($rowx['status'] >= $row_sponsor['status']) $eligible++;	
							}
							if ($eligible == 3) {// && ($row_sponsor['revenue']+$bls[$product_id+1])>=$milestones[$row_sponsor['status']+1]) {
								mysql_query("update matrix_s set revenue=revenue+".($bls[$status]-$bls[$row['status']]).", status=status+1 where login_id=".$sponsor);
								mysql_query("update users set revenue=revenue+".($bls[$status]-$bls[$row['status']]).", status=status+1 where id=".$sponsor);
								if ($row_sponsor['status'] > 7) mysql_query("update users set akwa=akwa+".($liders[$row_sponsor['status']])." where id=".$sponsor);
								mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$sponsor.", ".$row_sponsor['status'].", ".($row_sponsor['status']+1).", '".date('Y-m-d H:i:s')."')");
							}
							else {
								mysql_query("update matrix_s set revenue=revenue+".($bls[$status]-$bls[$row['status']])." where login_id=".$sponsor);
								mysql_query("update users set revenue=revenue+".($bls[$status]-$bls[$row['status']])." where id=".$sponsor);
							}
							$sponsor = $row_sponsor['sponsor'];
						}
						else $flag_s = false;
					}
					$message2 = '<div class="alert alert-success" role="alert">
													Вы успешно обновили статус.
												</div>';				
				}
				else {
					$message2 = '<div class="alert alert-danger" role="alert">
													Недостаточно средств.
												</div>';
				}
			}
			else {
					$message2 = '<div class="alert alert-danger" role="alert">
													Выбранный статус должен быть выше текущего статуса.
												</div>';
				}
		}
	}
?>
        <div class="content-page">

            <!-- Start content -->
            <div class="content">

                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Апгрэйд</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Апгрэйд</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->

                <div class="row">

                     <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title">Апгрэйд</strong>
                            </div>
                            <div class="card-body">
                                <!-- Credit Card -->
                                <div id="pay-invoice">
                                    <div class="card-body">
                                        <form action="upgrade.php" method="post">
                                            <div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">На какой статус</label>
                                                <select class="form-control" name="to_status">
													<option value="2"><?= $statuses[2] ?></option>
													<option value="3"><?= $statuses[3] ?></option>
													<option value="4"><?= $statuses[4] ?></option>
													<option value="5"><?= $statuses[5] ?></option>
													<option value="6"><?= $statuses[6] ?></option>
												</select>
                                            </div>
											<div>
												<input id="payment-button" name="sub_btn" type="submit" class="btn btn-lg btn-primary btn-block" value="Обновить">

												<?php
													if ($message2!="") echo $message2;
												?>
											</div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div> <!-- .card -->
						</div>
					</div>


<?php
include("footer.php");
?>
