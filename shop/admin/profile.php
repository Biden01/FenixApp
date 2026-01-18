<?php
session_start();
include("db_connect.php");
$result = mysql_query("select * from users where phone='".$_SESSION['phone']."'");

if (mysql_num_rows($result) != 0) {
	$row = mysql_fetch_array($result);
	
	if (isset($_POST['sub_btn']) && $_POST['r_city']!="") {
		$fio = mysql_escape_string($_POST["r_fio"]);
		$city = mysql_escape_string($_POST["r_city"]);
		mysql_query("update users set fio='".$fio."', city='".$city."' where phone='".$row['phone']."'",$con);
		$row['fio'] = $fio;
		$row['city'] = $city;
		
		$uploaddir = './images/avatar/';
		$uploadfile = $uploaddir.$row['user_id'].'.jpg';

		if (move_uploaded_file($_FILES['file-input']['tmp_name'], $uploadfile)) {
			//echo "Файл корректен и был успешно загружен.\n";
		} else {
			//echo "Возможная атака с помощью файловой загрузки!\n";
        }
        
        header("Location: index.php");
	    die();

	}
	
	if (isset($_POST['sub_btn2']) && $_POST['r_password']!="") {
		$pass = mysql_escape_string($_POST["r_password"]);
		mysql_query("update users set password='".$pass."' where phone='".$row['phone']."'",$con);
		$row['password'] = $pass;
	}
	
}
else {
	header("Location: ../index.php");
	die();
}

include("header.php");
$i = 1;
$sponsor = $row['user_id'];
while ($sponsor>0 && $i <= 8) {
	$result_x = mysql_query("select user_id, insta, sponsor from users where user_id=".$sponsor);
	if (mysql_num_rows($result_x)>0) {
		$row_x = mysql_fetch_array($result_x);
		$sponsor = $row_x['sponsor'];
		$data[] = $row_x;
	}
	$i++;
}
//print_r($data);
?>
<style>
	#my_avatar1 {
		border-image: url("images/insta_border_sm.png");
		border-image-slice:27 27 27 27;
		border-image-width:27px 27px 27px 27px;
		border-image-outset:0px 0px 0px 0px;
		border-image-repeat:stretch stretch;
	}
	.media a {
		color: #fff;
	}
	.modal-backdrop {
    /* bug fix - no overlay */    
    display: none;    
}
</style>
<script>
function hide() {
  var x = document.getElementById("pass");
  x.type = "password";
}
function show() {
  var x = document.getElementById("pass");
  x.type = "text";
}
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script>
/*	var token = '6790446600.eae7038.5846f7c711204511aa133139a5fcea61',
    userid = 1362124742, // rudrastyh - my username :)
    num_photos = 4;
$.noConflict();
  jQuery( document ).ready(function( $ ) {
	$.ajax({ // the first ajax request returns the ID of user rudrastyh
		url: 'https://api.instagram.com/v1/users/self/media/recent',
		dataType: 'jsonp',
		type: 'GET',
		data: {access_token: token, q: userid}, // actually it is just the search by username
		success: function(data){
				console.log(data);
				$("#my_avatar").prop("src",data.data[0].id);
			},
		error: function(data){
			console.log(data);
		}
	});
  });*/
$.noConflict();
jQuery( document ).ready(function( $ ) {
	$('.pop').on('click', function() {
			//$('.imagepreview').attr('src', $(this).find('img').attr('src'));
			$('#imagemodal').modal({show: true, focus: true});   
		});	
	$(".subscr").on('click',function(e) {
		e.preventDefault();
		var id = $(this).data('id');
		$.ajax({
			type: "POST",
			url: "subscribe.php",
			data: { 
				user_id: <?= $row['user_id'] ?>, // < note use of 'this' here
				subs_id: id
			},
			success: function(result) {
				//alert('ok');
				$('#'+id+'btn').attr("disabled","true");
				$('#'+id+'btn').html("Подписки&nbsp<i class='fa fa-check-circle'></i>");
			},
			error: function(result) {
				alert( id+'error');
			}
		});
		window.location.href = $(this).data('target');
	});	  
});
</script>
		<div id="page-wrapper">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-12">
						<h1 class="page-header">Изменить данные</h1>
					</div>
					<!-- /.col-lg-12 -->
				</div>

                <div class="row">

                    <div class="col-lg-12">
                        <div class="card">
                            <form action="profile.php" method="post" enctype="multipart/form-data" class="form-horizontal">
                            <div class="card-body card-block">
                                
                                    <div class="row form-group">
                                        <div class="col col-md-4"><label for="text-input" class=" form-control-label">Полное имя</label></div>
                                        <div class="col-12 col-md-8"><input type="text" id="text-input" name="r_fio" value="<?= $row['fio'] ?>" placeholder="Имя" class="form-control"></div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col col-md-4"><label class=" form-control-label">Номер телефона</label></div>
                                        <div class="col-12 col-md-8">
                                            <p class="form-control-static"><?= $row['phone'] ?></p>
                                        </div>
                                    </div>
                                    
                                        <div class="row form-group">
                                            <div class="col col-md-4"><label for="select" class=" form-control-label">Город</label></div>
                                            <div class="col-12 col-md-8">
                                                <select name="r_city" id="select" class="form-control">
                                                    <?php
                                                        foreach ($cities as $gorod) {
                                                        ?>
                                                        <option value="<?= $gorod?>" <?php if ($gorod==$row['city']) echo ' selected="selected"'; ?>><?= $gorod?></option>
                                                        <? } ?>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        
                            </div>
                            <div class="card-footer">
                                <input type="submit" class="btn btn-success btn-sm" name="sub_btn"  value="Сохранить">
                            </div>
                            <div class="card-body card-block">
                                <div class="row form-group">
                                    <div class="col col-md-4"><label for="password-input" class=" form-control-label">Пароль</label></div>
                                    <div class="col-12 col-md-8"><input type="password" id="pass" name="r_password" placeholder="Пароль" value="<?= $row['password'] ?>" class="form-control"><small class="help-block form-text">придумайте пароль посложнее</small></div>
                                    <div class="col-md-12" style="text-align: right"><button type="button" class="btn btn-warning" onmousedown='show()' onmouseup='hide()' ontouchstart="show()" ontouchend="hide()">Показать пароль</button></div>
                                </div>														
                            </div>
                            <div class="card-footer">
                                <input type="submit" class="btn btn-success btn-sm" name="sub_btn2"  value="Сохранить">
                            </div>
                            </form>
                        </div>
                    </div>
            </div>

                </div><!-- .animated -->
            </div><!-- .content -->
        </div><!-- /#right-panel -->
        <!-- Right Panel -->

<?php
include("footer.php");
?>
