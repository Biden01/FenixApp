<?php
include("header.php");
$id = intval($_GET['id']);
$res = mysql_query("select * from products where id=".$id);
if (mysql_num_rows($res) > 0) {
	$row = mysql_fetch_array($res);
	mysql_query("update products set views=views+1 where id=".$id);
}
else {
	header("Location: index.php");
	die();
}
?>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="index.php">Главная</a>
                    <a class="breadcrumb-item text-dark" href="shop.php">Магазин</a>
                    <span class="breadcrumb-item active">Товар</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Detail Start -->
    <div class="container-fluid pb-5">
        <div class="row px-xl-5">
            <div class="col-lg-5 mb-30">
                <div id="product-carousel" class="carousel slide">
                    <div class="carousel-inner bg-light">
						<?php
						if (file_exists("admin/images/products/".$row['id']."_1.jpg")) {
							$k = 1;
							while (file_exists("admin/images/products/".$row['id']."_".$k.".jpg")) {
								echo '<div class="carousel-item '.($k==1?'active':'').'">
										<img class="w-100 h-100" src="admin/images/products/'.$row['id'].'_'.$k.'.jpg" alt="Image">
									</div>';
								$k++;
							}
						}
						else echo '<div class="carousel-item active">
										<img class="w-100 h-100" src="admin/images/products/'.$row['id'].'.jpg" alt="Image">
									</div>';
						if (file_exists("admin/videos/products/".$row['id'].".mp4")) {
							echo '<div class="carousel-item text-center">
									<iframe width="400" height="500"
										src="admin/videos/products/'.$row['id'].'.mp4" 
										frameborder="0"
										allowfullscreen>
									</iframe>
								  </div>';
						}
						?>
                    </div>
                    <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                        <i class="fa fa-2x fa-angle-left text-dark"></i>
                    </a>
                    <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                        <i class="fa fa-2x fa-angle-right text-dark"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-7 h-auto mb-30">
                <div class="h-100 bg-light p-30">
                    <h3><?= $row['name'] ?></h3>
                    <div class="d-flex mb-3">
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                        </div>
                        <small class="pt-1">(99 Reviews)</small>
                    </div>
                    <h3 class="font-weight-semi-bold mb-4"><?= $row['price'] ?></h3>
                    <div class="d-flex align-items-center mb-4 pt-2">
                        <div class="input-group quantity mr-3" style="width: 130px;">
                            <div class="input-group-btn">
                                <button class="btn btn-primary btn-minus">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </div>
                            <input type="text" class="form-control bg-secondary border-0 text-center" value="1">
                            <div class="input-group-btn">
                                <button class="btn btn-primary btn-plus">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <a onclick="cartAction('add', <?= $row['id'] ?>)" class="btn btn-primary px-3"><i class="fa fa-shopping-cart mr-1"></i> Добавить в корзину</a>
                    </div>
					<div id="added_<?= $row['id'] ?>" class="alert alert-success" style="visibility: hidden">Товар добавлен</div>
                    <div class="d-flex pt-2">
                        <strong class="text-dark mr-2">Поделиться:</strong>
                        <div class="d-inline-flex">
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-pinterest"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row px-xl-5">
            <div class="col">
                <div class="bg-light p-30">
                    <div class="nav nav-tabs mb-4">
                        <a class="nav-item nav-link text-dark active" data-toggle="tab" href="#tab-pane-1">Описание</a>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-pane-1">
                            <h4 class="mb-3">Описание товара</h4>
                            <p><?= $row['description'] ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Detail End -->


    <!-- Products Start -->
    <div class="container-fluid py-5">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Вас может заинтересует</span></h2>
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel related-carousel">
					<?php
					$res = mysql_query("select * from products where id<>".$row['id']." and category_id=".$row['category_id']." order by views desc limit 0,4");
					while ($row = mysql_fetch_array($res)) {
					?>
						<div class="product-item bg-light">
							<div class="product-img position-relative overflow-hidden">
								<?php
								if (file_exists("admin/images/products/".$row['id']."_1.jpg")) {
									echo '<img class="img-fluid w-100" src="admin/images/products/'.$row['id'].'_1.jpg" alt="">';
								}
								else echo '<img class="img-fluid w-100" src="admin/images/products/'.$row['id'].'.jpg" alt="">';
								?>
								<div class="product-action">
									<a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-shopping-cart"></i></a>
									<a class="btn btn-outline-dark btn-square" href=""><i class="far fa-heart"></i></a>
									<a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-sync-alt"></i></a>
									<a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-search"></i></a>
								</div>
							</div>
							<div class="text-center py-4">
								<a class="h6 text-decoration-none" href="detail.php?id=<?= $row['id'] ?>"><?= $row['name'] ?></a>
								<div class="d-flex align-items-center justify-content-center mt-2">
									<h5><?= $row['price'] ?> тг</h5><h6 class="text-muted ml-2"><del><?= intval($row['price']*1.15) ?> тг</del></h6>
								</div>
								<div class="d-flex align-items-center justify-content-center mb-1">
									<small class="fa fa-star text-primary mr-1"></small>
									<small class="fa fa-star text-primary mr-1"></small>
									<small class="fa fa-star text-primary mr-1"></small>
									<small class="fa fa-star text-primary mr-1"></small>
									<small class="fa fa-star text-primary mr-1"></small>
									<small>(99)</small>
								</div>
							</div>
						</div>
					<?php } ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Products End -->


<?php
include("footer.php");
?>