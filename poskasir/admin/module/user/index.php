
<?php 
$id = $_SESSION['admin']['id_member'];
$hasil = $lihat->member_edit($id);
?>
<h4>Profil Admin</h4>
<br>
<?php if(isset($_GET['success'])){?>
<div class="alert alert-success">
	<p>Edit Data Berhasil !</p>
</div>
<?php }?>
<?php if(isset($_GET['remove'])){?>
<div class="alert alert-danger">
	<p>Hapus Data Berhasil !</p>
</div>
<?php }?>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="row">
	<div class="col-sm-4">
		<div class="card card-primary">
			<div class="card-header">
				<h5 class="mt-2"><i class="fa fa-user"></i> Foto Pengguna </h5>
			</div>
			<div class="card-body">
				<img src="assets/img/user/<?php echo $hasil['gambar'];?>" alt="#" class="img-fluid w-100" />
			</div>
			<div class="card-footer">
				<form method="POST" action="fungsi/edit/edit.php?gambar=user" enctype="multipart/form-data">
					<input type="file" accept="image/*" name="foto">
					<input type="hidden" value="<?php echo $hasil['gambar'];?>" name="foto2">
					<input type="hidden" name="id" value="<?php echo $hasil['id_member'];?>">
					<br><br>	
					<button type="submit" class="btn btn-primary btn-md" value="Tambah">
						<i class="fas fa-edit mr-1"></i>  Ganti Foto
					</button>
				</form>
			</div>
		</div>
	</div>
	<div class="col-sm-8">
		<div class="card card-primary">
			<div class="card-header">
				<h5 class="mt-2"><i class="fa fa-user"></i> Kelola Profil </h5>
			</div>
			<div class="card-body">
				<div class="box-content">
					<form class="form-horizontal" method="POST" action="fungsi/edit/edit.php?user=edit"
						enctype="multipart/form-data">
						<fieldset>
							<div class="control-group mb-3">
								<label class="control-label">Nama </label>
								<div class="input-group">
									<input type="text" class="form-control" name="nama"
										value="<?php echo $hasil['nm_member']; ?>" required />
								</div>
							</div>
							<div class="control-group mb-3">
								<label class="control-label">Email </label>
								<div class="input-group">
									<input type="email" class="form-control" name="email"
										value="<?php echo $hasil['email']; ?>" required />
								</div>
							</div>
							<div class="control-group mb-3">
								<label class="control-label">Telepon </label>
								<div class="input-group">
									<input type="text" class="form-control" name="tlp"
										value="<?php echo $hasil['telepon']; ?>" required />
								</div>
							</div>
							<div class="control-group mb-3">
								<label class="control-label">NIK (KTP)</label>
								<div class="input-group">
									<input type="text" class="form-control" name="nik"
										value="<?php echo $hasil['NIK']; ?>" required />
								</div>
							</div>
							<div class="control-group mb-3">
								<label class="control-label">Alamat </label>
								<div class="controls">
									<textarea name="alamat" rows="3" class="form-control"
										required><?php echo $hasil['alamat_member']; ?></textarea>
								</div>
							</div>
							<input type="hidden" name="id" value="<?php echo $hasil['id_member']; ?>">
							<button class="btn btn-primary" name="btn" value="Tambah">
								<i class="fas fa-edit"></i> Ubah Profil
							</button>
						</fieldset>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- <?php if ($_SESSION['admin']['level'] == 'admin'): ?>
	<div class="col-sm-4">
		<div class="card card-primary">
			<div class="card-header">
				<h5 class="mt-2"><i class="fa fa-lock"></i> Ganti Password</h5>
			</div>
			<div class="card-body">
				<div class="box-content">
					<form class="form-horizontal" method="POST" action="fungsi/edit/edit.php?pass=ganti-pas">
						<fieldset>
							<div class="control-group mb-3">
								<label class="control-label">Username </label>
								<div class="input-group">
									<input type="text" class="form-control" name="user"
										value="<?php echo $hasil['user'];?>" readonly />
								</div>
							</div>
							<div class="control-group mb-3">
								<label class="control-label">Password Baru</label>
								<div class="input-group">
									<input type="password" class="form-control" id="pass" name="pass" required />
									<div class="input-group-append">
										<span class="input-group-text bg-white border-left-0" onclick="togglePassword()" style="cursor:pointer;">
											<i class="fa fa-eye"></i>
										</span>
									</div>
								</div>
							</div>

							<input type="hidden" name="id" value="<?php echo $hasil['id_member'];?>" />
							<button type="submit" class="btn btn-primary" name="proses"><i class="fas fa-edit"></i> Ubah Password</button>
						</fieldset>
					</form>
				</div>
			</div>
			<?php endif; ?> -->
		</div>
	</div>
</div>

<script>
function togglePassword() {
	const pass = document.getElementById("pass");
	pass.type = pass.type === "password" ? "text" : "password";
}
</script>

<script>
function togglePassword() {
    const input = document.getElementById("pass");
    const icon = event.currentTarget.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
