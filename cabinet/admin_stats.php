<?php
$title = "Статистика (Admin)";
include("header.php");

if ($_SESSION['login'] != '1') {
  die("Access denied");
}

date_default_timezone_set('Asia/Aqtau');

function q($sql){
  $res = mysql_query($sql);
  if(!$res) die("SQL error: ".mysql_error()."<br>IN: ".$sql);
  return $res;
}

function one($sql, $field=null){
  $res = q($sql);
  $row = mysql_fetch_assoc($res);
  if(!$row) return 0;
  if($field === null) return array_values($row)[0];
  return $row[$field];
}

// Dates
$today = date('Y-m-d');
$weekStart = date('Y-m-d', strtotime('monday this week'));
$monthStart = date('Y-m-01');

// ---- KPIs ----
$totalUsers = (int) one("SELECT COUNT(*) c FROM users", "c");
$totalLeaders = (int) one("SELECT COUNT(*) c FROM users WHERE type=1", "c");
$totalClients = (int) one("SELECT COUNT(*) c FROM users WHERE type=0", "c");
$activePurchasers = (int) one("SELECT COUNT(*) c FROM users WHERE status2 > 0", "c");

$newUsersToday = (int) one("SELECT COUNT(*) c FROM users WHERE DATE(reg_time)='$today'", "c");
$newUsersWeek  = (int) one("SELECT COUNT(*) c FROM users WHERE DATE(reg_time)>='$weekStart'", "c");

$qvToday = (float) one("SELECT IFNULL(SUM(line),0) s FROM m_transfer WHERE DATE(sent_time)='$today'", "s");
$qvWeek  = (float) one("SELECT IFNULL(SUM(line),0) s FROM m_transfer WHERE DATE(sent_time)>='$weekStart'", "s");

$passiveMonth = (float) one("SELECT IFNULL(SUM(qv),0) s FROM client_passive_history WHERE DATE(paid_at)>='$monthStart'", "s");

// binary last week: week_start_date = monday of last week
$lastWeekStart = date('Y-m-d', strtotime('monday last week'));
$binaryLastWeek = (float) one("
  SELECT IFNULL(SUM(bonus_amount),0) s
  FROM binary_weekly_volume
  WHERE week_start_date='$lastWeekStart'
", "s");

?>
<div class="body-wrapper">
  <div class="container-fluid">

    <div class="row">
      <div class="col-12">
        <h3 class="mb-3">Admin статистика</h3>
      </div>

      <!-- KPI cards -->
      <?php
      $cards = [
        ["Всего пользователей", $totalUsers],
        ["Лидеры", $totalLeaders],
        ["Клиенты", $totalClients],
        ["Активные покупатели", $activePurchasers],
        ["Регистрации сегодня", $newUsersToday],
        ["Регистрации за неделю", $newUsersWeek],
        ["QV сегодня (m_transfer)", $qvToday],
        ["QV за неделю (m_transfer)", $qvWeek],
        ["Пассив за месяц (history)", $passiveMonth],
        ["Бинарный бонус прошл. неделя", $binaryLastWeek],
      ];
      foreach ($cards as $c) {
        echo '
        <div class="col-md-3 mb-3">
          <div class="card">
            <div class="card-body">
              <div class="text-muted">'.$c[0].'</div>
              <div class="fs-5 fw-bold">'.$c[1].'</div>
            </div>
          </div>
        </div>';
      }
      ?>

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

      <!-- Rank distribution + top earners -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5>Распределение рангов</h5>
            <div id="chart_ranks" style="height:320px;"></div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5>Топ 20 по totalbonus</h5>
            <div id="chart_topbonus" style="height:320px;"></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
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
  fetchJSON("admin_stats_data.php?type=top_bonus"),
]).then(([newUsers, qv, passive, ranks, topBonus]) => {
  renderLine("#chart_new_users", "Новые пользователи", newUsers.labels, "Users", newUsers.data);
  renderLine("#chart_qv", "QV по дням (m_transfer)", qv.labels, "QV", qv.data);
  renderLine("#chart_passive", "Пассив по дням (history)", passive.labels, "QV", passive.data);

  renderDonut("#chart_ranks", "Ранги", ranks.labels, ranks.data);
  renderBar("#chart_topbonus", "Top 20 totalbonus", topBonus.labels, "totalbonus", topBonus.data);
});
</script>

<?php include("footer.php"); ?>
