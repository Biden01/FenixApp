<?php
session_start();
include("db_connect.php");
$result = mysql_query("select * from users where login='".$_SESSION['phone']."'");
date_default_timezone_set('Asia/Aqtau');

$id = intval($_GET["id"]);
$res = mysql_query("select * from category where id=".$id);
if (mysql_num_rows($res) > 0) {
	$row2 = mysql_fetch_array($res);	
}

if (mysql_num_rows($result) != 0 && ($_SESSION['phone']=='1')) {
	$row = mysql_fetch_array($result);
	
	if (isset($_POST['sub_btn'])) {
		$title = mysql_escape_string($_POST["r_title"]);
		mysql_query("update category set name='".$title."', update_time='".date("Y-m-d H:i:s")."' WHERE id=".$id,$con);
		$row2['name'] = $title;

		$uploaddir = './images/categories/';
		$uploadfile = $uploaddir.$id.'.jpg';

		if (!empty($_FILES['image-input']['tmp_name'])) {
			if (file_exists($uploadfile)) unlink($uploadfile);
			if (move_uploaded_file($_FILES['image-input']['tmp_name'], $uploadfile)) {
				//echo "Файл корректен и был успешно загружен.\n";
			} else {
				//echo "Возможная атака с помощью файловой загрузки!\n";
			}
		}
	}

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
						<h1 class="page-header">Изменить категорию</h1>
					</div>
					<!-- /.col-lg-12 -->
				</div>
                <div class="row">
                                            <div class="col-lg-6">
                                                <div class="card">
													<form action="category_edit.php?id=<?= $id ?>" method="post" enctype="multipart/form-data" class="form-horizontal">
                                                    <div class="card-body card-block">

															<div class="row form-group">
                                                                <div class="col col-md-4"><label for="text-input" class=" form-control-label">Название</label></div>
																<div class="col-12 col-md-8"><input type="text" id="text-input" name="r_title" value="<?= $row2['name'] ?>" placeholder="Название" class="form-control"></div>
                                                            </div>
                                                                <div class="row form-group">
                                                                    <div class="col col-md-4"><label for="file-input" class=" form-control-label">Фото </label></div>
                                                                    <div class="col-12 col-md-8"><input type="file" id="image-input" name="image-input" class="form-control-file"></div>
                                                                	<?php
																		if (is_file("images/categories/".$row2['id'].".jpg")) {
																			echo "<div class='col-md-12'><img class='d-block img-fluid' src='images/categories/".$row2['id'].".jpg' width='230px' /></div>";
																		}
																	?>
														</div>
													</div>
                                                    <div class="card-footer">
                                                        <input type="submit" class="btn btn-success btn-sm" name="sub_btn"  value="Сохранить">														
                                                    </div>
													</form>
                                                </div>
                                            </div>
                                        </div><!-- .animated -->
                                    </div><!-- .content -->
                                </div><!-- /#right-panel -->
                                <!-- Right Panel -->

<?php
include("footer.php");
?>
