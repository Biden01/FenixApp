<?php
session_start();
include("db_connect.php");
$result = mysql_query("select * from users where login='".$_SESSION['phone']."'");
date_default_timezone_set('Asia/Aqtau');

$id = intval($_GET["id"]);
$res = mysql_query("select * from products where id=".$id);
if (mysql_num_rows($res) > 0) {
	$row2 = mysql_fetch_array($res);	
}

if (mysql_num_rows($result) != 0 && ($_SESSION['phone']=='1')) {
	$row = mysql_fetch_array($result);
	
	if (isset($_POST['sub_btn'])) {
		$name = mysql_escape_string($_POST["r_name"]);
		$description = mysql_escape_string($_POST["r_description"]);
		$price = mysql_escape_string($_POST["r_price"]);
		$category = intval($_POST["r_category"]);
		mysql_query("update products set name='".$name."', description='".$description."', price=".$price.", category_id=".$category." where id=".$id,$con);
		//$id = mysql_insert_id();
		$row2['name'] = $name;
		$row2['description'] = $description;
		$row2['price'] = $price;
		$row2['category_id'] = $category;
		$uploaddir = './images/products/';
		$k = 0;
		foreach($_FILES["image-input"]["tmp_name"] as $key=>$tmp_name) {
			$k++;
			$uploadfile = $uploaddir.$id.'_'.$k.'.jpg';
			if (move_uploaded_file($_FILES['image-input']['tmp_name'][$key], $uploadfile)) {
				//echo "Файл корректен и был успешно загружен.\n";
			} else {
				//echo "Возможная атака с помощью файловой загрузки!\n";
			}
		}
		$uploaddir_v = './videos/products/';
		$uploadfile_v = $uploaddir_v.$id.'.mp4';
		if (move_uploaded_file($_FILES['video-input']['tmp_name'], $uploadfile_v)) {
			//echo "Файл корректен и был успешно загружен.\n";
		} else {
			//echo "Возможная атака с помощью файловой загрузки!\n";
		}
		$message = '<div class="alert alert-success">Товар успешно обновлен.</div>';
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
						<h1 class="page-header">Изменить товар</h1>
					</div>
					<!-- /.col-lg-12 -->
				</div>
                <div class="row">

                                            <div class="col-lg-6">
                                                <div class="card">
													<form action="product_edit.php?id=<?= $id ?>" method="post" enctype="multipart/form-data" class="form-horizontal">
                                                    <div class="card-body card-block">
														<div class="row form-group">
															<div class="col col-md-4"><label for="text-input" class=" form-control-label">Название</label></div>
															<div class="col-12 col-md-8"><input type="text" id="text-input" name="r_name" value="<?= $row2['name'] ?>" placeholder="Название" class="form-control"></div>
														</div>
														<div class="row form-group">
															<div class="col col-md-4"><label for="text-input" class=" form-control-label">Описание</label></div>
															<div class="col-12 col-md-8"><textarea id="text-input" name="r_description" class="form-control" placeholder="Описание" rows="5"><?= $row2['description'] ?></textarea></div>
														</div>
														<div class="row form-group">
															<div class="col col-md-4"><label for="text-input" class=" form-control-label">Цена</label></div>
															<div class="col-12 col-md-8"><input type="number" id="text-input" name="r_price" value="<?= $row2['price'] ?>" placeholder="Цена" class="form-control"></div>
														</div>
														<div class="row form-group">
															<div class="col col-md-4"><label for="text-input" class=" form-control-label">Категория</label></div>
															<div class="col-12 col-md-8">
																<select name="r_category" class="form-control">
																	<?php
																	$ress = mysql_query("select * from category");
																	while ($rows = mysql_fetch_array($ress)) {
																	?>
																	<option value="<?= $rows['id'] ?>" <?= ($row2['category_id']==$rows['id'])?' selected="selected"':'' ?>><?= $rows['name'] ?></option>
																	<?php } ?>
																</select>
															</div>
														</div>
														<div class="row form-group">
															<div class="col col-md-4"><label for="file-input" class=" form-control-label">Фото </label></div>
															<div class="col-12 col-md-8"><input type="file" id="image-input" name="image-input[]" class="form-control-file" multiple></div>
															<?php
	if (is_file("images/products/".$row2['id'].".jpg")) {
		echo "<div class='col-md-12'><img class='d-block img-fluid' src='images/products/".$row2['id'].".jpg' width='230px' /></div>";
	}
															?>
														</div>
														<div class="row form-group">
															<div class="col col-md-4"><label for="file-input" class=" form-control-label">Видео </label></div>
															<div class="col-12 col-md-8"><input type="file" id="video-input" name="video-input" class="form-control-file"></div>
														</div>
                                                    </div>
                                                    <div class="card-footer">
                                                        <input type="submit" class="btn btn-success btn-sm" name="sub_btn"  value="Сохранить">														
                                                    </div>
													<?= $message ?>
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