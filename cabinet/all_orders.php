<?php
$title = 'Заказы';
$tablePageLayout = true;
include("header.php");

// current logged-in user row is usually in $row
// $row['id'], $row['login'], $row['fio'], etc.

$goods = ['', '1 упаковка на выбор', '2 упаковки на выбор', '4 упаковки на выбор', '8 упаковки на выбор'];
$order_statuses = ['Ждет отправки', 'Отправлен', 'Получен'];

// if admin – see all orders, otherwise see only own
if ($_SESSION['login'] == 'admin') {
    $ordersRes = mysql_query("
        SELECT o.*, u.fio, u.phone, u.city, u.address, w.name AS warehouse_name
        FROM orders o
        JOIN users u ON u.id = o.user_id
        LEFT JOIN warehouses w ON w.id = o.warehouse_id
        ORDER BY o.status ASC, o.id ASC
    ");
} else {
    $ordersRes = mysql_query("
        SELECT o.*, u.fio, u.phone, u.city, u.address, w.name AS warehouse_name
        FROM orders o
        JOIN users u ON u.id = o.user_id
        LEFT JOIN warehouses w ON w.id = o.warehouse_id
        WHERE o.user_id = ".intval($row['id'])."
        ORDER BY o.id DESC
    ");
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script>
function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}

$.noConflict();
jQuery( document ).ready(function( $ ) {
    $(".withdr").on('click',function(e) {
        e.preventDefault();
        var order_id = $(this).data('id');
        var status   = $(this).data('status');
        $.ajax({
            type: "POST",
            url: "order_status.php",
            data: {
                order_id: order_id,
                order_status: status
            },
            success: function(result) {
                // simple: disable button and show checkmark
                $('#'+order_id+'btn').attr("disabled","true");
                $('#'+order_id+'btn').html("<i class='fa fa-check-circle'></i>");
                // optionally reload or update status text via JS
            },
            error: function(result) {
                alert(order_id + ' error');
            }
        });
    });
});
</script>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- start page title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Заказы</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Главная</a></li>
                <li class="breadcrumb-item active">Заказы</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
      <!-- end page title -->

      <div class="row">
        <div class="col-md-12">
          <div class="card mt-5">
            <div class="card-header bg-success-subtle">
              <h5>Заказы</h5>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-hover border-success">
                  <thead class="bg-success text-white">
                    <tr>
                      <th>Номер заказа</th>
                      <th>Дата</th>
                      <th>Статус</th>
                      <th>Покупатель</th>
                      <th>Склад</th>
                      <th>Товары (план)</th>
                      <th>Товары (список)</th>
                      <th>Телефон</th>
                      <th>Город</th>
                      <th>Адрес</th>
                      <th>Действия</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
                  if ($ordersRes && mysql_num_rows($ordersRes) > 0) {
                      while ($o = mysql_fetch_array($ordersRes)) {

                          // load order items
                          $itemsRes = mysql_query("
                              SELECT oi.quantity, p.name, p.sku
                              FROM order_items oi
                              JOIN products p ON p.id = oi.product_id
                              WHERE oi.order_id = ".$o['id']."
                          ");
                          $itemsText = '';
                          if ($itemsRes && mysql_num_rows($itemsRes) > 0) {
                              $tmp = [];
                              while ($it = mysql_fetch_assoc($itemsRes)) {
                                  $tmp[] = intval($it['quantity']).' x '.$it['name'];
                              }
                              $itemsText = implode('<br>', $tmp);
                          }

                          $plan_id   = intval($o['plan_id']);
                          $planGoods = isset($goods[$plan_id]) ? $goods[$plan_id] : '';

                          $statusIdx = intval($o['status']); // 0,1,2
                          $statusText = isset($order_statuses[$statusIdx]) ? $order_statuses[$statusIdx] : 'Неизвестно';

                          echo '<tr>';
                          echo '<td>'.$o['id'].'-'.$o['user_id'].'-'.$o['plan_id'].'</td>';
                          echo '<td>'.$o['created_at'].'</td>';
                          echo '<td>'.$statusText.'</td>';
                          echo '<td>'.htmlspecialchars($o['fio']).'</td>';
                          echo '<td>'.htmlspecialchars($o['warehouse_name']).'</td>';
                          echo '<td>'.$planGoods.'</td>';
                          echo '<td>'.$itemsText.'</td>';
                          echo '<td>'.htmlspecialchars($o['phone']).'</td>';
                          echo '<td>'.htmlspecialchars($o['city']).'</td>';
                          echo '<td>'.htmlspecialchars($o['address']).'</td>';

                          // actions:
                          if ($_SESSION['login'] == 'admin') {
                              // admin: Отправить (change status 0 -> 1)
                              $disabled = ($statusIdx >= 1) ? 'disabled' : '';
                              echo '<td><button type="button" class="btn btn-warning withdr" id="'.$o['id'].'btn" data-id="'.$o['id'].'" data-status="1" '.$disabled.'>Отправить</button></td>';
                          } else {
                              // user: Подтвердить получение (only when status = 1 "Отправлен")
                              $disabled = ($statusIdx != 1) ? 'disabled' : '';
                              echo '<td><button type="button" class="btn btn-warning withdr" id="'.$o['id'].'btn" data-id="'.$o['id'].'" data-status="2" '.$disabled.'>Подтвердить получение</button></td>';
                          }

                          echo '</tr>';
                      }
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
