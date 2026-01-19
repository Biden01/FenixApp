<?php
/**
 * Universal Table Data API with Server-Side Pagination
 * Fenix Cabinet - Optimized for Large Datasets
 */

session_start();
require_once('../db_connect.php');

// Security check
if (!isset($_SESSION['login'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$table = isset($_GET['table']) ? $_GET['table'] : '';
$page = isset($_GET['page']) ? max(0, intval($_GET['page'])) : 0;
$limit = isset($_GET['limit']) ? min(100, max(1, intval($_GET['limit']))) : 40;
$search = isset($_GET['search']) ? mysql_escape_string(trim($_GET['search'])) : '';
$offset = $page * $limit;

$response = [
    'success' => false,
    'data' => [],
    'total' => 0,
    'page' => $page,
    'limit' => $limit,
    'hasMore' => false
];

try {
    switch ($table) {
        case 'withdrawals':
            $response = getWithdrawals($offset, $limit, $search);
            break;

        case 'balances':
            $response = getBalances($offset, $limit, $search);
            break;

        case 'orders':
            $response = getOrders($offset, $limit, $search);
            break;

        case 'clients':
            $response = getClients($offset, $limit, $search);
            break;

        case 'withdraw_b':
            $response = getWithdrawB($offset, $limit, $search);
            break;

        case 'clients_list':
            $response = getClientsList($offset, $limit, $search);
            break;

        default:
            $response['error'] = 'Invalid table';
    }
} catch (Exception $e) {
    $response['error'] = 'Database error';
}

echo json_encode($response);

// ============================================
// TABLE SPECIFIC FUNCTIONS
// ============================================

function getWithdrawals($offset, $limit, $search) {
    global $_SESSION;

    $whereClause = '';
    $type = isset($_GET['type']) ? intval($_GET['type']) : -1;

    // Build WHERE clause
    if ($search != '') {
        $whereClause = " WHERE (v.login LIKE '%$search%' OR v.phone LIKE '%$search%' OR v.karta LIKE '%$search%' OR v.fio LIKE '%$search%')";
    }

    if ($type >= 0) {
        $whereClause .= ($whereClause != '' ? ' AND' : ' WHERE') . " v.status = $type";
    }

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM vyvod as v LEFT JOIN users as u ON u.login=v.login" . $whereClause;
    $countResult = mysql_query($countQuery);
    $totalRow = mysql_fetch_assoc($countResult);
    $total = $totalRow['total'];

    // Get paginated data
    $dataQuery = "SELECT v.*, u.type FROM vyvod as v
                  LEFT JOIN users as u ON u.login=v.login
                  $whereClause
                  ORDER BY v.id DESC
                  LIMIT $offset, $limit";

    $result = mysql_query($dataQuery);
    $data = [];

    $statuses = [
        '<span class="badge bg-warning">В обработке</span>',
        '<span class="badge bg-success">Завершено</span>',
        '<span class="badge bg-danger">Возвращен</span>'
    ];

    while ($row = mysql_fetch_assoc($result)) {
        $actionBtn = '';
        if ($_SESSION['login'] == '1') {
            $disabled = $row['status'] >= 1 ? 'disabled' : '';
            $actionBtn = '<button type="submit" class="btn btn-success btn-sm withdr" data-id="'.$row['id'].'" '.$disabled.'>Выдача</button>';
        }

        $data[] = [
            $row['login'],
            $row['amount'],
            ($row['amount'] * 450),
            ($row['type'] == 1 ? 'Лидер' : 'Клиент'),
            $row['phone'],
            $row['karta'],
            $row['fio'],
            $row['iin'],
            $row['post_time'],
            $statuses[$row['status']],
            $actionBtn
        ];
    }

    return [
        'success' => true,
        'data' => $data,
        'total' => intval($total),
        'page' => intval($offset / $limit),
        'limit' => $limit,
        'hasMore' => ($offset + $limit) < $total
    ];
}

function getBalances($offset, $limit, $search) {
    $whereClause = '';

    if ($search != '') {
        $whereClause = " WHERE receiver LIKE '%$search%' OR amount LIKE '%$search%'";
    }

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM balance" . $whereClause;
    $countResult = mysql_query($countQuery);
    $totalRow = mysql_fetch_assoc($countResult);
    $total = $totalRow['total'];

    // Get paginated data
    $dataQuery = "SELECT * FROM balance
                  $whereClause
                  ORDER BY id DESC
                  LIMIT $offset, $limit";

    $result = mysql_query($dataQuery);
    $data = [];
    $i = $offset + 1;

    while ($row = mysql_fetch_assoc($result)) {
        $data[] = [
            $i++,
            '#' . $row['receiver'],
            $row['amount'],
            $row['sent_time']
        ];
    }

    return [
        'success' => true,
        'data' => $data,
        'total' => intval($total),
        'page' => intval($offset / $limit),
        'limit' => $limit,
        'hasMore' => ($offset + $limit) < $total
    ];
}

function getOrders($offset, $limit, $search) {
    global $_SESSION;

    $whereClause = '';

    if ($_SESSION['login'] != 'admin') {
        $whereClause = " WHERE login='".$_SESSION['login']."'";
    } else {
        $whereClause = " WHERE status > 0 AND id > 1";
    }

    if ($search != '') {
        $whereClause .= " AND (fio LIKE '%$search%' OR phone LIKE '%$search%' OR city LIKE '%$search%' OR address LIKE '%$search%')";
    }

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM users" . $whereClause;
    $countResult = mysql_query($countQuery);
    $totalRow = mysql_fetch_assoc($countResult);
    $total = $totalRow['total'];

    // Get paginated data
    $dataQuery = "SELECT * FROM users
                  $whereClause
                  ORDER BY goods ASC, id ASC
                  LIMIT $offset, $limit";

    $result = mysql_query($dataQuery);
    $data = [];

    $goods = ['', '1 упаковка на выбор', '2 упаковки на выбор', '4 упаковки на выбор', '8 упаковки на выбор'];
    $statuses = ['Ждет отправки', 'Отправлен', 'Получен'];

    while ($row = mysql_fetch_assoc($result)) {
        $statusBadge = 'bg-secondary';
        if ($row['goods'] == 1) $statusBadge = 'bg-info';
        if ($row['goods'] == 2) $statusBadge = 'bg-success';

        $actionBtn = '';
        if ($_SESSION['login'] == 'admin') {
            $disabled = $row['goods'] >= 1 ? 'disabled' : '';
            $actionBtn = '<button class="btn btn-sm btn-primary withdr" data-id="'.$row['id'].'" data-status="1" '.$disabled.'>Отправить</button>';
        } else {
            $disabled = $row['goods'] != 1 ? 'disabled' : '';
            $actionBtn = '<button class="btn btn-sm btn-success withdr" data-id="'.$row['id'].'" data-status="2" '.$disabled.'>Подтвердить</button>';
        }

        $data[] = [
            '#' . $row['id'],
            $row['paid_time'],
            '<span class="badge bg-warning text-dark">' . $goods[$row['status2']] . '</span>',
            $row['fio'],
            $row['phone'],
            $row['city'],
            $row['address'],
            '<span class="badge ' . $statusBadge . '">' . $statuses[$row['goods']] . '</span>',
            $actionBtn
        ];
    }

    return [
        'success' => true,
        'data' => $data,
        'total' => intval($total),
        'page' => intval($offset / $limit),
        'limit' => $limit,
        'hasMore' => ($offset + $limit) < $total
    ];
}

function getClients($offset, $limit, $search) {
    $whereClause = " WHERE id <> 1";

    if ($search != '') {
        $whereClause .= " AND (login LIKE '%$search%' OR fio LIKE '%$search%' OR phone LIKE '%$search%')";
    }

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM users" . $whereClause;
    $countResult = mysql_query($countQuery);
    $totalRow = mysql_fetch_assoc($countResult);
    $total = $totalRow['total'];

    // Get paginated data
    $dataQuery = "SELECT * FROM users
                  $whereClause
                  ORDER BY id ASC
                  LIMIT $offset, $limit";

    $result = mysql_query($dataQuery);
    $data = [];

    while ($row = mysql_fetch_assoc($result)) {
        $data[] = [
            $row['login'],
            $row['pass'],
            $row['fio'],
            $row['phone'],
            '<a href="clients_detail.php?id='.$row['id'].'" class="btn btn-sm btn-info">Детали</a>'
        ];
    }

    return [
        'success' => true,
        'data' => $data,
        'total' => intval($total),
        'page' => intval($offset / $limit),
        'limit' => $limit,
        'hasMore' => ($offset + $limit) < $total
    ];
}

function getWithdrawB($offset, $limit, $search) {
    global $_SESSION;

    $whereClause = '';

    if ($_SESSION['login'] != '1') {
        $whereClause = " WHERE login='".$_SESSION['login']."'";
    }

    if ($search != '') {
        $whereClause .= ($whereClause != '' ? ' AND' : ' WHERE') . " (login LIKE '%$search%' OR karta LIKE '%$search%')";
    }

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM vyvod_b" . $whereClause;
    $countResult = mysql_query($countQuery);
    $totalRow = mysql_fetch_assoc($countResult);
    $total = $totalRow['total'];

    // Get paginated data
    $dataQuery = "SELECT * FROM vyvod_b
                  $whereClause
                  ORDER BY id DESC
                  LIMIT $offset, $limit";

    $result = mysql_query($dataQuery);
    $data = [];

    while ($row = mysql_fetch_assoc($result)) {
        $statusBadge = $row['status'] == 0 ? 'bg-warning' : 'bg-success';
        $statusText = $row['status'] == 0 ? 'В обработке' : 'Завершено';

        $actionBtn = '';
        if ($_SESSION['login'] == '1') {
            $disabled = $row['status'] >= 1 ? 'disabled' : '';
            $actionBtn = '<button type="submit" class="btn btn-success btn-sm withdr" data-id="'.$row['id'].'" '.$disabled.'>Выдача</button>';
        }

        $data[] = [
            $row['login'],
            $row['amount'],
            $row['phone'],
            $row['karta'],
            $row['fio'],
            $row['post_time'],
            '<span class="badge ' . $statusBadge . '">' . $statusText . '</span>',
            $actionBtn
        ];
    }

    return [
        'success' => true,
        'data' => $data,
        'total' => intval($total),
        'page' => intval($offset / $limit),
        'limit' => $limit,
        'hasMore' => ($offset + $limit) < $total
    ];
}

function getClientsList($offset, $limit, $search) {
    global $_SESSION;

    $whereClause = " WHERE type = 0 AND id > 1 AND status > 0";

    if ($search != '') {
        $whereClause .= " AND (login LIKE '%$search%' OR fio LIKE '%$search%' OR phone LIKE '%$search%')";
    }

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM users" . $whereClause;
    $countResult = mysql_query($countQuery);
    $totalRow = mysql_fetch_assoc($countResult);
    $total = $totalRow['total'];

    // Get paginated data
    $dataQuery = "SELECT * FROM users
                  $whereClause
                  ORDER BY id DESC
                  LIMIT $offset, $limit";

    $result = mysql_query($dataQuery);
    $data = [];

    $statuses = ['', '1 упаковка на выбор', '2 упаковки на выбор', '4 упаковки на выбор', '8 упаковки на выбор'];

    while ($row = mysql_fetch_assoc($result)) {
        $typeBadge = $row['type'] == 1 ? '<span class="badge bg-primary">Лидер</span>' : '<span class="badge bg-info">Клиент</span>';
        $packageBadge = '<span class="badge bg-warning text-dark">' . $statuses[$row['status']] . '</span>';
        $actionBtn = '<button type="submit" class="btn btn-sm btn-success withdr" data-id="'.$row['id'].'"><i class="ri-refresh-line me-1"></i>Изменить</button>';

        $data[] = [
            $row['login'],
            $row['fio'],
            $row['phone'],
            '<span id="'.$row['id'].'type">' . $typeBadge . '</span>',
            $row['paid_time'],
            $packageBadge,
            $actionBtn
        ];
    }

    return [
        'success' => true,
        'data' => $data,
        'total' => intval($total),
        'page' => intval($offset / $limit),
        'limit' => $limit,
        'hasMore' => ($offset + $limit) < $total
    ];
}
?>
