<?php
include("header.php");

if (isset($_GET['category_id'])) {
	$category = mysql_result(mysql_query("select name from category where id=".intval($_GET['category_id'])),0);
}
?>

	<div class="body-wrapper">
        <div class="container-fluid">
          <div class="font-weight-medium shadow-none position-relative overflow-hidden mb-7">
            <div class="card-body px-0">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-medium  mb-0">Товары</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="shop.php">Магазин
                        </a>
                      </li>
                      <li class="breadcrumb-item text-muted" aria-current="page">Товары</li>
                    </ol>
                  </nav>
                </div>
				
              </div>
            </div>
          </div>

		<div class="card position-relative overflow-hidden">
            <div class="shop-part d-flex w-100">
              <div class="shop-filters flex-shrink-0 border-end d-none d-lg-block">
                <ul class="list-group pt-2 border-bottom rounded-0">
                  <h6 class="my-3 mx-4 fw-semibold">Поиск по Категорию</h6>
				<?php
					$cats = mysql_query("select * from category");
					if (mysql_num_rows($cats) > 0) {
						while ($cat = mysql_fetch_array($cats)) {
							echo '<li class="list-group-item border-0 p-0 mx-4 mb-2">
							<a class="d-flex align-items-center gap-6 list-group-item-action text-dark px-3 py-6 rounded-1" href="shop.php?category_id='.$cat['id'].'">
							  <i class="ti ti-circles fs-5"></i>'.$cat['name'].'
							</a>
						  </li>';
						}
					}
				?>
				</ul>
                <div class="by-pricing border-bottom rounded-0">
                  <h6 class="mt-4 mb-3 mx-4 fw-semibold">По ценам (тг)</h6>
                  <div class="pb-4 px-4">
                    <div class="form-check py-2 mb-0">
                      <input class="form-check-input p-2" type="radio" name="exampleRadios" id="exampleRadios6" value="option1">
                      <label class="form-check-label d-flex align-items-center ps-2" for="exampleRadios6">
                        0-10000
                      </label>
                    </div>
                    <div class="form-check py-2 mb-0">
                      <input class="form-check-input p-2" type="radio" name="exampleRadios" id="exampleRadios7" value="option1">
                      <label class="form-check-label d-flex align-items-center ps-2" for="exampleRadios7">
                        10000-30000
                      </label>
                    </div>
                    <div class="form-check py-2 mb-0">
                      <input class="form-check-input p-2" type="radio" name="exampleRadios" id="exampleRadios8" value="option1">
                      <label class="form-check-label d-flex align-items-center ps-2" for="exampleRadios8">
                        30000-50000
                      </label>
                    </div>
                    <div class="form-check py-2 mb-0">
                      <input class="form-check-input p-2" type="radio" name="exampleRadios" id="exampleRadios9" value="option1">
                      <label class="form-check-label d-flex align-items-center ps-2" for="exampleRadios9">
                        Выше 50000
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body p-4 pb-0">
                <div class="d-flex justify-content-between align-items-center gap-6 mb-4">
                  <a class="btn btn-primary d-lg-none d-flex" data-bs-toggle="offcanvas" href="#filtercategory" role="button" aria-controls="filtercategory">
                    <i class="ti ti-menu-2 fs-6"></i>
                  </a>
                  <h5 class="fs-5 mb-0 d-none d-lg-block">Товары</h5>
                  <form class="position-relative">
                    <input type="text" class="form-control search-chat py-2 ps-5" id="text-srh" placeholder="Поиск товара">
                    <i class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-6 text-dark ms-3"></i>
                  </form>
                </div>
                <div class="row">
				<?php
					if ($category_id > 0) $st = ' where category_id='.$category_id; else $st = '';
					$products = mysql_query("select * from products".$st." order by id desc");
					if (mysql_num_rows($products) > 0) {
						while ($product = mysql_fetch_array($products)) {
						echo '<div class="col-sm-6 col-xxl-4">
							<div class="card overflow-hidden rounded-2 border hover-img">
							  <div class="position-relative">
								<a href="product.php?p_id='.$product['id'].'">
								  <img src="../shop/admin/images/products/'.$product['id'].'_1.jpg" class="card-img-top rounded-0" alt="materialpro-img">
								</a>
								<a href="javascript:void(0)" class="text-bg-primary rounded-circle p-2 text-white d-inline-flex position-absolute bottom-0 end-0 mb-n3 me-3" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Добавить в корзину">
								  <i class="ti ti-basket fs-4"></i>
								</a>
							  </div>
							  <div class="card-body pt-3 p-4">
								<h6 class="fw-semibold fs-4">'.$product['title'].'</h6>
								<div class="d-flex align-items-center justify-content-between">
								  <h6 class="fw-semibold fs-4 mb-0">'.$product['price'].' тг <span class="ms-2 fw-normal text-muted fs-3">
									  <del>'.$product['price']*1.20.' тг</del>
									</span>
								  </h6>
								  <ul class="list-unstyled d-flex align-items-center mb-0">
									<li>
									  <a class="me-1" href="javascript:void(0)">
										<i class="ti ti-star text-warning"></i>
									  </a>
									</li>
									<li>
									  <a class="me-1" href="javascript:void(0)">
										<i class="ti ti-star text-warning"></i>
									  </a>
									</li>
									<li>
									  <a class="me-1" href="javascript:void(0)">
										<i class="ti ti-star text-warning"></i>
									  </a>
									</li>
									<li>
									  <a class="me-1" href="javascript:void(0)">
										<i class="ti ti-star text-warning"></i>
									  </a>
									</li>
									<li>
									  <a href="javascript:void(0)">
										<i class="ti ti-star text-warning"></i>
									  </a>
									</li>
								  </ul>
								</div>
							  </div>
							</div>
						  </div>';
						}
					}
 				?>
 
              <div class="offcanvas offcanvas-start" tabindex="-1" id="filtercategory" aria-labelledby="filtercategoryLabel">
                <div class="offcanvas-body shop-filters w-100 p-0">
                  <ul class="list-group pt-2 border-bottom rounded-0">
                  <h6 class="my-3 mx-4 fw-semibold">Поиск по Категорию</h6>
				<?php
					$cats = mysql_query("select * from category");
					if (mysql_num_rows($cats) > 0) {
						while ($cat = mysql_fetch_array($cats)) {
							echo '<li class="list-group-item border-0 p-0 mx-4 mb-2">
							<a class="d-flex align-items-center gap-6 list-group-item-action text-dark px-3 py-6 rounded-1" href="shop.php?category_id='.$cat['id'].'">
							  <i class="ti ti-circles fs-5"></i>'.$cat['name'].'
							</a>
						  </li>';
						}
					}
				?>
				</ul>
                <div class="by-pricing border-bottom rounded-0">
                  <h6 class="mt-4 mb-3 mx-4 fw-semibold">По ценам (тг)</h6>
                  <div class="pb-4 px-4">
                    <div class="form-check py-2 mb-0">
                      <input class="form-check-input p-2" type="radio" name="exampleRadios" id="exampleRadios6" value="option1">
                      <label class="form-check-label d-flex align-items-center ps-2" for="exampleRadios6">
                        0-10000
                      </label>
                    </div>
                    <div class="form-check py-2 mb-0">
                      <input class="form-check-input p-2" type="radio" name="exampleRadios" id="exampleRadios7" value="option1">
                      <label class="form-check-label d-flex align-items-center ps-2" for="exampleRadios7">
                        10000-30000
                      </label>
                    </div>
                    <div class="form-check py-2 mb-0">
                      <input class="form-check-input p-2" type="radio" name="exampleRadios" id="exampleRadios8" value="option1">
                      <label class="form-check-label d-flex align-items-center ps-2" for="exampleRadios8">
                        30000-50000
                      </label>
                    </div>
                    <div class="form-check py-2 mb-0">
                      <input class="form-check-input p-2" type="radio" name="exampleRadios" id="exampleRadios9" value="option1">
                      <label class="form-check-label d-flex align-items-center ps-2" for="exampleRadios9">
                        Выше 50000
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

<?php
include("footer.php");
?>