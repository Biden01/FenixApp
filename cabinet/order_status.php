<?php
session_start();
include("db_connect.php");

// Simple role check
$isAdmin = ($_SESSION['login'] == '1');

$order_id     = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$order_status = isset($_POST['order_status']) ? intval($_POST['order_status']) : -1;

if ($order_id <= 0 || $order_status < 0) {
    http_response_code(400);
    echo "Invalid data";
    exit;
}

// Load order
$resOrder = mysql_query("
    SELECT * FROM orders WHERE id = ".$order_id." LIMIT 1
");
if (!$resOrder || mysql_num_rows($resOrder) == 0) {
    http_response_code(404);
    echo "Order not found";
    exit;
}
$order = mysql_fetch_assoc($resOrder);

// current status
$currentStatus = intval($order['status']);

// Admin → set to "Отправлен" (1)
if ($order_status == 1) {
    if (!$isAdmin) {
        http_response_code(403);
        echo "Forbidden";
        exit;
    }

    // Only allow 0 -> 1 change
    if ($currentStatus != 0) {
        echo "Already processed";
        exit;
    }

    $warehouse_id = intval($order['warehouse_id']);
    if ($warehouse_id <= 0) {
        http_response_code(500);
        echo "No warehouse for order";
        exit;
    }

    // adjust stock: physical out, reserved down
    $itemsRes = mysql_query("
        SELECT product_id, quantity
        FROM order_items
        WHERE order_id = ".$order_id."
    ");
    if ($itemsRes) {
        mysql_query("START TRANSACTION");
        $ok = true;

        while ($it = mysql_fetch_assoc($itemsRes)) {
            $pid = intval($it['product_id']);
            $qty = intval($it['quantity']);

            // make sure we don't go negative reserved/quantity – simple safe guards
            $upd = mysql_query("
                UPDATE warehouse_stock
                SET 
                    quantity = quantity - ".$qty.",
                    reserved = IF(reserved >= ".$qty.", reserved - ".$qty.", 0)
                WHERE warehouse_id = ".$warehouse_id."
                  AND product_id = ".$pid."
                LIMIT 1
            ");
            if (!$upd) {
                $ok = false;
                break;
            }

            // log movement
            $note = 'Отправка заказа '.$order_id;
            mysql_query("
                INSERT INTO stock_movements
                    (product_id, warehouse_id, qty_change, movement_type, ref_type, ref_id, note, created_at)
                VALUES (
                    ".$pid.",
                    ".$warehouse_id.",
                    -".$qty.",
                    'out',
                    'shipment',
                    '".$order_id."',
                    '".mysql_real_escape_string($note)."',
                    NOW()
                )
            ");
        }

        if ($ok) {
            // update order status to "Отправлен"
            mysql_query("
                UPDATE orders SET status = 1 WHERE id = ".$order_id."
            ");
            mysql_query("COMMIT");
            echo "OK";
        } else {
            mysql_query("ROLLBACK");
            http_response_code(500);
            echo "Stock update error";
        }
    } else {
        http_response_code(500);
        echo "No items";
    }

    exit;
}

// User → set to "Получен" (2)
if ($order_status == 2) {
    // only the owner of the order can confirm
    // (admin also can if you want, but here we check user)
    // load current user
    $login = $_SESSION['login'];
    $resUser = mysql_query("SELECT id FROM users WHERE login='".mysql_real_escape_string($login)."' LIMIT 1");
    $uid = 0;
    if ($resUser && mysql_num_rows($resUser) > 0) {
        $uid = intval(mysql_result($resUser, 0, 'id'));
    }

    if ($uid <= 0 || $uid != intval($order['user_id'])) {
        http_response_code(403);
        echo "Forbidden";
        exit;
    }

    // only allow 1 -> 2
    if ($currentStatus != 1) {
        echo "Wrong status";
        exit;
    }

    mysql_query("
        UPDATE orders SET status = 2 WHERE id = ".$order_id."
    ");

    echo "OK";
    exit;
}

// anything else
echo "Unsupported status";
