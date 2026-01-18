<?php
include("db_connect.php");
include("constants.php");
date_default_timezone_set('Asia/Almaty');

if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] != '1') {
  http_response_code(403);
  echo json_encode(["error"=>"denied"]);
  exit;
}

function q($sql){
  $res = mysql_query($sql);
  if(!$res){
    http_response_code(500);
    echo json_encode(["error"=>mysql_error(), "sql"=>$sql]);
    exit;
  }
  return $res;
}

$type = isset($_GET['type']) ? $_GET['type'] : '';

header('Content-Type: application/json; charset=utf-8');

// helper: build last 30 days buckets
function last30daysBuckets($tableSql, $dateField, $valueFieldAlias){
  $labels = [];
  $data = [];
  for ($i=29; $i>=0; $i--){
    $d = date('Y-m-d', strtotime("-$i days"));
    $labels[] = $d;
    $data[$d] = 0;
  }

  $res = q($tableSql);
  while ($r = mysql_fetch_assoc($res)){
    $day = $r['day'];
    if (isset($data[$day])) $data[$day] = (float)$r[$valueFieldAlias];
  }

  return ["labels"=>$labels, "data"=>array_values($data)];
}

if ($type === 'new_users_30d') {
  $sql = "
    SELECT DATE(reg_time) AS day, COUNT(*) AS cnt
    FROM users
    WHERE reg_time >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
    GROUP BY DATE(reg_time)
  ";
  echo json_encode(last30daysBuckets($sql, 'reg_time', 'cnt'));
  exit;
}

if ($type === 'qv_30d') {
  $sql = "
    SELECT DATE(sent_time) AS day, IFNULL(SUM(line),0) AS qv
    FROM m_transfer
    WHERE sent_time >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
    GROUP BY DATE(sent_time)
  ";
  echo json_encode(last30daysBuckets($sql, 'sent_time', 'qv'));
  exit;
}

if ($type === 'passive_30d') {
  $sql = "
    SELECT DATE(paid_at) AS day, IFNULL(SUM(qv),0) AS qv
    FROM client_passive_bonus
    WHERE paid_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
    GROUP BY DATE(paid_at)
  ";
  echo json_encode(last30daysBuckets($sql, 'paid_at', 'qv'));
  exit;
}

if ($type === 'rank_dist') {
  // from users
  $sql = "
    SELECT rang AS r, COUNT(*) AS c
    FROM users
	WHERE rang > 0
    GROUP BY rang
    ORDER BY rang ASC
  ";
  $res = q($sql);
  $labels = [];
  $data = [];
  while ($r = mysql_fetch_assoc($res)) {
    $labels[] = $rangs[$r['r']];
    $data[] = (int)$r['c'];
  }
  echo json_encode(["labels"=>$labels, "data"=>$data]);
  exit;
}

if ($type === 'package_dist') {
  // from users
  $sql = "
    SELECT status AS s, COUNT(*) AS c
    FROM users
	WHERE status > 0
    GROUP BY status
    ORDER BY status ASC
  ";
  $res = q($sql);
  $labels = [];
  $data = [];
  while ($r = mysql_fetch_assoc($res)) {
    $labels[] = $statuses[$r['s']];
    $data[] = (int)$r['c'];
  }
  echo json_encode(["labels"=>$labels, "data"=>$data]);
  exit;
}

if ($type === 'top_bonus') {
  $sql = "
    SELECT login, totalbonus
    FROM users
    ORDER BY totalbonus DESC
    LIMIT 20
  ";
  $res = q($sql);
  $labels = [];
  $data = [];
  while ($r = mysql_fetch_assoc($res)) {
    $labels[] = "#".$r['login'];
    $data[] = (float)$r['totalbonus'];
  }
  echo json_encode(["labels"=>$labels, "data"=>$data]);
  exit;
}

echo json_encode(["error"=>"unknown type"]);
