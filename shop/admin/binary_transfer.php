<?php
session_start();

include('db_connect.php');

$flag = false;
$result = mysql_query("select * from users where phone='".$_SESSION['phone']."'");
if (mysql_num_rows($result) != 0 && $_SESSION['phone']=='87757757575') {
	$row = mysql_fetch_array($result);	
	date_default_timezone_set('Asia/Aqtau');
	$date = date('Y-m-d H:i:s');
	$akwa = $row['akwa'];
	if (isset($_POST['sub_btn'])) {
	$now = time(); // or your date as well
	
	$amount = $_POST['amount'];
	$id = intval($_POST['user_id']);

			$res = mysql_query("select * from users where id=".$id);
			if (mysql_num_rows($res) > 0) {
				mysql_query("update users set akwa = akwa+".$amount." where id=".$id);
				mysql_query("insert into balance (sender, receiver, amount, sent_time) values (1, ".$id.", ".$amount.", '".date('Y-m-d H:i:s')."')");
				$message2 = 'Вы успешно отправили средства';
				
				//header("Location: withdrawn.php");
				//die();

			} 
			else $message2 = 'Пользователь с таким ID не существует.';

	}
}
else {
	header("Location: index.php");
	die();
}

mysql_close();
include('header.php');
?>
<script>
function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}
</script>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h1 class="page-header">Пополнить баланс</h1>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                <div class="row">

                     <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title">Пополнить баланс</strong>
                            </div>
                            <div class="card-body">
                                <!-- Credit Card -->
                                <div id="pay-invoice">
                                    <div class="card-body">
                                        <form action="binary_transfer.php" method="post">
                                            <div class="form-group">
                                                <label for="cc-payment" class="control-label mb-1">Сумма</label>
                                                <input name="amount" type="number" class="form-control" min="10" placeholder="Введите сумму" onkeypress="return isNumberKey(event)">
                                            </div>
                                                <div class="form-group">
                                                    <label for="cc-name" class="control-label mb-1">ID</label>
                                                    <input name="user_id" type="text" class="form-control" placeholder="Введите ID">
                                                </div>
                                                <div>
                                                    <input id="payment-button" name="sub_btn" type="submit" class="btn btn-lg btn-success btn-block" value="Отправить">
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
				</div><!-- .animated -->
			</div><!-- .content -->
</div><!-- /#right-panel -->
<!-- Right Panel -->

<?php
include("footer.php");
?>