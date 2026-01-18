<?php
include("header.php");
?>


    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="index.php">Главная</a>
                    <a class="breadcrumb-item text-dark" href="shop.php">Магазин</a>
                    <span class="breadcrumb-item active">Корзина</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Cart Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                <table class="table table-light table-borderless table-hover text-center mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Название</th>
                            <th>Цена</th>
                            <th>Количество</th>
                            <th>Сумма</th>
                            <th>Удалить</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
						<?php
						$total = 0;
						foreach ($_SESSION['cart_item'] as $item) {
							$total += ($item['quantity']*$item['price']);
						?>
                        <tr>
                            <td class="align-middle">
								<?php
								if (file_exists("admin/images/products/".$item['code']."_1.jpg")) {
									echo '<img src="admin/images/products/'.$item['code'].'_1.jpg" alt="" style="width: 50px;">';
								}
								else echo '<img src="admin/images/products/'.$item['code'].'.jpg" alt="" style="width: 50px;">';
								?>
								<?= $item['name'] ?>
							</td>
                            <td class="align-middle"><?= $item['price'] ?> тг</td>
                            <td class="align-middle">
                                <div id="qtyM_<?= $item['code'] ?>" class="input-group quantity mx-auto" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button id="<?= $item['code'] ?>_minus" class="btn btn-sm btn-primary btn-minus" onclick="quantityMinus(this)">
                                        <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input id="qty_<?= $item['code'] ?>" type="text" class="form-control form-control-sm bg-secondary border-0 text-center" value="<?= $item['quantity'] ?>">
                                    <div class="input-group-btn">
                                        <button id="<?= $item['code'] ?>_plus" class="btn btn-sm btn-primary btn-plus" onclick="quantityPlus(this)">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle"><?= ($item['quantity']*$item['price']) ?></td>
                            <td class="align-middle"><a onclick="cartAction('remove', <?= $item['code'] ?>)" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></a></td>
                        </tr>
						<?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-4">
                <form class="mb-30" action="">
                    <div class="input-group">
                        <div class="input-group-append">
                            <a class="btn btn-danger" onclick="cartAction('empty', 0)">Очистить корзину</a>
                        </div>
						<div class="input-group-append ml-3">
                            <a class="btn btn-info" onclick="location.reload();">Обновить</a>
                        </div>
                    </div>
                </form>
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Итого</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Всего</h5>
                            <h5><?= $total ?> тг</h5>
							<?php
							$_SESSION['total_amount'] = $total;
							?>
                        </div>
						<?php
						if ($total >= 10000) echo '<a href="checkout.php" class="btn btn-block btn-primary font-weight-bold my-3 py-3">Перейти к оплате</a>';
						else { 
							echo '<a class="btn btn-block btn-primary font-weight-bold my-3 py-3" disabled="disabled">Перейти к оплате</a>';
							echo '<div class="alert alert-danger">Общая сумма должна превышать 10000 тг</div>';
						}
						?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart End -->


<?php
include("footer.php");
?>