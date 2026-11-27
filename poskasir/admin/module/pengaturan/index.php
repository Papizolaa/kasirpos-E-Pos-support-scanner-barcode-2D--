
<?php
echo realpath('../../../../fungsi/view.php');
$toko = $lihat->toko();

if ($_SESSION['admin']['level'] != 'admin') {
    echo '<script>alert("Hanya admin yang dapat mengakses pengaturan ini."); window.location="../../index.php";</script>';
    exit;
}
?>
<h4>Pengaturan Toko</h4>
<br>
<?php if(isset($_GET['success'])){?>
<div class="alert alert-success">
    <p>Ubah Data Berhasil !</p>
</div>
<?php }?>
<div class="card">
    <div class="card-body">
        <form method="post" action="fungsi/edit/edit.php?pengaturan=ubah" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Nama Toko</label>
                        <input class="form-control" name="namatoko" value="<?php echo htmlspecialchars($toko['nama_toko']); ?>"
                            placeholder="Nama Toko">
                    </div>
                    <div class="form-group">
                        <label for="">Alamat Toko</label>
                        <input class="form-control" name="alamat" value="<?php echo htmlspecialchars($toko['alamat_toko']); ?>"
                            placeholder="Alamat Toko">
                    </div>
                    <div class="form-group">
                        <label for="">Logo Toko (Opsional)</label><br>
                        <?php if (!empty($toko['logo'])): ?>
                            <img src="assets/img/logo/<?php echo htmlspecialchars($toko['logo']); ?>" alt="Logo" style="max-height: 100px;"><br><br>
                        <?php endif; ?>
                        <input type="file" name="logo" accept="image/*">
                        <input type="hidden" name="logo_lama" value="<?php echo isset($toko['logo']) ? htmlspecialchars($toko['logo']) : ''; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Kontak (Hp)</label>
                        <input class="form-control" name="kontak" value="<?php echo htmlspecialchars($toko['tlp']); ?>"
                            placeholder="Kontak (Hp)">
                    </div>
                    <div class="form-group">
                        <label for="">Nama Pemilik Toko</label>
                        <input class="form-control" name="pemilik" value="<?php echo htmlspecialchars($toko['nama_pemilik']); ?>"
                            placeholder="Nama Pemilik Toko">
                    </div>
                </div>
            </div>
            <button id="tombol-simpan" class="btn btn-primary"><i class="fas fa-edit"></i> Update Data</button>
        </form>
    </div>
</div>
