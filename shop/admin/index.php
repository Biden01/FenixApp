<?php

session_start();
include('db_connect.php');
include "smsc_api.php";
include "m_func.php";
$result = mysql_query("select * from users where phone='".$_SESSION['login']."'");
$flag = false; $message = "";
date_default_timezone_set('Asia/Aqtau');

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);

	//if ($row['insta'] == '') {
	//	header("Location: profile.php");
	//	die();
	//} 

	if (isset($_POST['sub_btn'])) {
		if ($row['akwa'] >= 1500) {
			mysql_query("update users set akwa=akwa-1500, status=1, last_paid_time='".date('Y-m-d H:i:s')."' where phone='".$_SESSION['phone']."'");
			$flag = true;
			$row['akwa'] = $row['akwa'] - 1500;
			$row['status'] = 1;
			$row['last_paid_time'] = date('Y-m-d H:i:s');
		}
		else $message = '<div class="alert alert-danger" role="alert">
                                        Недостаточно средств.
                                    </div>';
	}
	
	if (isset($_POST['sub_btn3'])) {
		if ($row['akwa2'] >= 1500) {
			mysql_query("update users set akwa2=akwa2-1500, status=1, last_paid_time='".date('Y-m-d H:i:s')."' where phone='".$_SESSION['phone']."'");
			$flag = true;
			$row['akwa2'] = $row['akwa2'] - 1500;
			$row['status'] = 1;
			$row['last_paid_time'] = date('Y-m-d H:i:s');
		}
		else $message = '<div class="alert alert-danger" role="alert">
                                        Недостаточно средств.
                                    </div>';
	}
	
	if ($row['last_paid_time'] != '0000-00-00 00:00:00' && $row['status'] == 1) {
		$datediff = time() - strtotime($row['last_paid_time']);
		$days = round($datediff / (60 * 60 * 24));
		if ((150-$days) >= 0) $days_left = 150 - $days;
		else {
			$days_left = 0;
			if ($row['id']>16) {
				mysql_query("update users set status=0 where phone='".$_SESSION['phone']."'");
				$row['status'] = 0;
			}
		}
	}
	else $days_left = 0;
	
	if (isset($_POST['sub_btn2'])) {
		if ($row['akwa2'] >= 5000) {
			mysql_query("update users set akwa2=akwa2-5000, pro=2500, status2=1, last_paid_time2='".date('Y-m-d H:i:s')."' where phone='".$_SESSION['phone']."'");
			$flag2 = true;
			$row['akwa2'] = $row['akwa2'] - 5000;
			$row['status2'] = 1;
			$row['last_paid_time2'] = date('Y-m-d H:i:s');
		}
		else $message2 = '<div class="alert alert-danger" role="alert">
                                        Недостаточно средств.
                                    </div>';
	}
	
	if ($row['last_paid_time2'] != '0000-00-00 00:00:00' && $row['status2'] == 1) {
		$datediff2 = time() - strtotime($row['last_paid_time2']);
		$days2 = round($datediff2 / (60 * 60 * 24));
		if ((150-$days2) >= 0) $days_left2 = 150 - $days2;
		else {
			$days_left2 = 0;
			if ($row['id']>16) {
				mysql_query("update users set status2=0 where phone='".$_SESSION['phone']."'");
				$row['status2'] = 0;
			}
		}
	}
	else $days_left2 = 0;

	if (isset($_POST['sub_send1']) ) {
		$amount = abs(intval(mysql_escape_string($_POST['cash_amount'])));
		$user_id = intval(mysql_escape_string($_POST['cash_user_id']));
		$result_s = mysql_query("select id from users where user_id=".$user_id);
		if (mysql_num_rows($result_s)>0 && $user_id != $row['user_id'] && $row['status'] == 1 && ($row['akwa']-$amount)>0) {
			mysql_query("update users set akwa=akwa-".$amount." where phone='".$_SESSION['phone']."'");
			mysql_query("update users set akwa=akwa+".$amount." where user_id=".$user_id);
			mysql_query("insert into send_money ( user_id, shop_id, amount, post_time ) values ( ".$row['user_id'].", ".$user_id.", ".$amount.", '".date('Y-m-d H:i:s')."') ");
			$message2 = '<div class="alert alert-success" role="alert">
											Перевод отправлен успешно.
										</div>';
			$row['akwa'] = $row['akwa'] - $amount;
		}
	}

if ($flag) {
	$i = 1;
	$sponsor = $row['sponsor'];
	while ($sponsor>0 && $i <= 7) {
		$result_x = mysql_query("select sponsor, phone from users where user_id=".$sponsor);
		if (mysql_num_rows($result_x)>0) {
			$row_x = mysql_fetch_array($result_x);			
			if ($i == 1) $amount = 500; else $amount = 100;
			mysql_query("update users set akwa=akwa+".$amount." where user_id=".$sponsor);
			mysql_query("insert into transfer ( u_id, amount, line, user_id, type, product, sent_time ) values ( ".$sponsor.", ".$amount.", ".$i.", ".$row["user_id"].", 0, 0, '".date('Y-m-d H:i:s')."') ");
			echo mysql_error();
			if ($sponsor>7) {
				$sms_body = 'Вы получили '.$amount.' тг от ID '.$row['user_id'].' из '.$i.'-ой линий на сайте cashber . kz';
				$ph = '7'.substr($row_x['phone'],1,strlen($row_x['phone'])-1);
				list($sms_id, $sms_cnt, $cost, $balance) = send_sms($ph, $sms_body, 0, 0, 0, 0, false, "maxsms=3");
			}
			$sponsor = $row_x['sponsor'];
		}
		$i++;
	}
	mysql_query("update users set akwa=akwa+400 where id=0");
	$message = '<div class="alert alert-success" role="alert">
                                        Вы успешно активированы.
                                    </div>';
}
}
else {
	header("Location: login.php");
	die();
}



include("header.php");

?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script>

function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("myInput");

  /* Select the text field */
  copyText.disabled = false;
  copyText.select();

  /* Copy the text inside the text field */
  document.execCommand("copy");
  copyText.disabled = true;

}
</script>

            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h1 class="page-header">Обзор</h1>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                <div class="row">
		<div class="col-lg-6 col-md-6">
        <aside class="profile-nav alt">
            <section class="card">


                <ul class="list-group list-group-flush">
					<li class="list-group-item">
                        <i class="fa fa-id-card"></i> Ваш ID <span class="badge badge-warning pull-right"><?= $row['id'] ?></span>
                    </li>
                    <li class="list-group-item">
                        <i class="fa fa-phone"></i> Телефон <span class="badge badge-primary pull-right"><?= $row['phone'] ?></span>
                    </li>
					<li class="list-group-item">
                        <i class="fa fa-arrow-circle-up"></i> ID спонсора <span class="badge badge-info pull-right"><?= $row['sponsor'] ?></span>
                    </li>
					<li class="list-group-item">
                        <i class="fa fa-link"></i> Ссылка для приглашения <input type="text" class="form-control pull-left" id="myInput" disabled value="https://aishop.kz/admin/register.php?rel=<?= base64_encode($row['id']) ?>" /><br>
						<button type="button" class="btn btn-secondary" onclick="myFunction()">Скопировать реферальную ссылку</button>
                    </li>
                    <li class="list-group-item">
                        <a href="profile.php"> <i class="fa fa-cog"></i> Изменить данные</a>
                    </li>
                </ul>

            </section>
        </aside>
    </div>
					

            <div class="col-lg-6 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-money fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge"><?= $row["akwa"] ?></div>
                                            <div>тенге</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="#">
                                    <div class="panel-footer">
                                        <span class="pull-left">Баланс</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
            <!-- /#page-wrapper -->

        </div>
        <!-- /#wrapper -->
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Morris Charts JavaScript -->
        <script src="../js/raphael.min.js"></script>
        <script src="../js/morris.min.js"></script>
        <script src="../js/morris-data.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>

</html>