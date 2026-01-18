<?php
include('header.php');

$user_id = 0;
$resu = mysql_query("select user_id from matrix_v where login_id=".$row['id']);
if (mysql_num_rows($resu) > 0) {
	$user_id = mysql_result($resu, 0);
	$directs = mysql_result(mysql_query("select count(*) from users where sponsor=".$row['id']." and status>0"), 0);
}

$rate = 450;
$qu = [0, 50, 100, 200, 400, 1000, 2000, 3000, 10500, 21000, 750000, 290000, 900000, 30000000, 80000000];
$rates = [0, 0.05, 0.08, 0.09, 0.12, 0.12, 0.12, 0, 0, 0, 0, 0, 0, 0];
$bonus_rates = [0, 0.05, 0.10, 0.12, 0.20, 0.20, 0.20, 0, 0, 0, 0, 0];
$amounts = [0, 25200, 50400, 100800, 201600, 0, 0, 0, 0, 0, 0, 0, 0, 0];
$milestone = [0, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneRef = [0, 100, 200, 400, 800, 1000, 2000, 4000, 8000, 16000, 32000, 64000];
$limits = [150, 250, 500, 1000, 2000, 3500, 5000];
$statuses = ['Partner', 'Client', 'Start', 'Business', 'VIP'];
$rangs = ['', 'Manager', 'Director', 'Silver Director', 'Gold Director', 'Diamond Director', 'President', 'Consul', 'Silver Consul', 'Gold Consul', 'Diamond', 'Gold Diamond'];

function nodecountall($node, $master_id, $date)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0; $sumRef = 0; $countRef = 0; $childs = array();
	$k = -1;
	$arr[0] = $node;
	$master = $master_id;
	
	$res1 = mysql_query("SELECT login FROM users WHERE login='".$array0['login']."' and sponsor=".$master);
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$childs[] = $row1['login'];
	}

	while ($k < $count) {
		
		$k++;
		$node = $arr[$k];
		$sql = "SELECT login FROM matrix_0 WHERE sponsor = ".$node." limit 0,2";
		$execsql = mysql_query($sql);
		while ($array = mysql_fetch_array($execsql))
		{
		  $count++;
		  $arr[$count] = $array['login'];
		  //$res1 = mysql_query("select line from m_transfer where user_login='".$array['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
		  $res1 = mysql_query("SELECT login FROM users WHERE login='".$array0['login']."' and sponsor=".$master);
			echo mysql_error();
			if (mysql_num_rows($res1)>0) {
				$row1 = mysql_fetch_array($res1);
				$l++;
				$childs[] = $row1['login'];
			}
		}
	}
	//print_r($arr);
    return $childs;
    
  }
function nodecountall($node, $master_id)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0; $sumRef = 0; $countRef = 0; $childs = array();
	$k = -1;
	$arr[0] = $node;
	$sql = "SELECT login, user_id FROM matrix_v WHERE user_id = ".$node;
	$execsql = mysql_query($sql);
	if (mysql_num_rows($execsql) > 0) {
	$array0 = mysql_fetch_array($execsql);
	$master = $master_id;
	$res1 = mysql_query("SELECT login FROM users WHERE login='".$array0['login']."' and sponsor=".$master);
	echo mysql_error();
	if (mysql_num_rows($res1)>0) {
		$row1 = mysql_fetch_array($res1);
		$l++;
		$childs[] = $row1['login'];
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
		  $res1 = mysql_query("SELECT login FROM users WHERE login='".$array['login']."' and sponsor=".$master);
		  echo mysql_error();
		  if (mysql_num_rows($res1)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $childs[] = $row1['login'];
		  }
		} 
		
		$sql2 = "SELECT login, user_id FROM matrix_v WHERE user_id = ".($node*2+1);
		$execsql2 = mysql_query($sql2);
		$array2 = mysql_fetch_array($execsql2);
		if (!empty($array2['login']))
		{
		  $count++;
		  $arr[$count] = $node*2+1;
		  $res2 = mysql_query("SELECT login FROM users WHERE login='".$array2['login']."' and sponsor=".$master);
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row2 = mysql_fetch_array($res2);
			  $l++;
			  $childs[] = $row2['login'];
		  }
		}
	}
	}
    return $childs;

    
  }

	if ($user_id > 0) {
			
			$left_childs = nodecountall($user_id*2, $row['id']);
			$right_childs = nodecountall($user_id*2+1, $row['id']);
	}


?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Мои личники</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Моя личники</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                    </div>
                    <!-- end row -->
					
					<div class="row justify-content-md-center">
						
						<div class="col-xs-6 col-sm-6 col-md-4 col-lg-4 col-xl-4 text-center">
							<div class="card mb-3">
								<div class="card-header">
									<h3><?= $row['fio'] ?> : ID <?= $row['id']?></h3>
								</div>
								<div class="card-body">
									<div class="text-center">
										<p><b><?= $statuses[$row['status']] ?></b></p>
										<p><b><?= $user_id ?></b></p>
									</div>
									
								</div>
							</div>
						</div>
						
					</div>
					
					<div class="row justify-content-md-center">
						<?php
						foreach ($left_childs as $child) {
						?>
						<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 col-xl-4 text-center">
							<div class="card mb-3">
								<div class="card-header">
									<h3>ID: <?= $child ?></h3>
								</div>
								<div class="card-body">
									<div class="text-center">
										<p><b>Левая ветка</b></p>
									</div>
									
									
								</div>
							</div>
						</div>
						<?php
						}
						foreach ($right_childs as $child) {
						?>
						<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 col-xl-4 text-center">
							<div class="card mb-3">
								<div class="card-header">
									<h3>ID: <?= $child ?></h3>
								</div>
								<div class="card-body">
									<div class="text-center">
										<p><b>Правая ветка</b></p>
									</div>
									
									
								</div>
							</div>
						</div>
						<?php
						}
						?>
					</div>

                    <!-- end row-->

                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->
<?php
include('footer.php');
?>