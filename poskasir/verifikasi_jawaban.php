<?php
session_start();
require 'config.php';

if (!isset($_SESSION['reset_user']) || !isset($_SESSION['reset_question'])) {
    header("Location: forgot_password.php");
    exit;
}
if (!isset($_SESSION['reset_user']) || !isset($_SESSION['reset_question'])) {
    echo "Session reset_user atau reset_question tidak terbaca.<br>";
    echo "reset_user: " . ($_SESSION['reset_user'] ?? 'N/A') . "<br>";
    echo "reset_question: " . ($_SESSION['reset_question'] ?? 'N/A');
    exit;
}


$username = $_SESSION['reset_user'];
$pertanyaan = $_SESSION['reset_question'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jawaban = $_POST['jawaban'];

    // Gunakan $config (PDO) dan kolom 'user' bukan 'username'
    $jawaban = trim($_POST['jawaban']);
    $stmt = $config->prepare("SELECT * FROM login WHERE user = ? AND LOWER(jawaban) = LOWER(?)");
    $stmt->execute([$username, $jawaban]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['verified_user'] = $username;
        header("Location: reset_password.php");
        exit;
    } else {
        $error = "❌ Jawaban salah. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Jawaban - Toko Lestari Basmallah</title>
    <link href="../poskasir/sb-admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../poskasir/sb-admin/css/sb-admin-2.min.css" rel="stylesheet">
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
                            <h4 class="text-center mb-3"><i class="fas fa-shield-alt"></i> Verifikasi Pertanyaan Keamanan</h4>
                            <?php if($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>
                            <form method="POST">
                                <div class="form-group">
                                    <label><strong><?= htmlspecialchars($pertanyaan) ?></strong></label>
                                    <input type="text" name="jawaban" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Verifikasi</button>
                            </form>
                            <div class="text-center mt-3">
                                <a href="forgot_password.php">🔙 Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
