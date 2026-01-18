<?php
session_start();
/*if (!isset($_SESSION['phone'])) {
	echo '<script>alert("Перед покупкой нужно авторизоваться");</script>';
	header("Location: admin/login.php");
	die();
}*/

include("header.php");

$flag = false;
$res = mysql_query("select * from users where login='".$_SESSION['phone']."'");
$row = mysql_fetch_array($res);

if (isset($_POST['sub_btn'])) {
	if ($_POST['r_fio']!="" && $_POST['r_phone']!="" && $_POST['r_address']!="" && $_POST['r_city']!="") {
		$fio = mysql_real_escape_string($_POST['r_fio']);
		$phone = mysql_real_escape_string($_POST['r_phone']);
		$address = mysql_real_escape_string($_POST['r_address']);
		$city = mysql_real_escape_string($_POST['r_city']);
		$country = mysql_real_escape_string($_POST['r_country']);
		$zipcode = mysql_real_escape_string($_POST['r_zipcode']);
		
		if ($_SESSION['total_amount'] >= 10000) {
		if ($row['akwa'] >= $_SESSION['total_amount']) {
			mysql_query("update users set akwa=akwa-".$_SESSION['total_amount']." where login='".$_SESSION['phone']."'");
			mysql_query("insert into orders (user_id, amount, status, paid_time) values ('".$_SESSION['phone']."', ".$_SESSION['total_amount'].", 1, '".date("Y-m-d H:i:s")."')");
			$order_id = mysql_insert_id();
			mysql_query("insert into orders_info (order_id, fio, phone, address, city, country, zipcode, post_time) values (".$order_id.", '".$fio."', '".$phone."', '".$address."', '".$city."', '".$country."', '".$zipcode."', '".date("Y-m-d H:i:s")."')");
			foreach ($_SESSION['cart_item'] as $item) {
				mysql_query("insert into orders_products (order_id, product_id, quantity, price, post_time) values (".$order_id.", ".$item['code'].", ".$item['quantity'].", ".$item['price'].", '".date("Y-m-d H:i:s")."')");	
			}
			$message = '<div class="alert alert-success">Оплата прошла успешно.</div>';
			$flag = true;
			unset($_SESSION['cart_item']);
			$row['akwa'] = $row['akwa'] - $_SESSION['total_amount'];
			$fio = ""; $phone = ""; $address = ""; $city = ""; $country = ""; $zipcode = "";
		}
		else $message = '<div class="alert alert-danger">На балансе недостаточно средств.</div>';
		}
		else $message = '<div class="alert alert-danger">Общая сумма товаров должна превышать 10000 тг.</div>';
	}
	else $message = '<div class="alert alert-danger">Пожалуйста, заполните все поля.</div>';
}

if ($flag3) {
	$i = 1;
	$sponsor = $row['sponsor'];
	$total = $_SESSION['total_amount'];
	while ($sponsor>0 && $i <= 3) {
		$result_x = mysql_query("select sponsor from users where id=".$sponsor);
		if (mysql_num_rows($result_x)>0) {
			$row_x = mysql_fetch_array($result_x);			
			if ($i == 1) $amount = $total*0.10; else $amount = $total*0.05;
			mysql_query("update users set akwa=akwa+".$amount.", bonus=bonus+".$amount." where id=".$sponsor);
			mysql_query("insert into transfer ( u_id, amount, line, user_id, product, sent_time ) values ( ".$sponsor.", ".$amount.", ".$i.", ".$row["id"].", ".$order_id.", '".date('Y-m-d H:i:s')."') ");
			$sponsor = $row_x['sponsor'];
		}
		$i++;
	}
}
?>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="index.php">Главная</a>
                    <a class="breadcrumb-item text-dark" href="shop.php">Магазин</a>
                    <span class="breadcrumb-item active">Оплата</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Checkout Start -->
    <div class="container-fluid">
		<form method="post" action="checkout.php">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Информация о покупателе</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>ФИО</label>
                            <input name="r_fio" value="<?= $fio ?>" class="form-control" type="text" placeholder="Марат Маратов">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Телефон</label>
                            <input name="r_phone" value="<?= $phone ?>" class="form-control" type="text" placeholder="+7 777 777 7777">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Адрес</label>
                            <input name="r_address" value="<?= $address ?>" class="form-control" type="text" placeholder="123 улица">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Город</label>
                            <input name="r_city" value="<?= $city ?>" class="form-control" type="text" placeholder="Алматы">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Страна</label>
                            <input name="r_country" value="<?= $country ?>" class="form-control" type="text" placeholder="Казахстан">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Почтовый индекс</label>
                            <input name="r_zipcode" value="<?= $zipcode ?>" class="form-control" type="text" placeholder="060000">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Итого</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom">
                        <h6 class="mb-3">Товары</h6>
						<?php
						$total = 0;
						foreach ($_SESSION['cart_item'] as $item) {
						$total += $item['price']*$item['quantity'];
						?>
                        <div class="d-flex justify-content-between">
                            <p><?= $item['name'] ?> - <?= $item['quantity'] ?> шт</p>
                            <p><span class="badge badge-primary"><?= $item['price']*$item['quantity'] ?> тг</span></p>
                        </div>
						<?php } ?>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Всего</h5>
                            <h5><?= $total ?> тг</h5>
                        </div>
						<div class="d-flex justify-content-between mt-2">
                            <h5>На балансе</h5>
                            <h5><?= $row['akwa'] ?> тг</h5>
                        </div>
                    </div>
                </div>
                <div class="mb-5">
                    <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Оплата</span></h5>
                    <div class="bg-light p-30">
                        <input type="submit" name="sub_btn" class="btn btn-block btn-primary font-weight-bold py-3" value="Оплатить" /><br>
						<a onclick="pay(<?= $total ?>, 'Товары')" name="sub_btn" class="btn btn-block btn-warning font-weight-bold py-3" >Оплатить картой</a>
                    </div>
					<?= $message ?>
                </div>
            </div>
        </div>
		</form>
    </div>
    <!-- Checkout End -->
<script src="https://widget.tiptoppay.kz/bundles/widget.js"></script>
<script
  src="https://code.jquery.com/jquery-3.7.0.min.js"
  integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g="
  crossorigin="anonymous"></script>
<script>
 this.pay = function (amount, plan) {
 var widget = new tiptop.Widget();
    widget.pay('auth', // или 'charge
        { //options
            publicId: 'pk_dd94d728cd436960df4ddb13935f6', //id из личного кабинета
            description: plan+' в Fenix International', //назначение
            amount: amount, //сумма
            currency: 'KZT', //валюта
            accountId: '<?= $row['login'] ?>', //идентификатор плательщика (необязательно)
            email: '<?= $row['email'] ?>', //email плательщика (необязательно)
            skin: "mini", //дизайн виджета (необязательно),
			autoClose: 3,
			data: {
				plan: plan
			}
        },
        {
            onSuccess: function (options) { // success
                //действие при успешной оплате
				$.ajax({
					type: "POST",
					url: "order_paid.php",
					data: { 
						amount: options.amount, 
						user_id: options.accountId, 
						plan: options.plan
					},
					success: function(result) {
						console.log("success payment");
					},
					error: function(result) {
						console.log("internal error in processing the payment");
					}
				});
            },
            onFail: function (reason, options) { // fail
                //действие при неуспешной оплате
            },
            onComplete: function (paymentResult, options) { //Вызывается как только виджет получает от api.cloudpayments ответ с результатом транзакции.
                //например вызов вашей аналитики
            }
        }
    );
};
	
</script>
<?php
include("footer.php");
?>