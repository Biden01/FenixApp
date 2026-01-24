<?php
include("db_connect.php");
session_start();

// Simple "is admin or warehouse manager" check
$isAdmin = ($_SESSION['login'] == '1');

$title = "Управление складом";
$tablePageLayout = true;
include("header.php");

// Get current user
$resUser = mysql_query("SELECT * FROM users WHERE login='".mysql_real_escape_string($_SESSION['login'])."' LIMIT 1");
if (!$resUser || mysql_num_rows($resUser) == 0) {
    die("User not found");
}
$currentUser = mysql_fetch_assoc($resUser);
$currentUserId = intval($currentUser['id']);

// Which warehouses can this user see?
$warehouseIds = [];

if ($isAdmin) {
    // admin sees all
    $resWh = mysql_query("SELECT id, name FROM warehouses ORDER BY name ASC");
} else {
    // warehouse manager: only own warehouses
    $resWh = mysql_query("
        SELECT w.id, w.name
        FROM warehouse_managers wm
        JOIN warehouses w ON w.id = wm.warehouse_id
        WHERE wm.user_id = ".$currentUserId."
        ORDER BY w.name ASC
    ");
}

$warehouses = [];
while ($w = mysql_fetch_assoc($resWh)) {
    $warehouses[] = $w;
    $warehouseIds[] = intval($w['id']);
}

if (empty($warehouses)) {
    die("Нет доступных складов");
}

// handle manual stock adjustment
if (isset($_POST['adjust_stock'])) {
    $warehouse_id = intval($_POST['warehouse_id']);
    $product_id   = intval($_POST['product_id']);
    $qty_change   = intval($_POST['qty_change']); // +N or -N
    $note         = mysql_real_escape_string($_POST['note']);

    // safety: check warehouse permission
    if (!$isAdmin && !in_array($warehouse_id, $warehouseIds)) {
        die("Нет доступа к этому складу");
    }

    if ($warehouse_id > 0 && $product_id > 0 && $qty_change != 0) {
        // Adjust only physical quantity here, not reserved.
        mysql_query("
            INSERT INTO warehouse_stock (warehouse_id, product_id, quantity, reserved)
            VALUES (".$warehouse_id.", ".$product_id.", ".$qty_change.", 0)
            ON DUPLICATE KEY UPDATE quantity = quantity + ".$qty_change."
        ");

        // log movement
        $movement_type = $qty_change > 0 ? 'in' : 'adjust';
        mysql_query("
            INSERT INTO stock_movements
                (product_id, warehouse_id, qty_change, movement_type, ref_type, ref_id, note, created_at, created_by)
            VALUES (
                ".$product_id.",
                ".$warehouse_id.",
                ".$qty_change.",
                '".$movement_type."',
                'manual',
                NULL,
                '".$note."',
                NOW(),
                ".$currentUserId."
            )
        ");
    }
}

// load products for dropdown
$resProd = mysql_query("
    SELECT id, name, sku
    FROM products
    WHERE is_active = 1
    ORDER BY name ASC
");
$products = [];
while ($p = mysql_fetch_assoc($resProd)) {
    $products[] = $p;
}

// load stock list for all visible warehouses
$stockRows = [];
if (!empty($warehouseIds)) {
    $idList = implode(',', $warehouseIds);
    $resStock = mysql_query("
        SELECT ws.warehouse_id, ws.product_id, ws.quantity, ws.reserved,
               w.name AS wh_name, p.name AS prod_name, p.sku
        FROM warehouse_stock ws
        JOIN warehouses w ON w.id = ws.warehouse_id
        JOIN products p   ON p.id = ws.product_id
        WHERE ws.warehouse_id IN (".$idList.")
        ORDER BY w.name, p.name
    ");
    while ($s = mysql_fetch_assoc($resStock)) {
        $stockRows[] = $s;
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
								<h4 class="mb-sm-0">Управление складом</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Управление складом</li>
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
                                <strong class="card-title">Ручная корректировка остатков</strong>
                            </div>
                            <div class="card-body">
								<form method="post" action="admin_stock.php">
									<label>Склад:</label>
									<select name="warehouse_id" class="form-control">
										<?php foreach ($warehouses as $w) { ?>
											<option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option>
										<?php } ?>
									</select><br>

									<label>Товар:</label>
									<select name="product_id" class="form-control">
										<?php foreach ($products as $p) { ?>
											<option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['sku']) ?>)</option>
										<?php } ?>
									</select><br>

									<label>Изменение количества (плюс или минус):</label>
									<input type="text" name="qty_change" value="0" class="form-control"><br>

									<label>Комментарий:</label>
									<input type="text" name="note" size="50" class="form-control"><br><br>

									<button type="submit" name="adjust_stock" class="btn btn-warning">Сохранить</button>
								</form>
							</div>
						</div>
					</div>
				</div>

				<div class="row">

                     <div class="col-lg-12">
                        <div class="card mt-5">
                            <div class="card-header bg-success-subtle">
                                <strong class="card-title">Текущие остатки</strong>
                            </div>
                            <div class="card-body">

								<div class="table-responsive">
								<table class="table table-bordered table-hover border-success">
								<thead class="bg-success text-white">
									<th>Склад</th>
									<th>Товар</th>
									<th>На складе</th>
									<th>Резерв</th>
									<th>Доступно</th>
								</thead>
								<tbody>
								<?php foreach ($stockRows as $s) {
									$quantity  = intval($s['quantity']);
									$reserved  = intval($s['reserved']);
									$available = $quantity - $reserved;
									?>
									<tr>
										<td><?= htmlspecialchars($s['wh_name']) ?></td>
										<td><?= htmlspecialchars($s['prod_name']) ?></td>
										<td><?= $quantity ?></td>
										<td><?= $reserved ?></td>
										<td><?= $available ?></td>
									</tr>
								<?php } ?>
								</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>

<?php
	include("footer.php");				
?>
