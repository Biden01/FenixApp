<?php

$title = 'Маркет';
include('header.php');
require_once 'constants.php';
require_once 'binary_helpers.php';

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
								<h4 class="mb-sm-0">Маркет</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Маркет</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->

					<div class="row justify-content-center mt-4">
                        <div class="col-lg-5">
                            <div class="text-center mb-4 mt-5">
                                <h4 class="fw-semibold fs-22">Маркет</h4>
								<?= $message ?>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->

                    <div class="row">
						<div class="col-xxl-3 col-lg-6">
							<div class="card pricing-box">
								<div class="card-body p-4 m-2">
									<div class="d-flex align-items-center">
										<div class="flex-grow-1">
											<h5 class="mb-1 fw-semibold">Client</h5>
										</div>
										<div class="avatar-sm">
											<div class="avatar-title bg-light rounded-circle text-primary">
												<i class="ri-book-mark-fill fs-20"></i>
											</div>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<div class="pt-4">
											<h2>25200 <sup><small>тг</small></sup></h2>
										</div>
										<div class="pt-4 ms-3">
											<h4><span class="badge bg-success"><?= $qu[1] ?> QV</span></h4>
										</div>
									</div>
									<hr class="my-4 text-muted">
									<div>
										<ul class="list-unstyled text-muted vstack gap-3">
											<li>
												<div class="d-flex">
													<div class="flex-shrink-0 text-success me-1">
														<i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
													</div>
													<div class="flex-grow-1">
														<b>1</b> упаковка на выбор
													</div>
												</div>
											</li>
										</ul>
										<form method="post" action="plan_order.php">
										<div class="mt-4">
											<input type="hidden" name="product_id" value="0">
											<input type="submit" name="sub_pay2" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" />
											<a onclick="pay(25200, 'Client')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 0)?' disabled':'' ?>>Оплатить картой</a>
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін Өйткені товарды сатып алып жатырғанымды растаймын. Жеткізіп беру уақыт талаптарымен толықтай келісемін
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки
											</div>
										</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!--end col-->
						<div class="col-xxl-3 col-lg-6">
							<div class="card pricing-box">
								<div class="card-body p-4 m-2">
									<div class="d-flex align-items-center">
										<div class="flex-grow-1">
											<h5 class="mb-1 fw-semibold">Start</h5>
										</div>
										<div class="avatar-sm">
											<div class="avatar-title bg-light rounded-circle text-primary">
												<i class="ri-bookmark-3-fill fs-20"></i>
											</div>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<div class="pt-4">
											<h2>50400 <sup><small>тг</small></sup></h2>
										</div>
										<div class="pt-4 ms-3">
											<h4><span class="badge bg-success"><?= $qu[2] ?> QV</span></h4>
										</div>
									</div>
									<hr class="my-4 text-muted">
									<div>
										<ul class="list-unstyled text-muted vstack gap-3">
											<li>
												<div class="d-flex">
													<div class="flex-shrink-0 text-success me-1">
														<i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
													</div>
													<div class="flex-grow-1">
														<b>2</b> упаковки на выбор
													</div>
												</div>
											</li>
										</ul>
										<form method="post" action="plans.php">
										<div class="mt-4">
											<input type="hidden" name="product_id" value="1">
											<input type="submit" name="sub_pay" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 1)?' disabled':'' ?>/>
											<a onclick="pay(50400, 'Start')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 1)?' disabled':'' ?>>Оплатить картой</a>
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін Өйткені товарды сатып алып жатырғанымды растаймын. Жеткізіп беру уақыт талаптарымен толықтай келісемін
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки
											</div>
										</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!--end col-->
						<div class="col-xxl-3 col-lg-6">
							<div class="card pricing-box">
								<div class="card-body p-4 m-2">
									<div class="d-flex align-items-center">
										<div class="flex-grow-1">
											<h5 class="mb-1 fw-semibold">Business</h5>
										</div>
										<div class="avatar-sm">
											<div class="avatar-title bg-light rounded-circle text-primary">
												<i class="ri-price-tag-2-fill fs-20"></i>
											</div>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<div class="pt-4">
											<h2>100800 <sup><small>тг</small></sup></h2>
										</div>
										<div class="pt-4 ms-3">
											<h4><span class="badge bg-success"><?= $qu[3] ?> QV</span></h4>
										</div>
									</div>
									<hr class="my-4 text-muted">
									<div>
										<ul class="list-unstyled text-muted vstack gap-3">
											<li>
												<div class="d-flex">
													<div class="flex-shrink-0 text-success me-1">
														<i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
													</div>
													<div class="flex-grow-1">
														<b>4</b> упаковки на выбор
													</div>
												</div>
											</li>
										</ul>
										<form method="post" action="plans.php">
										<div class="mt-4">
											<input type="hidden" name="product_id" value="2">
											<input type="submit" name="sub_pay" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 2)?' disabled':'' ?>/>
											<a onclick="pay(100800, 'Business')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 2)?' disabled':'' ?>>Оплатить картой</a>
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін Өйткені товарды сатып алып жатырғанымды растаймын. Жеткізіп беру уақыт талаптарымен толықтай келісемін
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки
											</div>
										</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!--end col-->
						<div class="col-xxl-3 col-lg-6">
							<div class="card pricing-box">
								<div class="card-body p-4 m-2">
									<div class="d-flex align-items-center">
										<div class="flex-grow-1">
											<h5 class="mb-1 fw-semibold">VIP</h5>
										</div>
										<div class="avatar-sm">
											<div class="avatar-title bg-light rounded-circle text-primary">
												<i class="ri-medal-fill fs-20"></i>
											</div>
										</div>
									</div>
									<div class="d-flex align-items-center">
										<div class="pt-4">
											<h2>201600 <sup><small>тг</small></sup></h2>
										</div>
										<div class="pt-4 ms-3">
											<h4><span class="badge bg-success"><?= $qu[4] ?> QV</span></h4>
										</div>
									</div>
									<hr class="my-4 text-muted">
									<div>
										<ul class="list-unstyled text-muted vstack gap-3">
											<li>
												<div class="d-flex">
													<div class="flex-shrink-0 text-success me-1">
														<i class="ri-checkbox-circle-fill fs-15 align-middle"></i>
													</div>
													<div class="flex-grow-1">
														<b>8</b> упаковки на выбор
													</div>
												</div>
											</li>
										</ul>
										<form method="post" action="plans.php">
										<div class="mt-4">
											<input type="hidden" name="product_id" value="3">
											<input type="submit" name="sub_pay" class="btn btn-primary w-100 waves-effect waves-light" value="Заказать" <?= ($row['status'] > 3)?' disabled':'' ?>/>
											<a onclick="pay(201600, 'VIP')" class="btn btn-info w-100 waves-effect waves-light mt-2"<?= ($row['status'] > 3)?' disabled':'' ?>>Оплатить картой</a>
											<div class="alert alert-warning mt-2">
												Тапсырыс беру (Заказать) кнопкасын басу арқылы компаниядан ақшамды кері талап етпеймін Өйткені товарды сатып алып жатырғанымды растаймын. Жеткізіп беру уақыт талаптарымен толықтай келісемін
Нажимая кнопку Заказать (Тапсырыс беру) , я не буду требовать назад свои деньги от компании, так как подтверждаю, что покупаю товар. Полностью согласен со сроками поставки
											</div>
										</div>
										</form>
									</div>
								</div>
							</div>
						</div>
						<!--end col-->
					</div>

                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->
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
            description: 'Пакет '+plan+' в Fenix International', //назначение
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