<?php
include('header.php');
date_default_timezone_set('Asia/Almaty');
$date = date("Y-m-d H:i:s");
//echo $date.'test';
$user_id = 0;
$directs = 0;
$resu = mysql_query("select user_id from matrix_v where login_id=".$row['id']);
if (mysql_num_rows($resu) > 0) {
	$user_id = mysql_result($resu, 0);
	echo $user_id;
	$directs = intval(mysql_result(mysql_query("select count(*) as total from users where sponsor=".$row['id']." and status>0"), 0));
}

$bls = [0, 12, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0];
$liders = [0, 0, 0, 0, 0, 0, 0, 0, 300, 900, 2700, 8100, 10000, 25000];
$apartments = [0, 0, 0, 0, 0, 0, 0, 0, 200, 300, 500, 0, 0];
$rates = [0, 0.08, 0.08, 0.08, 0.10, 0.10, 0.10, 0.13, 0.15, 0.16, 0.16, 0.17, 0.17, 0.20];
$bonuses = [0, 1.8, 3.75, 7.5, 24, 48, 96, 0, 0, 0, 0, 0];
$quickstart = [0, 1, 2, 3, 10, 15, 25, 0, 0, 0, 0, 0];
$amounts = [0, 25, 50, 90, 160, 350, 670, 0, 0, 0, 0, 0];
$milestones = [0, 150, 300, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Guest', 'Beginner', 'Consultant', 'Advisor', 'Partner', 'Manager', 'Director', 'Gold Director', 'President', 'Consul', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Rich Holder'];

function nodecount($node)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0;
	$k = -1;
	$arr[0] = $node;
	$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node;
	$execsql = mysql_query($sql);
	if (mysql_num_rows($execsql) > 0) {
	$array = mysql_fetch_array($execsql);
	$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
	//$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$sum += $row1['line'];
	}
	
	while ($k < $count) {
		
		$k++;
		$node = $arr[$k];
		$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node*2;
		$execsql = mysql_query($sql);
		$array = mysql_fetch_array($execsql);

		if (!empty($array['login']))
		{
		  $count++;
		  $arr[$count] = $node*2;
		  $res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $sum += $row1['line'];
		  }
		} 
		
		$sql2 = "SELECT login, user_id FROM matrix_v WHERE user_id = ".($node*2+1);
		$execsql2 = mysql_query($sql2);
		$array2 = mysql_fetch_array($execsql2);
		if (!empty($array2['login']))
		{
		  $count++;
		  $arr[$count] = $node*2+1;
		  $res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1)order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row2 = mysql_fetch_array($res2);
			  $l++;
			  $sum += $row2['line'];
		  }
		}
	}
	}
	//echo $count;
    return $sum;
    
  }

	$left = 0; $right = 0;
	if ($user_id > 0) {
		$left = nodecount($user_id*2);
		$right = nodecount($user_id*2+1);
	}

	//if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png'; else $avatar = 'assets/images/avatars/avatar.png';
	$avatar = 'assets/images/avatars/avatar.png';

	$weektime = new DateTime($row['reset_time']);
	$date = $weektime->sub(new DateInterval('P7D'));
	$weektime = $date->format('Y-m-d H:i:s');
	$resw = mysql_query("select * from matrix_s where sponsor=".$row['id']." and post_time>='".$weektime."' and post_time<='".$row['reset_time']."'");
	echo mysql_error();
	$partners = mysql_num_rows($resw);
	$new_status = false;
	$has_new_status = mysql_query("select * from history where user_id=".$row['id']." and (date(post_time)='".date('Y-m-d',strtotime("-1 days"))."' or date(post_time)='".date('Y-m-d')."')");
	if (mysql_num_rows($has_new_status) > 0) $new_status = true;
	$members = 0;
	$resx = mysql_query("select status from matrix_s where sponsor=".$row['id']." order by id asc limit 0,3");
	while ($rowx = mysql_fetch_array($resx)) {
		if ($rowx['status'] >= $row['status']) $members++;	
	}

	$revenue = 0;
	if ($row['revenue'] == 0) {		
		$revenue = mysql_result(mysql_query("select sum(revenue) from matrix_s where sponsor=".$row['id']),0);
		$row['revenue'] = $revenue;
		$eligible = mysql_result(mysql_query("select count(*) from matrix_s where sponsor=".$row['id']." and status>=".$row['status']),0);
		if ($eligible == 3 && $row['revenue']>=$milestones[$row['status']+1]) {
			//mysql_query("update matrix_s set revenue=revenue+".$bls[$product_id+1].", status=status+1 where login_id=".$sponsor);
			mysql_query("update users set status=status+1 where id=".$row['id']);
			mysql_query("insert into history (user_id, old_status, new_status, post_time) values (".$row['id'].", ".$row['status'].", ".($row['status']+1).", '".date('Y-m-d H:i:s')."')");
		}
	}

	$line1 = mysql_result(mysql_query("select total from matchingbonus where user_id=".$row['id']." and YEARWEEK(post_date,1)=YEARWEEK(CURDATE(),1) limit 0,1"),0);
?>
<style>
.timer li {
  display: inline-block;
  font-size: 0.7em;
  list-style-type: none;
  padding: 1em;
  text-transform: uppercase;
}

.timer li span {
  display: block;
  font-size: 2rem;
}
	
#content {
	display: none;	
}
	
#countdown {
	display: block;	
}
	
#content1 {
	display: none;	
}
	
#countdown1 {
	display: block;	
}
	
</style>

<script>
	
(function () {
  const second = 1000,
        minute = second * 60,
        hour = minute * 60,
        day = hour * 24;

  let birthday = "<?= $row['reset_time'] ?>",
      countDown = new Date(birthday).getTime(),
      x = setInterval(function() {    

        let now = new Date().getTime(),
            distance = countDown - now;
		
		document.getElementById("days").innerText = Math.floor(distance / (day)),
        document.getElementById("hours").innerText = Math.floor((distance % (day)) / (hour)),
        document.getElementById("minutes").innerText = Math.floor((distance % (hour)) / (minute)),
        document.getElementById("seconds").innerText = Math.floor((distance % (minute)) / second);
		  
        //do something later when date is reached
        if (distance < 0 || isNaN(distance)) {
          let countdown = document.getElementById("countdown"), content = document.getElementById("content");
          countdown.style.display = "none";
		  content.style.display = "block";
          clearInterval(x);
        }		
        //seconds
      }, 1000)
  <?php
	if ($row['active'] > 0) { 
  ?>
  let birthday1 = "<?= '2021-12-29 00:00:00' ?>",
  <?php
	}
	else {
  ?>
  let birthday1 = "<?= '2021-11-29 00:00:00' ?>",
	 <? } ?>
      countDown1 = new Date(birthday1).getTime(),
      x1 = setInterval(function() {    

        let now1 = new Date().getTime(),
            distance1 = countDown1 - now1;
		
		document.getElementById("days1").innerText = Math.floor(distance1 / (day)),
        document.getElementById("hours1").innerText = Math.floor((distance1 % (day)) / (hour)),
        document.getElementById("minutes1").innerText = Math.floor((distance1 % (hour)) / (minute)),
        document.getElementById("seconds1").innerText = Math.floor((distance1 % (minute)) / second);
		  
        //do something later when date is reached
        if (distance1 < 0 || isNaN(distance1)) {
          let countdown1 = document.getElementById("countdown1"), content1 = document.getElementById("content1");
          countdown1.style.display = "none";
		  content1.style.display = "block";
          clearInterval(x);
        }		
        //seconds
      }, 1000)
  }());
</script>

<script>
function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("link");
  copyText.disabled = false;

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");
  copyText.disabled = true;
  /* Alert the copied text */
  //alert("Copied the text: " + copyText.value);
}
	
function myFunction2() {
  /* Get the text field */
  var copyText = document.getElementById("link2");
  copyText.disabled = false;

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");
  copyText.disabled = true;
  /* Alert the copied text */
  //alert("Copied the text: " + copyText.value);
}
	
function myFunction3() {
  /* Get the text field */
  var copyText = document.getElementById("link3");
  copyText.disabled = false;

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");
  copyText.disabled = true;
  /* Alert the copied text */
  //alert("Copied the text: " + copyText.value);
}
</script>

        <div class="content-page">

            <!-- Start content -->
            <div class="content">

                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Бэк-офис</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Бэк-офис</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->

					<div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mb-3">

                                <div class="card-body">

                                    <table class="table table-responsive-xl">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-center">Информация</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Статус</th>
												<th scope="col" class="text-center">Баланс</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="align-middle text-center">
													<div class="pr-2"><img src="<?= $avatar ?>" width="80px"></div>
													<div><?= $row['fio'] ?><br><i><?= $row['login'] ?></i></div>
												</td>
                                                <td class="align-middle text-center"><?= $row['id'] ?></td>
                                                <td class="align-middle text-center"><?= $statuses[$row['status']] ?></td>
												<td class="align-middle text-center"><?= $row['akwa'] ?> $</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
								
								<div class="card-footer">
									<div class="form-group">
										<label>Реферальная ссылка</label><br>
										Левый<br>
										<input class="form-control" id="link" name="skype" type="text" value="https://rstar.kz/main/register.php?rel=<?= base64_encode($row["login"]) ?>&child=1" disabled />
										<button onclick="myFunction()" class="btn btn-primary">Скопировать</button><br>
										Правый<br>
										<input class="form-control" id="link2" name="skype" type="text" value="https://rstar.kz/main/register.php?rel=<?= base64_encode($row["login"]) ?>&child=2" disabled />
										<button onclick="myFunction2()" class="btn btn-primary">Скопировать</button>
									</div>
									<div class="form-group">
										<label>USDT (Tether TRC-20)</label>
										<input class="form-control" id="link3" name="skype" type="text" value="TQ29h7GCswBKhcoJBiLNXWPeXSb7PgKoiX" disabled />
										<button onclick="myFunction3()" class="btn btn-primary">Скопировать</button>
									</div>
								</div>
                            </div>
                            <!-- end card-->
                        </div>
					</div>
					
					<div class="row">
						
						<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3><i class="fas fa-crown"></i> Следующий статус</h3>
                                </div>
								<div class="card-body">
									<p class="font-600 mb-1">Личника со статусом <?= $statuses[$row['status']] ?><span class="text-info pull-right"><b><?= $members ?></b></span></p>
                                    <div class="progress">
                                        <div class="progress-bar progress-xs bg-success" role="progressbar" style="width: <?= $members>=3?'100%':($members/3*100).'%' ?>" aria-valuenow="<?= $members/3*100 ?>" aria-valuemin="0" aria-valuemax="3"></div>
                                    </div>
									<div class="text-center pt-2">
										<p>Для перехода на статус "<?= $statuses[$row['status']+1] ?>" нужно:</p>
										<p>Минимум 3 личника со статусом "<?= $statuses[$row['status']] ?>".</p>
									</div>
								</div>
							</div>
						</div>
						
						<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3><i class="fas fa-hourglass-start"></i> Quickstart Bonus</h3>
                                    до следующего зачисления осталось:
                                </div>
								<div class="card-body">
									<div id="countdown">
										<ul class="timer text-center" style="padding-left: 0.1em">
											<li><span id="days"></span>День</li>
											<li><span id="hours"></span>Час</li>
											<li><span id="minutes"></span>Минут</li>
											<li><span id="seconds"></span>Секунд</li>
										</ul>
									</div>
									<div id="content" class="text-center">
										<span class="alert alert-danger">Время истекло или Вы неактивны</span>
									</div>
									<div class="text-center">
										<span class="text-primary font-weight-bold"><?= $partners ?> личников за неделю</span>
									</div>
								</div>
							</div>
						</div>
						
					</div>

                    <div class="row">
						
						<div class="col-xs-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="card-box noradius noborder bg-info">
								<i class="fas fa-user float-right text-white"></i>
                                <h7 class="text-white text-uppercase m-b-20">Личники</h7>
                                <h1 class="m-b-20 text-white"><?= $directs ?></h1>
                                <span class="text-white">&nbsp;</span>
                            </div>
                        </div>

                        <div class="col-xs-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="card-box noradius noborder bg-purple">
                                <i class="fas fa-chevron-circle-left float-right text-white"></i>
                                <h7 class="text-white text-uppercase m-b-20">Левая ветка</h7>
                                <h1 class="m-b-20 text-white"><?= $left + $row['leftsum'] ?> RS</h1>
                                <span class="text-white">за неделю</span>
                            </div>
                        </div>

                        <div class="col-xs-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="card-box noradius noborder bg-success">
                                <i class="fas fa-chevron-circle-right float-right text-white"></i>
                                <h7 class="text-white text-uppercase m-b-20">Правая ветка</h7>
                                <h1 class="m-b-20 text-white"><?= $right + $row['rightsum'] ?> RS</h1>
                                <span class="text-white">за неделю</span>
                            </div>
                        </div>
						
						<div class="col-xs-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="card-box noradius noborder bg-danger">
                                <i class="fas fa-street-view float-right text-white"></i>
                                <h7 class="text-white text-uppercase m-b-20">Career Bonus</h7>
                                <h1 class="m-b-20 text-white"><?= $liders[$row['status']] ?> $</h1>
                                <span class="text-white">ожидается</span>
                            </div>
                        </div>
						
						<div class="col-xs-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="card-box noradius noborder bg-secondary">
                                <i class="fa fa-building float-right text-white"></i>
                                <h7 class="text-white text-uppercase m-b-20">Home Bonus</h7>
                                <h1 class="m-b-20 text-white">0</h1>
                                <span class="text-white">за все время</span>
                            </div>
                        </div>
						
						<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3><i class="fas fa-hourglass-start"></i> Активация</h3>
                                    до следующей оплаты осталось:
                                </div>
								<div class="card-body">
									<div id="countdown1">
										<ul class="timer text-center" style="padding-left: 0.1em">
											<li><span id="days1"></span>День</li>
											<li><span id="hours1"></span>Час</li>
											<li><span id="minutes1"></span>Минут</li>
											<li><span id="seconds1"></span>Секунд</li>
										</ul>
									</div>
									<div id="content1" class="text-center">
										<span class="alert alert-danger">Время истекло или Вы неактивны</span>
									</div>
									<div class="text-center">
										<span class="text-primary font-weight-bold"></span>
									</div>
								</div>
							</div>
						</div>
                        
                    </div>
                    <!-- end row -->

                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3><i class="fas fa-history"></i> Бонусы</h3>
                                </div>

                                <div class="card-body">
                                    <p class="font-600 mb-1">Welcome Bonus (8$)<span class="text-info pull-right"><b><?php if ($row['status']==0) echo '0%'; else echo '100%'; ?></b></span></p>
                                    <div class="progress">
                                        <div class="progress-bar progress-xs bg-success" role="progressbar" style="width: <?php if ($row['status']==0) echo '0%'; else echo '100%'; ?>" aria-valuenow="<?php if ($row['status']==0) echo '0%'; else echo '100%'; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>

                                    <div class="mb-3"></div>

                                    <p class="font-600 mb-1">Binary Bonus <span class="text-info pull-right"><b><?= intval(min($left+$row['leftsum'], $right+$row['rightsum'])*$rates[$row['status']]) ?> $</b></span>
                                    </p>
                                    <div class="progress">
                                        <div class="progress-bar progress-xs bg-info" role="progressbar" style="width: 78%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="75">
                                        </div>
                                    </div>
									
									<div class="mb-3"></div>

                                    <p class="font-600 mb-1">Upline Bonus <span class="text-warning pull-right"><b><?= $row['upline'] ?> RS</b></span></p>
                                    <div class="progress">
                                        <div class="progress-bar progress-xs bg-warning" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="0">
                                        </div>
                                    </div>

                                    <div class="mb-3"></div>

                                    <p class="font-600 mb-1">Travel Bonus <span class="text-warning pull-right"><b>0%</b></span></p>
                                    <div class="progress">
                                        <div class="progress-bar progress-xs bg-warning" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="0">
                                        </div>
                                    </div>

                                    <div class="mb-3"></div>

                                    <p class="font-600 mb-1">Auto Bonus <span class="text-danger pull-right"><b><?= $row['totalsum']+min($left, $right) ?> RS</b></span></p>
                                    <div class="progress">
                                        <div class="progress-bar progress-xs bg-danger" role="progressbar" style="width: <?= (($row['totalsum']+min($left, $right))/350000)*100 ?>%" aria-valuenow="<?= (($row['totalsum']+min($left, $right))/350000)*100 ?>" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>

                                    <div class="mb-3"></div>

                                    <p class="font-600 mb-1">Home Bonus <span class="text-danger pull-right"><b><?= $row['totalsum']+min($left, $right) ?> RS</b></span></p>
                                    <div class="progress">
                                        <div class="progress-bar progress-xs bg-danger" role="progressbar" style="width: <?= (($row['totalsum']+min($left, $right))/3500000)*100 ?>%" aria-valuenow="<?= (($row['totalsum']+min($left, $right))/3500000)*100 ?>" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end card-->
                        </div>

                    </div>
                    <!-- end row-->

                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->

		<footer class="footer">
            <span class="text-right">                
                Все права защищены <a target="_blank" href="#">RichStar</a>
            </span>
            <span class="float-right" style="color: white">
                <!-- Copyright footer link MUST remain intact if you download free version. -->
                <!-- You can delete the links only if you purchased the pro or extended version. -->
                <!-- Purchase the pro or extended version with PHP version of this template: https://bootstrap24.com/template/nura-admin-4-free-bootstrap-admin-template -->
                Powered by <a target="_blank" style="color: white" href="https://bootstrap24.com" title="Download free Bootstrap templates"><b>Bootstrap24.com</b></a>
            </span>
        </footer>

        <script src="assets/js/modernizr.min.js"></script>
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/moment.min.js"></script>

        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>

        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/jquery.nicescroll.js"></script>

        <!-- App js -->
        <script src="assets/js/admin.js"></script>

    </div>
    <!-- END main -->

    <!-- BEGIN Java Script for this page -->
    <script src="assets/plugins/chart.js/Chart.min.js"></script>
    <script src="assets/plugins/datatables/datatables.min.js"></script>

    <!-- Counter-Up-->
    <script src="assets/plugins/waypoints/lib/jquery.waypoints.min.js"></script>
    <script src="assets/plugins/counterup/jquery.counterup.min.js"></script>

    <!-- dataTabled data -->
    <script src="assets/data/data_datatables.js"></script>

    <!-- Charts data -->
    <script src="assets/data/data_charts_dashboard.js"></script>
    <script>
        $(document).on('ready', function() {
            // data-tables
            $('#dataTable').DataTable({
                data: dataSet,
                columns: [{
                    title: "Name"
                }, {
                    title: "Position"
                }, {
                    title: "Office"
                }, {
                    title: "Extn."
                }, {
                    title: "Date"
                }, {
                    title: "Salary"
                }]
            });

            // counter-up
            $('.counter').counterUp({
                delay: 10,
                time: 600
            });
        });
    </script>
    <!-- END Java Script for this page -->
	<script src="assets/plugins/sweetalert/sweetalert.min.js"></script>
	<script>
    $(document).on('ready',function() {

        $(document).on( "click", "#example1", function() {
            swal("Hello world!");
        });

        $(document).on( "click", "#example2", function() {
            swal("Here's the title!", "...and here's the text!")       
        });

        $(document).on( "click", "#example3", function() {
            swal("Good job!", "You clicked the button!", "success")      
        });
	});
	
	<?php
	if ($new_status) echo 'swal({
							title: "Поздравляем!",
							text: "Вы перешли на новый статус '.$statuses[$row['status']].'",
							icon: "success",
						})';
	?>
	</script>

</body>

</html>
		