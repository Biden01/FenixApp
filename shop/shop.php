<?php
include("header.php");

if (isset($_GET['category_id'])) {
	$category = mysql_result(mysql_query("select name from category where id=".intval($_GET['category_id'])),0);
}
?>
<style>
.col-6 {
	padding: 5px;	
}
</style>
    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="index.php">Главная</a>
                    <a class="breadcrumb-item text-dark" href="shop.php">Магазин</a>
                    <span class="breadcrumb-item active"><?= (isset($_GET['category_id']))?''.$category.'':'Все товары' ?></span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Start -->
    <div class="container-fluid">
        <div class="row px-xl-0">

            <!-- Shop Product Start -->
            <div class="col-lg-12 col-md-12">
                <div class="row pb-3">
                    <?php
					if (isset($_GET['category_id'])) {
						$category_id = intval($_GET['category_id']);
						$res = mysql_query("select * from products where category_id=".$category_id." order by id desc");
					}
					else $res = mysql_query("select * from products order by id desc");
					while ($row = mysql_fetch_array($res)) {
					?>
					<div class="col-lg-4 col-md-6 col-sm-6 col-6 pb-1">
						<div class="product-item bg-light mb-4">
							<div class="product-img position-relative overflow-hidden">
								<div id="product-carousel<?= $row['id'] ?>" class="carousel slide">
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
										?>
									</div>
									<a class="carousel-control-prev" href="#product-carousel<?= $row['id'] ?>" data-slide="prev">
										<i class="fa fa-2x fa-angle-left text-dark"></i>
									</a>
									<a class="carousel-control-next" href="#product-carousel<?= $row['id'] ?>" data-slide="next">
										<i class="fa fa-2x fa-angle-right text-dark"></i>
									</a>
								</div>
								<div class="product-action">
									<a class="btn btn-outline-dark btn-square" onclick="cartAction('add', <?= $row['id'] ?>)"><i class="fa fa-shopping-cart"></i></a>
									<a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-sync-alt"></i></a>
									<a class="btn btn-outline-dark btn-square" href="detail.php?id=<?= $row['id'] ?>"><i class="fa fa-search"></i></a>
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
								<div id="added_<?= $row['id'] ?>" class="alert alert-success" style="visibility: hidden">Товар добавлен</div>
							</div>
						</div>
					</div>
					<?php } ?>
                </div>
            </div>
            <!-- Shop Product End -->
        </div>
    </div>
    <!-- Shop End -->


<?php
include("footer.php");
?>