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
                        <h1>Публикации</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Обзор</a></li>
                            <li class="active">Публикации</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">
            <div class="animated fadeIn">

                <div class="row">
					<?php
					$result = mysql_query("select * from posts order by id desc");
					if (mysql_num_rows($result)>0) {
					while ($row = mysql_fetch_array($result)) {
					?>
					<div class="col-lg-4 col-md-6 col-xs-12">
						<div class="card h-100">
						  <a href="posts/files/<?= base64_encode($row['id']) ?>.pdf" target="_blank"><img class="card-img-top" src="posts/images/<?= base64_encode($row['id']) ?>.jpg" alt=""></a>
						  <div class="card-body">
							<h4 class="card-title">
							  <a href="posts/files/<?= base64_encode($row['id']) ?>.pdf" target="_blank"><?= $row['title'] ?></a>
							</h4>
							<p><?= $row['post'] ?></p>
						  </div>
						  <div class="card-footer" style="flex: 1; text-align: center">
							  <a href="<?= $row['video'] ?>" class="btn btn-danger" target="_blank">Видео</a>
							  <a href="<?= $row['link'] ?>" class="btn btn-primary" target="_blank">Ссылка</a>
							<a href="posts/files/<?= base64_encode($row['id']) ?>.pdf" class="btn btn-info" target="_blank">Скачать</a>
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
