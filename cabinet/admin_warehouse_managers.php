<?php
include("db_connect.php");
session_start();

$title = "Назначение менеджеров складов";
$tablePageLayout = true;
include("header.php");

// simple admin check, adjust to your logic
if ($_SESSION['login'] != '1') {
    die("Нет доступа");
}

// handle new assignment
if (isset($_POST['assign'])) {
    $warehouse_id = intval($_POST['warehouse_id']);
    $user_id      = intval($_POST['user_id']);

    if ($warehouse_id > 0 && $user_id > 0) {
        mysql_query("
            INSERT IGNORE INTO warehouse_managers (warehouse_id, user_id)
            VALUES (".$warehouse_id.", ".$user_id.")
        ");
    }
}

// handle delete
if (isset($_GET['del_wh']) && isset($_GET['del_user'])) {
    $del_wh   = intval($_GET['del_wh']);
    $del_user = intval($_GET['del_user']);
    mysql_query("
        DELETE FROM warehouse_managers
        WHERE warehouse_id = ".$del_wh." AND user_id = ".$del_user."
    ");
}

// load warehouses
$resWh = mysql_query("SELECT id, name FROM warehouses ORDER BY name ASC");
$warehouses = [];
while ($w = mysql_fetch_assoc($resWh)) {
    $warehouses[] = $w;
}

// load possible managers (e.g. all leaders)
// adjust WHERE type=1 to your real "Leader" type value
$resUsers = mysql_query("
    SELECT id, login, fio, type
    FROM users
    WHERE type = 1   -- 1 = Leader? adjust if needed
    ORDER BY fio ASC
");
$users = [];
while ($u = mysql_fetch_assoc($resUsers)) {
    $users[] = $u;
}

// current assignments
$resAssign = mysql_query("
    SELECT wm.warehouse_id, wm.user_id, w.name AS wh_name, u.login, u.fio
    FROM warehouse_managers wm
    JOIN warehouses w ON w.id = wm.warehouse_id
    JOIN users u      ON u.id = wm.user_id
    ORDER BY w.name, u.fio
");
$assignments = [];
while ($a = mysql_fetch_assoc($resAssign)) {
    $assignments[] = $a;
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
								<h4 class="mb-sm-0">Назначение менеджеров складов</h4>

								<div class="page-title-right">
									<ol class="breadcrumb m-0">
										<li class="breadcrumb-item"><a href="index.php">Главная</a></li>
										<li class="breadcrumb-item active">Назначение менеджеров складов</li>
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
                                <strong class="card-title">Добавить менеджера на склад</strong>
                            </div>
                            <div class="card-body">
								<form method="post" action="admin_warehouse_managers.php">
									<label>Склад:</label>
									<select name="warehouse_id" class="form-control">
										<?php foreach ($warehouses as $w) { ?>
											<option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option>
										<?php } ?>
									</select>
									<br>

									<label>Пользователь (Лидер):</label>
									<select name="user_id" class="form-control">
										<?php foreach ($users as $u) { ?>
											<option value="<?= $u['id'] ?>">
												#<?= $u['id'] ?> <?= htmlspecialchars($u['fio']) ?> (<?= htmlspecialchars($u['login']) ?>)
											</option>
										<?php } ?>
									</select>
									<br>

									<button type="submit" name="assign" class="btn btn-warning">Назначить</button>
								</form>
							</div>
						</div>
					</div>
				</div>

				<div class="row">

                     <div class="col-lg-12">
                        <div class="card mt-5">
                            <div class="card-header bg-success-subtle">
                                <strong class="card-title">Текущие назначения</strong>
                            </div>
                            <div class="card-body">

								<div class="table-responsive">
								<table class="table table-bordered table-hover border-success">
								<thead class="bg-success text-white">
									<th>Склад</th>
									<th>Менеджер</th>
									<th>Логин</th>
									<th>Действие</th>
								</thead>
								<tbody>

									<?php foreach ($assignments as $a) { ?>
									<tr>
										<td><?= htmlspecialchars($a['wh_name']) ?></td>
										<td><?= htmlspecialchars($a['fio']) ?> (#<?= $a['user_id'] ?>)</td>
										<td><?= htmlspecialchars($a['login']) ?></td>
										<td>
											<a href="admin_warehouse_managers.php?del_wh=<?= $a['warehouse_id'] ?>&del_user=<?= $a['user_id'] ?>"
											   onclick="return confirm('Удалить назначение?');">
												Удалить
											</a>
										</td>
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
