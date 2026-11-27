<?php
@ob_start();
session_start();

if (isset($_POST['proses'])) {
	require 'config.php';

	$user = strip_tags($_POST['user']);
	$pass = strip_tags($_POST['pass']);
	$role = $_POST['role'] ?? '';

	$sql = 'SELECT member.*, login.user, login.pass, login.level 
	        FROM member 
	        INNER JOIN login ON member.id_member = login.id_member 
	        WHERE login.user = ?';
	$row = $config->prepare($sql);
	$row->execute([$user]);
	$jum = $row->rowCount();

	if ($jum > 0) {
		$hasil = $row->fetch();

		if (password_verify($pass, $hasil['pass'])) {
			if ($role !== $hasil['level']) {
				echo '<script>alert("Peran tidak cocok dengan akun ini!"); history.go(-1);</script>';
				exit;
			}

			$_SESSION['admin'] = $hasil;

			if ($hasil['level'] === 'admin') {
				echo '<script>alert("Login Sukses sebagai Admin"); window.location="index.php";</script>';
			} elseif ($hasil['level'] === 'kasir') {
				echo '<script>alert("Login Sukses sebagai Kasir"); window.location="index.php";</script>';
			}
		} else {
			echo '<script>alert("Password salah!"); history.go(-1);</script>';
		}
	} else {
		echo '<script>alert("Username tidak ditemukan!"); history.go(-1);</script>';
	}
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Login - Toko Lestari Basmallah</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="sb-admin/css/sb-admin-2.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


	<style>
		.field-icon {
    z-index: 2;
    color: #999;
}

	</style>
</head>

<body class="bg-gradient-success">
    <div class="container">
        <div class="row justify-content-center">
			<div class="col-md-5 mt-5">
				<div class="card o-hidden border-0 shadow-lg my-5">
					<div class="card-body p-0">
						<div class="p-4 text-center">
							<img src="../poskasir/assets/img/pp.png" alt="Logo Toko" style="max-width: 120px; margin-bottom: 10px;">
							<h5 class="text-gray-800"><b>TOKO LESTARI BASMALLAH</b></h5>
							<p class="text-muted small mb-0">Pulau Penyengat</p>
						</div>
						<div class="px-4">
							<div class="text-center">
								<h4 class="h5 text-gray-900 mb-3" style="margin-top: 0px;"><b>LOGIN</b></h4>
							</div>
							<form class="form-login" method="POST">
								<div class="form-group">
									<input type="text" class="form-control form-control-user" name="user" placeholder="Username" autofocus>
								</div>
								<div class="form-group position-relative">
									<input type="password" class="form-control form-control-user" name="pass" id="password" placeholder="Kata Sandi">
									<span toggle="#password" class="fa fa-eye field-icon toggle-password" style="position:absolute; top:50%; right:10px; transform:translateY(-50%); cursor:pointer;"></span>
								</div>

								<div class="form-group">
									<select class="form-control" name="role" required>
										<option value="">Pilih Peran</option>
										<option value="admin">Masuk sebagai Admin</option>
										<option value="kasir">Masuk sebagai Kasir</option>
									</select>
								</div>
								<button class="btn btn-primary btn-block" name="proses" type="submit">
									<i class=""></i> MASUK
								</button>
							</form>
							<hr>
							<div class="text-center mb-3">
								<a class="small" href="forgot_password.php">Lupa Kata Sandi?</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
    </div>

    <script src="sb-admin/vendor/jquery/jquery.min.js"></script>
    <script src="sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="sb-admin/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="sb-admin/js/sb-admin-2.min.js"></script>
	<script>
	document.addEventListener('DOMContentLoaded', function () {
		const toggle = document.querySelector('.toggle-password');
		const input = document.querySelector('#password');
	
		toggle.addEventListener('click', function () {
			const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
			input.setAttribute('type', type);
	
			// Ganti ikon jika ingin (eye ↔ eye-slash)
			this.classList.toggle('fa-eye');
			this.classList.toggle('fa-eye-slash');
		});
	});
	</script>
</body>

</html>
