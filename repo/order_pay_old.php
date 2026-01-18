<?php

if (isset($_SERVER['HTTP_ORIGIN'])) {
header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Max-Age: 86400');
}

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {

if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
} 

session_start();
include("db_connect.php");
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
	date_default_timezone_set('Asia/Almaty');
	
	$merch_id = 17526;
	$product_type = abs(intval($_POST['product_id']));
	
	$rate = 427;
	$amount = 50 * $rate;
	$amount_usd = 50;
	switch ($product_type) {
		case 0: 
			$amount = 50 * $rate;
			$amount_usd = 50;
			break;
		case 1: 
			$amount = 90 * $rate;
			$amount_usd = 90;
			break;
		case 2: 
			$amount = 160 * $rate;
			$amount_usd = 160;
			break;
		case 3:
			$amount = 350 * $rate;
			$amount_usd = 350;
			break;
		case 4:
			$amount = 670 * $rate;
			$amount_usd = 670;
			break;
	}
	$product_types = ['Start', 'Partner', 'Basic', 'Manager', 'Director'];
	$key = '87d1b66f-620e-11eb-8baf-9600007d0e21';
	$url_callback = 'https://blifenew.com/main/order_callback.php';
	$url_success = 'https://blifenew.com/main/index.php';
	$url_fail = 'https://blifenew.com/main/index.php';
	
	mysql_query("insert into orders (user_id, product_id, amount, post_time) values (".$row['id'].", ".$product_type.", ".$amount.", '".date("Y-m-d H:i:s")."')");
	$order_id = mysql_insert_id();
	//$key = '09dc22ed-ebbb-11e7-9643-448a5bd44871';
	

  $fields = array();
 
  // Добавление полей формы в ассоциативный массив
  $fields["MERCHANT_ID"] = $merch_id;
  $fields["PAYMENT_AMOUNT"] = $amount;
  $fields["PAYMENT_ORDER_ID"] = $order_id;
  $fields["PAYMENT_CALLBACK_URL"] = $url_callback;
  $fields["PAYMENT_RETURN_URL"] = $url_success;
  $fields["PAYMENT_RETURN_FAIL_URL"] = $url_fail;
  //Если требуется задать только определенные способы оплаты, раскоментируйте данную строку и перечислите требуемые способы оплаты.
  //$fields["WMI_PTENABLED"]      = array("UnistreamRUB", "SberbankRUB", "RussianPostRUB");
 
  //Сортировка значений внутри полей
  foreach($fields as $name => $val)
  {
      if(is_array($val))
      {
          usort($val, "strcasecmp");
          $fields[$name] = $val;
      }
  }
 
  // Формирование сообщения, путем объединения значений формы,
  // отсортированных по именам ключей в порядке возрастания.
  uksort($fields, "strcasecmp");
  $fieldValues = "";
 
  foreach($fields as $value)
  {
      if(is_array($value))
          foreach($value as $v)
          {
              //Конвертация из текущей кодировки (UTF-8)
              //необходима только если кодировка магазина отлична от Windows-1251
              $v = iconv("utf-8", "windows-1251", $v);
              $fieldValues .= $v;
          }
      else
      {
          //Конвертация из текущей кодировки (UTF-8)
          //необходима только если кодировка магазина отлична от Windows-1251
          $value = iconv("utf-8", "windows-1251", $value);
          $fieldValues .= $value;
      }
  }
 
  // Формирование значения параметра WMI_SIGNATURE, путем
  // вычисления отпечатка, сформированного выше сообщения,
  // по алгоритму MD5 и представление его в Base64
 
  $signature = base64_encode(pack("H*", md5($fieldValues . $key)));
 
  //Добавление параметра WMI_SIGNATURE в словарь параметров формы
 
  $fields["PAYMENT_HASH"] = $signature;
  mysql_query("update orders set hash='".$signature."' where id=".$order_id);
	
}
else {
	header("Location: ../index.php");
	die();
}
include("header.php");
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script>
$.noConflict();
jQuery( document ).ready(function( $ ) {
	$("#sub_btn").on('click',function(e) {
		e.preventDefault();
		$.ajax({
			type: "POST",
			url: "https://spos.kz/merchant/api/create_invoice",
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded'
			},
			dataType: "json",
			data: { 
					<?php
				foreach($fields as $key => $val)
				  {
					  if(is_array($val))
						  foreach($val as $value)
						  {
							  echo $key.": '".$value."',";
						  }
					  else
						  echo $key.": '".$val."',";
				  }
				?>			
			},
			success: function(result) {
				if (result.status == 0) window.location.href = result.data.url;
				else console.log('error');
			},
			error: function(result) {
				console.log('error');
			}
		});
	});
});
</script>

        <div class="content-page">

            <!-- Start content -->
            <div class="content">

                <div class="container-fluid">


                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Оплата</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Оплата</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->

                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-8 col-lg-9 col-xl-9">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3><i class="fas fa-credit-card"></i> Оплата</h3>
                                </div>

                                <div class="card-body">
                                        
											<div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">Сумма в долларах США</label>
                                                <input name="amount" type="text" class="form-control text-center" value="<?= $amount_usd ?>" disabled>
                                            </div>
									
                                            <div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">Сумма в тенге</label>
                                                <input name="amount" type="text" class="form-control text-center" value="<?= $amount ?>" disabled>
                                            </div>
											<div class="form-group" style="text-align: center">
                                                <label for="cc-payment" class="control-label mb-1">Наименование продукции</label>
                                                <input name="info" type="text" class="form-control text-center" value="<?= $product_types[$product_type] ?>" disabled>
                                            </div>
                                                <div class="form-group has-success" style="text-align: center">
													<img src="./assets/images/visa_master.png" height="50px" class="mt-1">
													<img src="./assets/images/qiwi.png" height="50px" class="mt-1">
													<img src="./assets/images/beeline.png" height="50px" class="mt-1">
													<img src="./assets/images/webmoney.png" height="50px" class="mt-1">
                                                </div>
                                                <div>
                                                    <input id="sub_btn" name="sub_btn" type="button" class="btn btn-lg btn-danger btn-block" value="Купить">
													<?php
													if ($message2!="") echo $message2;
													?>
                                                </div>
                                    </div>
                                </div>

                            </div>
                        </div> <!-- .card -->
                    </div>
                    </div>
				</div><!-- .animated -->

<?php
include("footer.php");
?>
