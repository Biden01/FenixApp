<?php
session_start();
include("db_connect.php");
$result = mysql_query("select * from users where login='".$_SESSION['phone']."'");
date_default_timezone_set('Asia/Aqtau');

if (mysql_num_rows($result) != 0 && $_SESSION['phone']=="1") {
	$row = mysql_fetch_array($result);
}
else {
	header("Location: ../index.php");
	die();
}

include("header.php");
?>
		<div id="page-wrapper">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-12">
						<h1 class="page-header">Все товары</h1>
						<a href="product_add.php" class="btn btn-success">Добавить товар</a>
					</div>
					<!-- /.col-lg-12 -->
				</div>

                <div class="row">
					<?php
					$result = mysql_query("select * from products order by id desc");
					if (mysql_num_rows($result)) {
					while ($row = mysql_fetch_array($result)) {
					?>
					<div class="col-lg-4 col-md-6 mb-4">
						<div class="card h-100">
						  <a href="product_edit.php?id=<?= $row['id'] ?>">
							  <?php
								if (file_exists("images/products/".$row['id']."_1.jpg")) {
									echo '<img class="card-img-top" src="images/products/'.$row['id'].'_1.jpg" alt="" width="300px">';
								}
								else echo '<img class="card-img-top" src="images/products/'.$row['id'].'.jpg" alt="" width="300px">';
							  ?>
						  </a>
						  <div class="card-body">
							<h4 class="card-title">
							  <a href="product_edit.php?id=<?= $row['id'] ?>"><?= $row['name'] ?></a>
							</h4>
						  </div>
						  <div class="card-footer">
							<span class="badge badge-success"><?= $row['views'] ?> просмотров</span>&nbsp;
							<span class="badge badge-success"><?= $row['buys'] ?> продаж</span>
							<a href="product_edit.php?id=<?= $row['id'] ?>" class="btn btn-primary pull-left">Нажмите</a>
						  </div>
						</div>
				    </div>
					<?php
					}
					}
					?>
				</div><!-- .animated -->

			</div><!-- .content -->
		</div><!-- /#right-panel -->
	<!-- Right Panel -->

<?php
include("footer.php");
?>