<?php
session_start();
require 'config.php';

if (!isset($_SESSION['verified_user'])) {
    header("Location: forgot_password.php");
    exit;
}

$username = $_SESSION['verified_user'];

// Ambil data user dari database
$stmt = $config->prepare("SELECT * FROM login WHERE user = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

// Jika bukan admin, redirect dengan alert
if ($user['level'] !== 'admin') {
    echo "<script>alert('Hanya admin yang dapat mereset password. Silakan hubungi admin.'); window.location.href='login.php';</script>";
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newpass = $_POST['password'];
    $confirmpass = $_POST['confirm_password'];

    if ($newpass !== $confirmpass) {
        $error = "❌ Password dan konfirmasi tidak cocok.";
    } else {
        $hashed = password_hash($newpass, PASSWORD_DEFAULT);
        $update = $config->prepare("UPDATE login SET pass = ? WHERE user = ?");
        $update->execute([$hashed, $username]);

        $success = "✅ Password berhasil direset. Silakan login kembali.";
        session_destroy();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - Toko Lestari Basmallah</title>
    <link href="../poskasir/sb-admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../poskasir/sb-admin/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

</head>
<body class="bg-gradient-primary">
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="p-4 text-center">
                        <img src="../poskasir/assets/img/pp.png" alt="Logo Toko" style="max-width: 120px; margin-bottom: 10px;">
                        <h5 class="text-gray-800"><b>TOKO LESTARI BASMALLAH</b></h5>
                        <p class="text-muted small mb-2">Pulau Penyengat</p>
                    </div>
                    <div class="px-4 pb-4">
                        <h4 class="text-center mb-3"><i class="fas fa-key"></i> Reset Password Admin</h4>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= $success ?></div>
                            <div class="text-center mt-3">
                                <a href="login.php" class="btn btn-success btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
                            </div>
                        <?php else: ?>
                       <form method="POST">
                            <div class="form-group position-relative">
                                <label>Password Baru</label>
                                <input type="password" name="password" id="password-baru" class="form-control" required>
                                <span toggle="#password-baru" class="fa fa-eye toggle-password" style="position:absolute; top:38px; right:10px; cursor:pointer;"></span>
                            </div>

                            <div class="form-group position-relative">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="confirm_password" id="password-konfirmasi" class="form-control" required>
                                <span toggle="#password-konfirmasi" class="fa fa-eye toggle-password" style="position:absolute; top:38px; right:10px; cursor:pointer;"></span>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(function(toggle) {
        toggle.addEventListener('click', function () {
            const input = document.querySelector(this.getAttribute('toggle'));
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    });
});
</script>

</body>
</html>
