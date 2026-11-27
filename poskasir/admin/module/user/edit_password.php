<?php
require 'config.php';
$id = $_GET['id'];

$stmt = $config->prepare("SELECT * FROM login WHERE id_login = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password Pengguna</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .input-group-text { cursor: pointer; }
    </style>
</head>
<body>
<h4>Ganti Password Pengguna</h4>
<form method="POST" action="fungsi/edit/edit.php?pengguna=password" onsubmit="return cekPassword()">
    <input type="hidden" name="id_login" value="<?= $user['id_login'] ?>">
    <input type="hidden" name="level" id="level" value="<?= $user['level'] ?>">

    <div class="form-group">
        <label>Username</label>
        <input type="text" class="form-control" value="<?= $user['user'] ?>" disabled>
    </div>

    <?php if ($user['level'] == 'admin'): ?>
        <div class="form-group">
            <label>Pertanyaan Keamanan</label>
            <input type="text" class="form-control" value="<?= $user['pertanyaan'] ?>" disabled>
        </div>
        <div class="form-group">
            <label>Jawaban</label>
            <input type="text" id="jawaban" class="form-control" placeholder="Jawaban Pertanyaan" required oninput="cekJawaban('<?= $user['user'] ?>')">
            <small id="notif-jawaban" class="text-danger d-block mt-1"></small>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label>Password Baru</label>
        <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" required>
            <span class="input-group-text bg-white border" onclick="togglePassword('password', this)">
                <i class="fa fa-eye"></i>
            </span>
        </div>
    </div>

    <div class="form-group">
        <label>Konfirmasi Password</label>
        <div class="input-group">
            <input type="password" id="konfirmasi" class="form-control" required>
            <span class="input-group-text bg-white border" onclick="togglePassword('konfirmasi', this)">
                <i class="fa fa-eye"></i>
            </span>
        </div>
    </div>

    <button class="btn btn-primary" id="btn-simpan">Simpan Password</button>
    <a href="index.php?page=pengguna" class="btn btn-secondary">Batal</a>
</form>

<script>
function togglePassword(id, el) {
    const input = document.getElementById(id);
    const icon = el.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function cekPassword() {
    const pass = document.getElementById('password').value;
    const konfirmasi = document.getElementById('konfirmasi').value;
    if (pass !== konfirmasi) {
        alert('Password dan konfirmasi tidak cocok!');
        return false;
    }
    return true;
}

function cekJawaban(username) {
    const jawaban = document.getElementById('jawaban').value;
    const notif = document.getElementById('notif-jawaban');
    const btn = document.getElementById('btn-simpan');

    if (jawaban.trim() === '') {
        notif.innerText = '';
        btn.disabled = true;
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'fungsi/edit/cek_jawaban.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        if (this.responseText === 'valid') {
            notif.innerText = '';
            btn.disabled = false;
        } else {
            notif.innerText = 'Jawaban salah!';
            btn.disabled = true;
        }
    };
    xhr.send('user=' + encodeURIComponent(username) + '&jawaban=' + encodeURIComponent(jawaban));
}
</script>

<script>
    function cekJawaban(username) {
    const jawaban = document.getElementById('jawaban').value;
    const notif = document.getElementById('notif-jawaban');
    const btn = document.getElementById('btn-simpan');

    if (jawaban.trim() === '') {
        notif.innerText = '';
        btn.disabled = true;
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'fungsi/edit/cek_jawaban.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        const response = this.responseText.trim(); // <-- penting!
        if (response === 'valid') {
            notif.innerText = '';
            btn.disabled = false;
        } else {
            notif.innerText = 'Jawaban salah!';
            btn.disabled = true;
        }
    };
    xhr.send('user=' + encodeURIComponent(username) + '&jawaban=' + encodeURIComponent(jawaban));
}
</script>
</body>
</html>
