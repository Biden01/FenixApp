<?php
session_start();

include('db_connect.php');
if ($_SESSION['login'] != '1') {
		header("Location: index.php");
		die();
	}
$title = 'Профиль';
include('header.php');

$message = "";
if (isset($_GET['uid'])) $uid = intval($_GET['uid']); else $uid = 0;

if (isset($_POST['sub_btn'])) {
	if ($uid > 0) {
		$now = time(); // or your date as well

		$fio = mysql_real_escape_string($_POST['fio']);
		$email = mysql_real_escape_string($_POST['email']);
		$phone = mysql_real_escape_string($_POST['phone']);

		mysql_query("update users set fio='".$fio."', email='".$email."', phone='".$phone."' where login='".$uid."'");
		echo mysql_error();
		$message = '<div class="alert alert-success">Данные успешно изменены.</div>';
		
		
	}
	else $message = '<div class="alert alert-danger">Такого ID нет.</div>';
}

$result = mysql_query("select * from users where login='".$uid."'");
if (mysql_num_rows($result) > 0) $row = mysql_fetch_array($result);

if (isset($_POST['sub_avatar'])) {
	$uploaddir = './assets/images/avatars/';
	$uploadfile = $uploaddir.$row['id'].'.png';

	if (move_uploaded_file($_FILES['file-input']['tmp_name'], $uploadfile)) {
		$message2 = "Файл корректен и был успешно загружен.\n";
	} else {
		$message2 = "Файл некорректен или размер файла превышает 500KB.\n";
	}

}

?>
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
</script>

      <div class="body-wrapper">
        <div class="container-fluid">
          <div class="font-weight-medium shadow-none position-relative overflow-hidden mb-7">
            <div class="card-body px-0">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="font-weight-medium  mb-0">Профиль</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="">Главная
                        </a>
                      </li>
                      <li class="breadcrumb-item text-muted" aria-current="page">Профиль</li>
                    </ol>
                  </nav>
                </div>
				
              </div>
            </div>
          </div>
					
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-8 col-lg-9 col-xl-9">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3><i class="far fa-id-card"></i> Профиль</h3>
                                </div>

                                <div class="card-body">


                                    <form action="user_detail.php?uid=<?= $uid ?>" method="post" enctype="multipart/form-data">

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Фамилия, Имя, Отчество</label>
                                                    <input class="form-control" name="fio" type="text" value="<?= $row['fio'] ?>"  />
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>E-mail</label>
                                                    <input class="form-control" name="email" type="email" value="<?= $row['email'] ?>" required />
                                                </div>
                                            </div>
                                        </div>
										
										<div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Логин</label>
                                                    <input class="form-control" type="text" value="<?= $row['login'] ?>" disabled />
                                                </div>
                                            </div>
										
										<div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Телефон</label>
                                                    <input class="form-control" name="phone" type="text" value="<?= $row['phone'] ?>" required />
                                                </div>
                                            </div>


                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Ваш ID</label>
                                                    <input class="form-control" name="skype" type="text" value="<?= $row["id"] ?>"  disabled />
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <hr>
                                                <input type="submit" name="sub_btn" class="btn btn-primary" value="Изменить данные" />
                                            </div>
                                        </div>
										<?= $message ?>

                                    </form>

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
