<?php
require '../../config.php';

// Tangani jika bukan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Akses ditolak.";
    exit;
}

// Validasi parameter
$user = isset($_POST['user']) ? trim($_POST['user']) : '';
$jawaban = isset($_POST['jawaban']) ? trim($_POST['jawaban']) : '';

if ($user === '' || $jawaban === '') {
    echo 'invalid';
    exit;
}

// Debug log (opsional untuk pengujian)
// echo "USER: $user<br>JAWABAN: $jawaban<br>";

// Periksa di database dengan insensitive case
$stmt = $config->prepare("SELECT * FROM login WHERE user = ? AND LOWER(jawaban) = LOWER(?)");
$stmt->execute([$user, $jawaban]);

if ($stmt->rowCount() > 0) {
    echo 'valid';
} else {
    echo 'invalid';
}
