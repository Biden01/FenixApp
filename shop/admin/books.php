<?php
session_start();
include("db_connect.php");
$result = mysql_query("select * from users where phone='".$_SESSION['phone']."'");
date_default_timezone_set('Asia/Aqtau');

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
	if ($row['status2'] != 1) {
		header("Location: index.php");
		die();	
	}
}
else {
	header("Location: ../index.php");
	die();
}

include("header.php");
?>
        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Книги</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Обзор</a></li>
                            <li class="active">Книги</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">
            <div class="animated fadeIn">

                <div class="row">
					<?php
					$result = mysql_query("select * from books order by id desc");
					if (mysql_num_rows($result)>0) {
					while ($row = mysql_fetch_array($result)) {
					?>
					<div class="col-lg-3 col-md-3 mb-3 col-6">
						<div class="card h-100">
						  <a href="books/files/<?= base64_encode($row['id']) ?>.pdf" target="_blank"><img class="card-img-top" src="books/images/<?= base64_encode($row['id']) ?>.jpg" alt=""></a>
						  <div class="card-body">
							<h4 class="card-title">
							  <a href="books/files/<?= base64_encode($row['id']) ?>.pdf" target="_blank"><?= $row['title'] ?></a>
							</h4>
						  </div>
						  <div class="card-footer">
							<a href="books/files/<?= base64_encode($row['id']) ?>.pdf" class="btn btn-info pull-right" target="_blank">Скачать</a>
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

	<script src="vendors/jquery/dist/jquery.min.js"></script>
	<script src="vendors/popper.js/dist/umd/popper.min.js"></script>

	<script src="vendors/jquery-validation/dist/jquery.validate.min.js"></script>
	<script src="vendors/jquery-validation-unobtrusive/dist/jquery.validate.unobtrusive.min.js"></script>

	<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
	<script src="assets/js/main.js"></script>
</body>
</html>
