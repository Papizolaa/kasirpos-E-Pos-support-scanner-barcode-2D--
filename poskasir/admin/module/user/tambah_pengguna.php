<h4>Tambah Pengguna</h4>
<form action="fungsi/tambah/tambah.php?pengguna=tambah" method="POST">
    <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Username</label>
        <input type="text" name="user" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="pass" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Level</label>
        <select name="level" id="level" class="form-control" required>
            <option value="">-- Pilih Level --</option>
            <option value="admin">Admin</option>
            <option value="kasir">Kasir</option>
        </select>
    </div>

    <!-- Pertanyaan hanya untuk Admin -->
    <div id="pertanyaan-admin" style="display: none;">
        <div class="form-group">
            <label>Pertanyaan Keamanan</label>
            <input type="text" name="pertanyaan" class="form-control" value="Siapa nama ibu kandung Anda?" readonly>
        </div>
        <div class="form-group">
            <label>Jawaban</label>
            <input type="text" name="jawaban" class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="form-group">
        <label>No. HP</label>
        <input type="text" name="telepon" class="form-control">
    </div>
    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="index.php?page=pengguna" class="btn btn-secondary">Kembali</a>
</form>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const levelSelect = document.getElementById('level');
    const pertanyaanDiv = document.getElementById('pertanyaan-admin');

    levelSelect.addEventListener('change', function () {
        if (this.value === 'admin') {
            pertanyaanDiv.style.display = 'block';
        } else {
            pertanyaanDiv.style.display = 'none';
        }
    });
});
</script>
