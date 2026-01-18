<?php
session_start();
include("db_connect.php");
include "smsc_api.php";
$result = mysql_query("select * from users where login='".$_SESSION['login']."'");

$st = $_POST['f_search']; 

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
}
else {
	header("Location: ../index.php");
	die();
}

include("header.php");
?>
<link href="https://unpkg.com/tabulator-tables/dist/css/tabulator.min.css" rel="stylesheet">
 <script type="text/javascript" src="https://unpkg.com/tabulator-tables/dist/js/tabulator.min.js"></script>
<script>
		
var tableDataNested = [
	<?php
	$res = mysql_query("select * from users where sponsor='".$_SESSION['login']."'");
	if (mysql_num_rows($res)) {
		while ($rows = mysql_fetch_array($res)) {
			$login = $rows['login'];
			$id = $rows['id'];
			$sponsor = $rows['sponsor'];
			$carat = $statuses[$rows['status']];
			$leaf = 0;
			$product = $statuses[$rows['status2']].'/'.$qu[$rows['status2']];
			echo '{id: '.$id.', login:"'.$login.'", sponsor:"'.$sponsor.'", carat:"'.$carat.'", product:"'.$product.'", leaf:"'.$leaf.'" },';
		}
	}
	?>
];

</script>

        <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-1 text-gray-800">Структура</h1>

                    <!-- Content Row -->
                    <div class="row">
                    <div class="col-md-12">
                        
						 <div class="card">
                            <div class="card-header">
                                <strong class="card-title">Структура</strong>
                            </div>
                            <div class="card-body">
								<?= ($message2!="")?$message2:""; ?>
                                <div id="example-table"></div>
                            </div>
                        </div>
					</div>
                </div>
				
            </div><!-- .animated -->
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Go Diamond &copy; 2022</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

<script>
var table = new Tabulator("#example-table", {
    height:"311px",
    data:tableDataNested,
    dataTree:true,
	dataTreeCollapseElement:"<i class='fas fa-minus-square'></i>",
    columns:[
	{title:"ID", field:"id", width:80, responsive:0},
    {title:"Логин", field:"login", width:200, responsive:0}, //never hide this column
    {title:"Спонсор", field:"sponsor", width:200},
    {title:"Карат", field:"carat", width:150, responsive:2}, //hide this column first
    {title:"Продукция", field:"product", hozAlign:"center", sorter:"date", width:200},
	{title:"Ветка", field:"leaf", width:150},
    ],
});
	
table.on("rowClick", function(e, row) {
    var data = row.getData();
	if (row.getTreeChildren().length == 0) {
		var id = data.id;
		$.ajax({
			type: "POST",
			url: "get_directs.php",
			data: { 
				login: data.login
			},
			success: function(result) {
				var arr = JSON.parse(result);
				for (var i = 0; i < arr.length; i++) {
					var obj = arr[i];
					row.addTreeChild({id:obj.id, login:obj.login, sponsor:obj.sponsor, carat:obj.carat, product:obj.product, leaf:obj.leaf });
				}
			},
			error: function(result) {
				alert( id+'error');
			}
		});
		row.treeExpand();
	}
	else row.treeCollapse();
});
</script>
</body>

</html>
