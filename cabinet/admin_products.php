<?php
include("db_connect.php");
session_start();

// simple admin check, adjust to your logic
if ($_SESSION['login'] != '1') {
    die("Нет доступа");
}

$title = "Товары";
$tablePageLayout = true;
include("header.php");
// here you can check admin rights

if (isset($_POST['save_product'])) {
    $id          = intval($_POST['id']);
    $name        = mysql_real_escape_string($_POST['name']);
    $description = mysql_real_escape_string($_POST['description']);
    $qv          = intval($_POST['qv']);

    if ($id > 0) {
        mysql_query("
            UPDATE products SET
                name = '".$name."',
                description = '".$description."',
                qv = ".$qv.",
                updated_at = NOW()
            WHERE id = ".$id."
        ");
    } else {
        mysql_query("
            INSERT INTO products (name, description, qv, created_at)
            VALUES (
                '".$name."', '".$description."',
                ".$qv.", ".$is_active.",
                NOW()
            )
        ");
    }
    header("Location: admin_products.php");
    exit;
}

$editProduct = null;
if (isset($_GET['edit'])) {
    $eid = intval($_GET['edit']);
    $resE = mysql_query("SELECT * FROM products WHERE id=".$eid);
    if ($resE && mysql_num_rows($resE) > 0) {
        $editProduct = mysql_fetch_assoc($resE);
    }
}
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
								<h4 class="mb-sm-0">Товары</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Товары</li>
									</ol>
								</div>

							</div>
						</div>
					</div>
					<!-- end page title -->

                <div class="row">

                     <div class="col-lg-12">
                        <div class="card mt-5">
                            <div class="card-header bg-success-subtle">
                                <strong class="card-title">Добавить товар</strong>
                            </div>
                            <div class="card-body">

								<form method="post" action="admin_products.php">
									<input type="hidden" name="id" class="form-control" value="<?= $editProduct ? $editProduct['id'] : 0 ?>">
									Название: <input type="text" name="name" class="form-control" value="<?= $editProduct ? htmlspecialchars($editProduct['name']) : '' ?>"><br>
									Цена: <input type="text" name="qv" class="form-control" value="<?= $editProduct ? $editProduct['qv'] : '' ?>"><br>
									Описание:<br>
									<textarea name="description" class="form-control" rows="4" cols="50"><?= $editProduct ? htmlspecialchars($editProduct['description']) : '' ?></textarea><br>
									<button type="submit" name="save_product" class="btn btn-warning">Сохранить</button>
								</form>
							</div>
						</div>
					</div>
				</div>

				<div class="row">

                     <div class="col-lg-12">
                        <div class="card mt-5">
                            <div class="card-header bg-success-subtle">
                                <strong class="card-title">Список товаров</strong>
                            </div>
                            <div class="card-body">

								<div class="table-responsive">
								<table class="table table-bordered table-hover border-success">
								<thead class="bg-success text-white">
									<th>ID</th><th>Название</th><th>Цена</th><th>Действия</th>
								</thead>
								<tbody>
								<?php
								$resList = mysql_query("SELECT * FROM products ORDER BY id ASC");
								while ($p = mysql_fetch_assoc($resList)) {
									echo "<tr>
										<td>".$p['id']."</td>
										<td>".htmlspecialchars($p['name'])."</td>
										<td>".$p['qv']."</td>
										<td><a href='admin_products.php?edit=".$p['id']."'>Изменить</a></td>
									</tr>";
								}
								?>
								</table>
								</div>
							</div>
						</div>
					</div>
				</div>

<?php
	include("footer.php");				
?>