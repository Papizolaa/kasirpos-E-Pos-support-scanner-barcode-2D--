<?php
require 'config.php';
$id = $_GET['id'];

// Ambil data login dan member terkait
$stmt = $config->prepare("SELECT l.*, m.nm_member, m.email, m.telepon, m.alamat_member FROM login l JOIN member m ON l.id_member = m.id_member WHERE l.id_login = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
?>

<h4>Edit Pengguna</h4>
<form method="POST" action="fungsi/edit/edit.php?pengguna=edit">
    <input type="hidden" name="id_login" value="<?= $data['id_login'] ?>">
    <input type="hidden" name="id_member" value="<?= $data['id_member'] ?>">

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required value="<?= $data['nm_member'] ?>">
    </div>

    <div class="form-group">
        <label>Username</label>
        <input type="text" name="user" class="form-control" required value="<?= $data['user'] ?>">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>">
    </div>

    <div class="form-group">
        <label>No. HP</label>
        <input type="text" name="telepon" class="form-control" value="<?= $data['telepon'] ?>">
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3"><?= $data['alamat_member'] ?></textarea>
    </div>

    <div class="form-group">
        <label>Level</label>
        <select name="level" id="level" class="form-control" required>
            <option value="admin" <?= $data['level'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="kasir" <?= $data['level'] == 'kasir' ? 'selected' : '' ?>>Kasir</option>
        </select>
    </div>

    <div id="pertanyaan-container" style="display: <?= $data['level'] == 'admin' ? 'block' : 'none' ?>;">
        <div class="form-group">
            <label>Pertanyaan Keamanan</label>
            <input type="text" name="pertanyaan" class="form-control" placeholder="Contoh: Siapa nama ibu kandungmu?" value="<?= $data['pertanyaan'] ?>">
        </div>
        <div class="form-group">
            <label>Jawaban</label>
            <input type="text" name="jawaban" class="form-control" value="<?= $data['jawaban'] ?>">
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="index.php?page=pengguna" class="btn btn-secondary">Batal</a>
</form>

<script>
document.getElementById('level').addEventListener('change', function () {
    const container = document.getElementById('pertanyaan-container');
    if (this.value === 'admin') {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
});
</script>
