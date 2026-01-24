<?php
include("db_connect.php");
session_start();

// simple admin check, adjust to your logic
if ($_SESSION['login'] != '1') {
    die("Нет доступа");
}

$title = "Склады";
$tablePageLayout = true;
include("header.php");

if (isset($_POST['save_warehouse'])) {
    $id         = intval($_POST['id']);
    $name       = mysql_real_escape_string($_POST['name']);
    $address    = mysql_real_escape_string($_POST['address']);

    if ($id > 0) {
        mysql_query("
            UPDATE warehouses SET
                name = '".$name."',
                address = '".$address."',
                updated_at = NOW()
            WHERE id = ".$id."
        ");
    } else {
        mysql_query("
            INSERT INTO warehouses (name, address, created_at)
            VALUES ('".$name."', '".$address."', NOW())
        ");
    }

}

$editWh = null;
if (isset($_GET['edit'])) {
    $eid = intval($_GET['edit']);
    $resE = mysql_query("SELECT * FROM warehouses WHERE id=".$eid);
    if ($resE && mysql_num_rows($resE) > 0) {
        $editWh = mysql_fetch_assoc($resE);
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
								<h4 class="mb-sm-0">Склады</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Склады</li>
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
                                <strong class="card-title">Добавить склад</strong>
                            </div>
                            <div class="card-body">

								<form method="post" action="admin_warehouses.php">
									<div class="form-group" style="text-align: center">
									<input type="hidden" name="id" value="<?= $editWh ? $editWh['id'] : 0 ?>">
									Название: <input type="text" name="name" class="form-control" value="<?= $editWh ? htmlspecialchars($editWh['name']) : '' ?>"><br>
									Адрес: <input type="text" name="address" class="form-control" value="<?= $editWh ? htmlspecialchars($editWh['address']) : '' ?>"><br>
									<button type="submit" name="save_warehouse" class="btn btn-warning">Сохранить</button>
									</div>
								</form>
								
							</div>
						</div>
					</div>
				</div>

				<div class="row">

                     <div class="col-lg-12">
                        <div class="card mt-5">
                            <div class="card-header bg-success-subtle">
                                <strong class="card-title">Список складов</strong>
                            </div>
                            <div class="card-body">

								<div class="table-responsive">
								<table class="table table-bordered table-hover border-success">
								<thead class="bg-success text-white">
									<th>ID</th><th>Название</th><th>Адрес</th><th>Действия</th>
								</thead>
								<tbody>
								<?php
								$resList = mysql_query("SELECT * FROM warehouses ORDER BY id ASC");
								while ($w = mysql_fetch_assoc($resList)) {
									echo "<tr>
										<td>".$w['id']."</td>
										<td>".htmlspecialchars($w['name'])."</td>
										<td>".htmlspecialchars($w['address'])."</td>
										<td><a href='admin_warehouses.php?edit=".$w['id']."'>Изменить</a></td>
									</tr>";
								}
								?>
								</tbody>
								</table>
								</div>
							</div>
						</div>
					</div>
				</div>
	
<?php
	include("footer.php");
?>
