<?php
session_start();

include('db_connect.php');
$title = 'Профиль';
include('header.php');

$message = "";

if (isset($_POST['sub_btn'])) {
	if ($_POST['password1'] == $_POST['password2']) {
		$now = time(); // or your date as well

		//$fio = mysql_real_escape_string($_POST['fio']);
		$email = mysql_real_escape_string($_POST['email']);
		$phone = mysql_real_escape_string($_POST['phone']);
		$city = mysql_real_escape_string($_POST['city']);
		$address = mysql_real_escape_string($_POST['address']);
		$pass = mysql_real_escape_string($_POST['password1']);

		mysql_query("update users set email='".$email."', phone='".$phone."', city='".$city."', address='".$address."', pass='".$pass."' where login='".$_SESSION['login']."'");
		echo mysql_error();
		$message = 'Ваши данные успешно изменены.';
		
		$result = mysql_query("select * from users where login='".$_SESSION['login']."'");
		if (mysql_num_rows($result) > 0) $row = mysql_fetch_array($result);
	}
	else $message = 'Пароли не совпадают.';
}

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


                                    <form action="profile.php" method="post" enctype="multipart/form-data">

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Фамилия, Имя, Отчество</label>
                                                    <input class="form-control" name="fio" type="text" value="<?= $row['fio'] ?>" disabled />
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

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Логин спонсора</label>
                                                    <input class="form-control" type="text" value="<?= $row['sponsor_login'] ?>" disabled />
                                                </div>
                                            </div>
                                        </div>
										
										<div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Телефон</label>
                                                    <input class="form-control" name="phone" type="text" value="<?= $row['phone'] ?>" required />
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Город</label>
                                                    <input class="form-control" name="city" type="text" value="<?= $row['city'] ?>" required />
                                                </div>
                                            </div>
                                        </div>
										
										<div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Адрес, Почтовый индекс</label>
                                                    <textarea class="form-control" name="address" type="text" required ><?= $row['address'] ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Ваш ID</label>
                                                    <input class="form-control" name="skype" type="text" value="<?= $row["id"] ?>"  disabled />
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Реферальная ссылка</label><br>
													Левый<br>
                                                    <input class="form-control" id="link" name="skype" type="text" value="https://abisorganic.kz/cabinet/register.php?rel=<?= base64_encode($row["login"]) ?>&child=1" disabled />
													<button onclick="myFunction()" class="btn btn-primary">Скопировать</button><br>
													Правый<br>
                                                    <input class="form-control" id="link2" name="skype" type="text" value="https://abisorganic.kz/cabinet/register.php?rel=<?= base64_encode($row["login"]) ?>&child=2" disabled />
													<button onclick="myFunction2()" class="btn btn-primary">Скопировать</button>
                                                </div>
                                            </div>
                                        </div>
										
										<div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Пароль</label>
                                                    <input class="form-control" name="password1" type="password" value="<?= $row['pass'] ?>" />
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Повторите пароль</label>
                                                    <input class="form-control" name="password2" type="password" value="<?= $row['pass'] ?>" />
                                                </div>
                                            </div>
                                        </div>
										
										<?php
										if ($message == 'Пароли не совпадают.')
										echo '<div class="alert alert-danger" role="alert">
                                        '.$message.'
                                    	</div>';
										else if ($message != "")
										echo '<div class="alert alert-success" role="alert">
                                        '.$message.'
                                    	</div>';
										?>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <hr>
                                                <input type="submit" name="sub_btn" class="btn btn-primary" value="Изменить данные" />
                                            </div>
                                        </div>

                                    </form>

                                </div>
                                <!-- end card-body -->

                            </div>
                            <!-- end card -->

                        </div>
                        <!-- end col -->



                        <div class="col-xs-12 col-sm-12 col-md-4 col-lg-3 col-xl-3">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3><i class="far fa-file-image"></i> Аватар</h3>
                                </div>

                                <div class="card-body text-center">
									<form action="profile.php" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-lg-12">
											<?php
											if (is_file('assets/images/avatars/'.$row['id'].'.png')) $avatar = 'assets/images/avatars/'.$row['id'].'.png';
											else $avatar = 'assets/images/avatars/avatar.png';
											echo '<img alt="avatar" class="img-fluid m-b-20" src="'.$avatar.'">';
											?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
											<input type="hidden" name="MAX_FILE_SIZE" value="500000" />
                                            <input type="file" id="file-input" name="file-input" id="validatedCustomFile" class="custom-file-input" required />
											<label class="custom-file-label" for="validatedCustomFile">Выбрать фото...</label>
                                        </div>
										<?php
										if ($message2 != "")
										echo '<div class="alert alert-warning" role="alert">
                                        '.$message2.'
                                    	</div>';
										?>
                                        <div class="col-lg-12">
                                            <input type="submit" name="sub_avatar" class="btn btn-info btn-block mt-3" value="Изменить" />
                                        </div>
                                    </div>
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
