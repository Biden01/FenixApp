<?php
// session_start(); // Убрано - вызывается в header.php

include('db_connect.php');
$title = 'Статистика';
include('header.php');

// Dates
$today = date('Y-m-d');
$weekStart = date('Y-m-d', strtotime('monday this week'));
$monthStart = date('Y-m-01');

$total_paid = intval(mysql_result(mysql_query("select count(*) from users where status>0"), 0));
$total_paid_week = intval(mysql_result(mysql_query("select count(*) from users where YEARWEEK(paid_time)=YEARWEEK('".$date."') and status>0"), 0));

$total_binary = intval(mysql_result(mysql_query("select sum(totalkzt) from binarybonus"), 0));

function get_last_week_monday() {
    $today = time();
    $dow = date('N', $today); // 1 = Mon .. 7 = Sun
    $thisMonday = strtotime('-'.($dow-1).' days', $today);
    $lastMonday = strtotime('-7 days', $thisMonday);
    return date('Y-m-d', $lastMonday);
}

$last_week_monday = get_last_week_monday();

$totalqv = 0;
$totalkzt = 0;

$result = mysql_query("SELECT * FROM users where type=1 ORDER BY id ASC");
while ($row = mysql_fetch_array($result)) {
    $user_id = intval($row['id']);
    $status_idx = intval($row['status']); // 1..4
    $rang_idx   = intval($row['rang']);   // 0..11

    // if user has no active package, skip
    if ($status_idx <= 0 || !isset($rates[$status_idx])) {
        continue;
    }

    // ---- get last week's volume per leg from binary_weekly_volume ----
    $left_week  = 0;
    $right_week = 0;

    $resv = mysql_query("SELECT leg, volume_qv 
                         FROM binary_weekly_volume
                         WHERE user_id=".$user_id."
                           AND week_start_date='".$last_week_monday."'");
    if ($resv && mysql_num_rows($resv) > 0) {
        while ($v = mysql_fetch_assoc($resv)) {
            if ($v['leg'] == 'L') $left_week  = intval($v['volume_qv']);
            if ($v['leg'] == 'R') $right_week = intval($v['volume_qv']);
        }
    }

    // add carry from previous weeks (users.leftsum / rightsum)
    $left  = $left_week  + $row['leftsum'];
    $right = $right_week + $row['rightsum'];

    if ($left == 0 && $right == 0) {
        // nothing to pay
        continue;
    }

    // ---- RAW BINARY BONUS ----
    $matched_qv    = min($left, $right);                 // QV on small leg
    $rate_for_user = $rates[$status_idx];               // per original script
    $raw_bonus     = $matched_qv * $rate_for_user;      // before limit

    // ---- LIMIT BASED ON RANK & STATUS ----
    $max_bonus = 0;
    if (isset($limits[$rang_idx]) && isset($limits[$rang_idx][$status_idx])) {
        $max_bonus = $limits[$rang_idx][$status_idx];
    } else {
        // if limit is missing for some reason, fallback to raw (or 0 if you prefer)
        $max_bonus = $raw_bonus;
    }

    // final weekly bonus (capped)
    $kzt = min($raw_bonus, $max_bonus);

    // ---- carry calculation ----
    if ($left <= $right) {
        $left_carry  = 0;
        $right_carry = $right - $left;
        $paid_side   = $left;  // matched QV
    } else {
        $left_carry  = $left - $right;
        $right_carry = 0;
        $paid_side   = $right;
    }
    $totalqv  += $matched_qv;
    $totalkzt += $kzt;
}

$totalClients = (int) mysql_result(mysql_query("SELECT COUNT(*) c FROM users WHERE type=0 and status>0"),0);

$newUsersToday = (int) mysql_result(mysql_query("SELECT COUNT(*) c FROM users WHERE DATE(reg_time)='$today'"),0);
$newUsersWeek  = (int) mysql_result(mysql_query("SELECT COUNT(*) c FROM users WHERE DATE(reg_time)>='$weekStart'"),0);

$qvToday = (float) mysql_result(mysql_query("SELECT IFNULL(SUM(line),0) s FROM m_transfer WHERE DATE(sent_time)='$today'"),0);
$qvWeek  = (float) mysql_result(mysql_query("SELECT IFNULL(SUM(line),0) s FROM m_transfer WHERE DATE(sent_time)>='$weekStart'"),0);

$passiveMonth = (float) mysql_result(mysql_query("SELECT IFNULL(SUM(qv),0) s FROM client_passive_bonus WHERE DATE(paid_at)>='$monthStart'"),0);

?>

<div class="body-wrapper">
        <div class="container-fluid">
          <div class="font-weight-medium shadow-none position-relative overflow-hidden mb-7">
            <div class="card-body px-0">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-medium  mb-0">Статистика</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="">Главная
                        </a>
                      </li>
                      <li class="breadcrumb-item text-muted" aria-current="page">Статистика</li>
                    </ol>
                  </nav>
                </div>
                <div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6 col-lg-3 d-flex align-items-stretch">
              <div class="card w-100 position-relative overflow-hidden">
                <div class="card-body">
                  <div class="d-flex align-items-end justify-content-between">
                    <div>
                      <h4 class="card-title"><?= $total_paid ?></h4>
                      <p class="card-subtitle">Покупок</p>
                    </div>
                    <span class="text-success fw-normal"><?= $total_paid_week ?> за неделю</span>
                  </div>
                </div>
                <div id="widgest-chart-1"></div>
              </div>
            </div>
			
            <div class="col-sm-6 col-lg-3 d-flex align-items-stretch">
              <div class="card w-100 position-relative overflow-hidden">
                <div class="card-body p-4">
                  <div class="mb-7 pb-8">
                    <p class="card-subtitle">Клиенты</p>
                    <h4 class="card-title mt-1"><?= $totalClients ?></h4>
                  </div>
                  <div id="widgest-chart-4" class="ms-n2 ms-rtl-n2"></div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3 d-flex align-items-stretch">
              <div class="card w-100 position-relative overflow-hidden">
                <div class="card-body p-4">
                  <div class="d-flex align-items-end justify-content-between mb-3">
                    <div>
                      <h4 class="card-title"><?= $total_binary ?></h4>
                      <p class="card-subtitle">Бинар</p>
                    </div>
                    <span class="text-danger fw-normal"><?= $totalkzt ?> за неделю</span>
                  </div>
                  <div id="widgest-chart-2" class="ms-n2  ms-rtl-n2"></div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3 d-flex align-items-stretch">
              <div class="card w-100 position-relative overflow-hidden">
                <div class="card-body">
                  <div class="d-flex align-items-end justify-content-between">
                    <div>
                      <h4 class="card-title"><?= $qvWeek ?></h4>
                      <p class="card-subtitle">QV за неделю</p>
                    </div>
                    <span class="text-success fw-normal"><?= $qvToday ?> за день</span>
                  </div>
                </div>
                <div id="widgest-chart-3"></div>
              </div>
            </div>
			  
	  <!-- Rank distribution + top earners -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5>Распределение рангов</h5>
            <div id="chart_ranks" style="height:320px;"></div>
          </div>
        </div>
      </div>
			  
	  <!-- Rank distribution + top earners -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5>Покупки по пакетам</h5>
            <div id="chart_packages" style="height:320px;"></div>
          </div>
        </div>
      </div>
			  
      <!-- Charts -->
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <h5 class="mb-3">Графики (30 дней)</h5>
            <div id="chart_new_users" style="height:320px;"></div>
            <div class="mt-4" id="chart_qv" style="height:320px;"></div>
            <div class="mt-4" id="chart_passive" style="height:320px;"></div>
          </div>
        </div>
      </div>

      <div class="col-md-12">
        <div class="card">
          <div class="card-body">
            <h5>Топ 20 по бонусам</h5>
            <div id="chart_topbonus" style="height:320px;"></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

  <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../assets/js/widget/widgets-charts.js"></script>
<script>
function fetchJSON(url) {
  return fetch(url, {credentials: "same-origin"}).then(r => r.json());
}

function renderLine(el, title, categories, seriesName, data) {
  var options = {
    chart: { type: "line", height: 320, toolbar: {show:false} },
    series: [{ name: seriesName, data: data }],
    xaxis: { categories: categories },
    title: { text: title },
    stroke: { width: 3 }
  };
  new ApexCharts(document.querySelector(el), options).render();
}

function renderDonut(el, title, labels, data) {
  var options = {
    chart: { type: "donut", height: 320 },
    series: data,
    labels: labels,
    title: { text: title },
    legend: { position: "bottom" }
  };
  new ApexCharts(document.querySelector(el), options).render();
}

function renderBar(el, title, categories, seriesName, data) {
  var options = {
    chart: { type: "bar", height: 320, toolbar: {show:false} },
    series: [{ name: seriesName, data: data }],
    xaxis: { categories: categories },
    title: { text: title },
    plotOptions: { bar: { horizontal: true } }
  };
  new ApexCharts(document.querySelector(el), options).render();
}

Promise.all([
  fetchJSON("admin_stats_data.php?type=new_users_30d"),
  fetchJSON("admin_stats_data.php?type=qv_30d"),
  fetchJSON("admin_stats_data.php?type=passive_30d"),
  fetchJSON("admin_stats_data.php?type=rank_dist"),
  fetchJSON("admin_stats_data.php?type=package_dist"),
  fetchJSON("admin_stats_data.php?type=top_bonus"),
]).then(([newUsers, qv, passive, ranks, packages, topBonus]) => {
  renderLine("#chart_new_users", "Новые пользователи", newUsers.labels, "Users", newUsers.data);
  renderLine("#chart_qv", "QV по дням (покупки)", qv.labels, "QV", qv.data);
  renderLine("#chart_passive", "Клиентский кешбэк по дням", passive.labels, "QV", passive.data);

  renderDonut("#chart_ranks", "Ранги", ranks.labels, ranks.data);
  renderDonut("#chart_packages", "Пакеты", packages.labels, packages.data);
  renderBar("#chart_topbonus", "Toп 20 по бонусам", topBonus.labels, "totalbonus", topBonus.data);
});
</script>

<?php
include("footer.php");
?>