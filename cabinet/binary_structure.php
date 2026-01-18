<?php

session_start();
require_once('db_connect.php');

include('header.php');
?>
<link rel="stylesheet" href="assets/css/Treant.css">
<link rel="stylesheet" href="assets/css/collapsable.css">
<style>
.chart1 img {
max-width: 50px;
max-height: 60px;
}
</style>
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
					
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="breadcrumb-holder">
                                <h1 class="main-title float-left">Бинарная структура</h1>
                                <ol class="breadcrumb float-right">
                                    <li class="breadcrumb-item">Главная</li>
                                    <li class="breadcrumb-item active">Бинарная структура</li>
                                </ol>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->

                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3><i class="far fa-id-card"></i> Бинарная структура</h3>
                                </div>

                                <div class="card-body align-items-top">

                                	<div class="row align-items-top">
					  					<div class="chart1" id="collapsable-example" style="width: 1500px;height:800px;color: #111;"></div>

<script src="assets/js/raphael.js"></script>
<script src="assets/js/Treant.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/jquery.easing.js"></script>
					
<script>					
                      	
		var chart_config = {
        chart: {
            container: "#collapsable-example",

            animateOnInit: true,
            
            node: {
                collapsable: true
            },
            animation: {
                nodeAnimation: "easeOutBounce",
                nodeSpeed: 700,
                connectorsAnimation: "bounce",
                connectorsSpeed: 700
            }
        },
<?php	
$i = 0; $master = $_SESSION['login'];
if ($row['status'] > 0) {
$flag = ['','',''];
        ?>nodeStructure: {
            image: "assets/images/user3.png",
			text: {
				name: "<?= $master ?>"
			},
	              
	<?php                    
	$id = mysql_result(mysql_query("select user_id from matrix_v where login='".$master."'"),0);	
	if ($id>0) {
	$result3 = mysql_query("select user_id, login from matrix_v where user_id=".($id*2)." or user_id=".($id*2+1)." order by user_id asc");
	if (mysql_num_rows($result3) != 0) {
	
		?>
		children: [
		
		<?php		
		while ($row3 = mysql_fetch_array($result3)) {
			$i++;
			?>
			{			
			image: "assets/images/user3.png",
			collapsed: true,
			text: {
				name: "<?= $row3['login'] ?>",
				title: "<?= $row3['user_id']==$id*2?'Л':'П' ?>"
			},
			<?php      
			$master1 = $row3['login'];
			$id1 = $row3['user_id'];
			$result4 = mysql_query("select user_id, login from matrix_v where user_id=".($id1*2)." or user_id=".($id1*2+1)." order by user_id asc");
			if (mysql_num_rows($result4) != 0) {
	
			?>
			children: [			
			<?php
			while ($row4 = mysql_fetch_array($result4)) {
			?>
				{
				image: "assets/images/user3.png",
			collapsed: true,
				text: {
					name: "<?= $row4['login'] ?>",
				title: "<?= $row4['user_id']==$id1*2?'Л':'П' ?>"
				},
				<?php      
				$master2 = $row4['login'];
				$id2 = $row4['user_id'];
				$result5 = mysql_query("select user_id, login from matrix_v where user_id=".($id2*2)." or user_id=".($id2*2+1)." order by user_id asc");
				if (mysql_num_rows($result5) != 0) {
	
				?>
				children: [			
				<?php
				while ($row5 = mysql_fetch_array($result5)) {
				?>
					{
					image: "assets/images/user3.png",
			collapsed: true,
					text: {
						name: "<?= $row5['login'] ?>",
				title: "<?= $row5['user_id']==$id2*2?'Л':'П' ?>"
					},
					<?php      
					$master3 = $row5['login'];
					$id3 = $row5['user_id'];
					$result6 = mysql_query("select user_id, login from matrix_v where user_id=".($id3*2)." or user_id=".($id3*2+1)." order by user_id asc");
					$n = mysql_num_rows($result6);
					if ($n != 0) {
	
					?>
					children: [			
					<?php
					while ($row6 = mysql_fetch_array($result6)) {
					?>
						{
						image: "assets/images/user3.png",
			collapsed: true,
						text: {
							name: "<?= $row6['login'] ?>",
				title: "<?= $row6['user_id']==$id3*2?'Л':'П' ?>"
						},
						<?php      
						$master3 = $row6['login'];
						$id4 = $row6['user_id'];
						$result7 = mysql_query("select user_id, login from matrix_v where user_id=".($id4*2)." or user_id=".($id4*2+1)." order by user_id asc");
						$n = mysql_num_rows($result7);
						if ($n != 0) {
		
						?>
						children: [			
						<?php
						while ($row7 = mysql_fetch_array($result7)) {
						?>
							{
							image: "assets/images/user3.png",
			collapsed: true,
							text: {
								name: "<?= $row7['login'] ?>",
				title: "<?= $row7['user_id']==$id4*2?'Л':'П' ?>"
							},
							<?php      
							$master3 = $row7['login'];
							$id5 = $row7['user_id'];
							$result8 = mysql_query("select user_id, login from matrix_v where user_id=".($id5*2)." or user_id=".($id5*2+1)." order by user_id asc");
							$n = mysql_num_rows($result8);
							if ($n != 0) {
			
							?>
							children: [			
							<?php
							while ($row8 = mysql_fetch_array($result8)) {
							?>
								{
								image: "assets/images/user3.png",
			collapsed: true,
								text: {
									name: "<?= $row8['login'] ?>",
				title: "<?= $row8['user_id']==$id5*2?'Л':'П' ?>"
								},
								<?php      
								$master4 = $row8['login'];
								$id6 = $row8['user_id'];
								$result9 = mysql_query("select user_id, login from matrix_v where user_id=".($id6*2)." or user_id=".($id6*2+1)." order by user_id asc");
								$n = mysql_num_rows($result9);
								if ($n != 0) {

								?>
								children: [			
								<?php
								while ($row9 = mysql_fetch_array($result9)) {
								?>
									{
									image: "assets/images/user3.png",
			collapsed: true,
									text: {
										name: "<?= $row9['login'] ?>",
				title: "<?= $row9['user_id']==$id6*2?'Л':'П' ?>"
									},
									<?php      
									$master5 = $row9['login'];
									$id7 = $row9['user_id'];
									$result10 = mysql_query("select user_id, login from matrix_v where user_id=".($id7*2)." or user_id=".($id7*2+1)." order by user_id asc");
									$n = mysql_num_rows($result10);
									if ($n != 0) {

									?>
									children: [			
									<?php
									while ($row10 = mysql_fetch_array($result10)) {
									?>
										{
										image: "assets/images/user3.png",
			collapsed: true,
										text: {
											name: "<?= $row10['login'] ?>",
				title: "<?= $row10['user_id']==$id7*2?'Л':'П' ?>"
										},
										<?php      
										$master6 = $row10['login'];
										$id8 = $row10['user_id'];
										$result11 = mysql_query("select user_id, login from matrix_v where user_id=".($id8*2)." or user_id=".($id8*2+1)." order by user_id asc");
										$n = mysql_num_rows($result11);
										if ($n != 0) {

										?>
											children: [			
											<?php
											while ($row11 = mysql_fetch_array($result11)) {
											?>
												{
												image: "assets/images/user3.png",
			collapsed: true,
												text: {
													name: "<?= $row11['login'] ?>",
				title: "<?= $row11['user_id']==$id8*2?'Л':'П' ?>"
												},
												<?php      
												$master7 = $row10['login'];
												$id9 = $row11['user_id'];
												$result12 = mysql_query("select user_id, login from matrix_v where user_id=".($id9*2)." or user_id=".($id9*2+1)." order by user_id asc");
												$n = mysql_num_rows($result12);
												if ($n != 0) {

												?>
													children: [			
													<?php
													while ($row12 = mysql_fetch_array($result12)) {
													?>
														{
														image: "assets/images/user3.png",
			collapsed: true,
														text: {
															name: "<?= $row12['login'] ?>",
				title: "<?= $row12['user_id']==$id9*2?'Л':'П' ?>"
														},
														<?php      
														$master8 = $row12['login'];
														$id10 = $row12['user_id'];
														$result13 = mysql_query("select user_id, login from matrix_v where user_id=".($id10*2)." or user_id=".($id10*2+1)." order by user_id asc");
														$n = mysql_num_rows($result13);
														if ($n != 0) {

														?>
														children: [			
														<?php
														while ($row13 = mysql_fetch_array($result13)) {
														?>
															{
															image: "assets/images/user3.png",
			collapsed: true,
															text: {
																name: "<?= $row13['login'] ?>",
				title: "<?= $row13['user_id']==$id10*2?'Л':'П' ?>"
															},
															<?php      
															$master9 = $row13['login'];
															$id11 = $row13['user_id'];
															$result14 = mysql_query("select user_id, login from matrix_v where user_id=".($id11*2)." or user_id=".($id11*2+1)." order by user_id asc");
															$n = mysql_num_rows($result14);
															if ($n != 0) {

															?>
															children: [			
															<?php
															while ($row14 = mysql_fetch_array($result14)) {
															?>
																{
																image: "assets/images/user3.png",
			collapsed: true,
																text: {
																	name: "<?= $row14['login'] ?>",
				title: "<?= $row14['user_id']==$id11*2?'Л':'П' ?>"
																},
																<?php      
																$master10 = $row14['login'];
																$id12 = $row14['user_id'];
																$result15 = mysql_query("select user_id, login from matrix_v where user_id=".($id12*2)." or user_id=".($id12*2+1)." order by user_id asc");
																$n = mysql_num_rows($result15);
																if ($n != 0) {

																?>
																children: [			
																<?php
																while ($row15 = mysql_fetch_array($result15)) {
																?>
																	{
																	image: "assets/images/user3.png",
			collapsed: true,
																	text: {
																		name: "<?= $row15['login'] ?>",
				title: "<?= $row15['user_id']==$id12*2?'Л':'П' ?>"
																	},
																	<?php      
																	$master11 = $row15['login'];
																	$id13 = $row15['user_id'];
																	$result16 = mysql_query("select user_id, login from matrix_v where user_id=".($id13*2)." or user_id=".($id13*2+1)." order by user_id asc");
																	$n = mysql_num_rows($result16);
																	if ($n != 0) {

																	?>
																	children: [			
																	<?php
																	while ($row16 = mysql_fetch_array($result16)) {
																	?>
																		{
																		image: "assets/images/user3.png",
			collapsed: true,
																		text: {
																			name: "<?= $row16['login'] ?>",
				title: "<?= $row16['user_id']==$id13*2?'Л':'П' ?>"
																		},
																		<?php      
																		$master12 = $row16['login'];
																		$id14 = $row16['user_id'];
																		$result17 = mysql_query("select user_id, login from matrix_v where user_id=".($id14*2)." or user_id=".($id14*2+1)." order by user_id asc");
																		$n = mysql_num_rows($result17);
																		if ($n != 0) {

																		?>
																		children: [			
																		<?php
																		while ($row17 = mysql_fetch_array($result17)) {
																		?>
																			{
																			image: "assets/images/user3.png",
			collapsed: true,
																			text: {
																				name: "<?= $row17['login'] ?>",
				title: "<?= $row17['user_id']==$id14*2?'Л':'П' ?>"
																			},
																			<?php      
																			$master13 = $row17['login'];
																			$id15 = $row17['user_id'];
																			$result18 = mysql_query("select user_id, login from matrix_v where user_id=".($id15*2)." or user_id=".($id15*2+1)." order by user_id asc");
																			$n = mysql_num_rows($result18);
																			if ($n != 0) {

																			?>
																			children: [			
																			<?php
																			while ($row18 = mysql_fetch_array($result18)) {
																			?>
																				{
																				image: "assets/images/user3.png",
			collapsed: true,
																				text: {
																					name: "<?= $row18['login'] ?>",
				title: "<?= $row18['user_id']==$id15*2?'Л':'П' ?>"
																				},
																				<?php      
																				$master14 = $row18['login'];
																				$id16 = $row18['user_id'];
																				$result19 = mysql_query("select user_id, login from matrix_v where user_id=".($id16*2)." or user_id=".($id16*2+1)." order by user_id asc");
																				$n = mysql_num_rows($result19);
																				if ($n != 0) {

																				?>
																				children: [			
																				<?php
																				while ($row19 = mysql_fetch_array($result19)) {
																				?>
																					{
																					image: "assets/images/user3.png",
			collapsed: true,
																					text: {
																						name: "<?= $row19['login'] ?>",
				title: "<?= $row19['user_id']==$id16*2?'Л':'П' ?>"
																					},
																					<?php      
																					$master15 = $row19['login'];
																					$id17 = $row19['user_id'];
																					$result20 = mysql_query("select user_id, login from matrix_v where user_id=".($id17*2)." or user_id=".($id17*2+1)." order by user_id asc");
																					$n = mysql_num_rows($result20);
																					if ($n != 0) {

																					?>
																					children: [			
																					<?php

																					while ($row20= mysql_fetch_array($result20)) {

																					?>
																						{
																						image: "assets/images/user3.png",
																						text: {
																							name: "<?= $row20['login'] ?>",
				title: "<?= $row20['user_id']==$id*17?'Л':'П' ?>"
																						}
																						},	
																					<?php
																					} ?>
																					]
																					<?php } ?>
								},
							<?php }  ?>
							]
																				<?php } ?>
								},
							<?php }  ?>
							]
																			<?php } ?>
								},
							<?php }  ?>
							]
																			<?php } ?>
								},
							<?php }  ?>
							]
																		<?php } ?>
								},
							<?php }  ?>
							]
																	<?php } ?>
								},
							<?php }  ?>
							]
															<?php } ?>
								},
							<?php }  ?>
							]
															<?php } ?>
								},
							<?php }  ?>
							]
												<?php } ?>
								},
							<?php }  ?>
							]
										<?php } ?>
								},
							<?php }  ?>
							]
										<?php } ?>
								},
							<?php }  ?>
							]
									<?php } ?>
								},
							<?php }  ?>
							]
							<?php } ?>
							},
						<?php }  ?>
						]
						<?php } ?>
						},
					<?php }  ?>
					]
						<?php } ?>
					},
				<?php }  ?>
				]
					<?php } ?>
				},
			<?php } ?>
			]
				<?php } ?>
			},
		<?php } ?>	
		]	
	<?php } } ?>
	
	}
    };	
tree = new Treant( chart_config );
<?php
}
?>
</script>
	
		  						</div>
                                <!-- end card-body -->

                            </div>
                            <!-- end card -->

                        </div>
                        <!-- end col -->


                    </div>
                    <!-- end row -->


                </div>
                <!-- END container-fluid -->

            </div>
            <!-- END content -->

        </div>
        <!-- END content-page -->
<?php
include('footer.php');
?>