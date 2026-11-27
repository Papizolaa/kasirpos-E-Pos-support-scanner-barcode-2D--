
<?php 
echo realpath('../../../../fungsi/view.php');

$id = $_SESSION['admin']['id_member'];
$hasil_profil = $lihat->member_edit($id);
$toko = $lihat->toko();
?>
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon">
            <?php if (!empty($toko['logo_toko']) && file_exists("assets/img/logo/" . $toko['logo_toko'])): ?>
                <img src="assets/img/logo/<?php echo htmlspecialchars($toko['logo_toko']); ?>" style="height: 65px;">
            <?php else: ?>
                <i class="fas fa-cash-register"></i>
            <?php endif; ?>
        </div>
        <div class="sidebar-brand-text mx-3"><?php echo htmlspecialchars($toko['nama_toko']); ?></div>
    </a>

    <hr class="sidebar-divider my-0">
    <li class="nav-item active">
        <a class="nav-link" href="index.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Menu Utama</span></a>
    </li>
    <hr class="sidebar-divider">

    <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-database"></i>
            <span>Data Master</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="index.php?page=kategori">Kategori</a>
                <a class="collapse-item" href="index.php?page=barang">Barang</a>
            </div>
        </div>
    </li>

    <li class="nav-item active"><a class="nav-link" href="index.php?page=jual"><i class="fas fa-money-bill-wave"></i><span>Transaksi</span></a></li>
   <?php if ($_SESSION['admin']['level'] == 'admin'): ?>
        <li class="nav-item active"><a class="nav-link" href="index.php?page=laporan"><i class="fas fa fa-table"></i><span>Laporan Penjualan</span></a></li>
        <li class="nav-item active"><a class="nav-link" href="index.php?page=pengguna"><i class="fas fa fa-users"></i><span>Manajemen Pengguna</span></a></li>
        <li class="nav-item active"><a class="nav-link" href="index.php?page=pengaturan"><i class="fas fa-fw fa-cogs"></i><span>Pengaturan</span></a></li>
    <?php endif; ?>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
</ul>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
            <h5 class="d-lg-block d-none mt-2"><b><?php echo htmlspecialchars($toko['nama_toko']); ?>, <?php echo htmlspecialchars($toko['alamat_toko']); ?></b></h5>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <img class="img-profile rounded-circle" src="assets/img/user/<?php echo htmlspecialchars($hasil_profil['gambar']); ?>">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small ml-2"><?php echo htmlspecialchars($hasil_profil['nm_member']); ?></span>
                        <i class="fas fa-angle-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="index.php?page=user"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout</a>
                    </div>
                </li>
            </ul>
        </nav>
        <div class="container-fluid">
