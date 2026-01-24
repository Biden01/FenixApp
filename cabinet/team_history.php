<?php
$tablePageLayout = true;
include('header.php');

$user_id = 0;
$resu = mysql_query("select user_id from matrix_v where login_id=".$row['id']);
if (mysql_num_rows($resu) > 0) {
	$user_id = mysql_result($resu, 0);
	$directs = mysql_result(mysql_query("select count(*) from users where sponsor=".$row['id']." and status>0"), 0);
}

$bls = [0, 12, 25, 50, 120, 240, 480, 0, 0, 0, 0, 0];
$liders = [0, 0, 0, 0, 0, 0, 0, 0, 300, 900, 2700, 8100, 10000, 25000];
$apartments = [0, 0, 0, 0, 0, 0, 0, 0, 200, 300, 500, 0, 0];
$bonus_rates = [0, 0.15, 0.15, 0.15, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20, 0.20];
$quickstart = [0, 1, 2, 3, 10, 15, 25, 0, 0, 0, 0, 0];
$amounts = [0, 25, 50, 90, 160, 350, 670, 0, 0, 0, 0, 0];
$milestones = [0, 0, 0, 600, 5000, 15000, 30000, 100000, 500000, 1000000, 1500000];
$statuses = ['Guest', 'Beginner', 'Consultant', 'Advisor', 'Partner', 'Manager', 'Director', 'Gold Director', 'President', 'Consul', 'Ambassador', 'Gold Ambassador', 'Diamond', 'Rich Holder'];

function nodecount($node)   //Function to calculate leftcount
  {
	
	$count = 0; $l = 0; $sum = 0;
	$k = -1;
	$arr[0] = $node;
	//echo 'test';
	$res1 = mysql_query("select line from m_transfer where user_id=".$node." AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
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
		  $res2 = mysql_query("select line from m_transfer where user_login='".$array2['login']."' AND YEARWEEK(sent_time, 1) = YEARWEEK(CURDATE(), 1) order by id desc limit 0, 1");
		  echo mysql_error();
		  if (mysql_num_rows($res2)>0) {
			  $row1 = mysql_fetch_array($res1);
			  $l++;
			  $sum += $row1['line'];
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

	if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png'; else $avatar = 'assets/images/avatars/avatar.png';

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
                                <h1 class="main-title float-left">Прогресс команды</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Прогресс команды</li>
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

                                    <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
												<th scope="col" class="text-center">#</th>
                                                <th scope="col" class="text-center">ФИО</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Статус</th>
												<th scope="col" class="text-center">ББС</th>
												<th scope="col" class="text-center">Баланс</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php
											$i = 1;
											$res = mysql_query("select * from users where sponsor=".$row['id']);
											if (mysql_num_rows($res) > 0) {
											while ($rows = mysql_fetch_array($res)) {
											?>
                                            <tr>
												<td class="align-middle text-center"><?= $i++ ?></td>
                                                <td class="align-middle text-center"><?= $rows['fio'] ?></td>
                                                <td class="align-middle text-center"><?= $rows['id'] ?></td>
                                                <td class="align-middle text-center"><?= $statuses[$rows['status']] ?></td>
												<td class="align-middle text-center"><?= $rows['bbs'] ?> $</td>
												<td class="align-middle text-center"><?= $rows['akwa'] ?> $</td>
                                            </tr>
											<?php
											}
											}
											?>
                                        </tbody>
                                    </table>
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
<?php
include('footer.php');
?>