<?php
session_start();
require 'config.php'; // menggunakan $config (bukan $conn)

$err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];

    $query = $config->prepare("SELECT * FROM login WHERE user = ?");
    $query->execute([$username]);
    $data = $query->fetch();

    if ($data) {
        if ($data['level'] === 'kasir') {
            echo "<script>
                alert('Akses ditolak! Kasir tidak dapat mereset password. Silakan hubungi Admin.');
                window.location.href='login.php';
            </script>";
            exit;
        }

        if (empty($data['pertanyaan']) || empty($data['jawaban'])) {
            $err = "❌ Akun ini belum memiliki pertanyaan keamanan.";
        } else {
            $_SESSION['reset_user'] = $data['user'];
            $_SESSION['reset_question'] = $data['pertanyaan'];
            header("Location: verifikasi_jawaban.php");
            exit;
        }
    } else {
        $err = "❌ Username tidak ditemukan.";
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password - Toko Lestari Basmallah</title>
    <link href="../poskasir/sb-admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="../poskasir/sb-admin/css/sb-admin-2.min.css" rel="stylesheet"> <!-- disesuaikan path-nya -->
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
                            <h4 class="text-center mb-3"><i class="fas fa-unlock-alt"></i> Lupa Kata Sandi</h4>
                            <?php if($err): ?>
                                <div class="alert alert-danger"><?= $err ?></div>
                            <?php endif; ?>
                            <form method="POST">
                                <div class="form-group">
                                    <label>Masukkan Username Anda</label>
                                    <input type="text" name="username" class="form-control" required autofocus>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Lanjut</button>
                            </form>
                            <div class="text-center mt-3">
                                <a href="login.php">🔙 Kembali ke Login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
