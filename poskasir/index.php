<?php 
@ob_start();
session_start();

if (!empty($_SESSION['admin'])) {
    require 'config.php';
    include $view;
    $lihat = new view($config);
    $toko = $lihat->toko();

    // Template admin
    include 'admin/template/header.php';
    include 'admin/template/sidebar.php';

    if (!empty($_GET['page'])) {
        $page = $_GET['page'] ?? '';
        $act = $_GET['act'] ?? '';

        if ($page == 'pengguna') {
            // Manajemen pengguna (kasir/admin)
            if ($act == 'tambah') {
                include 'admin/module/user/tambah_pengguna.php';
            } elseif ($act == 'edit') {
                include 'admin/module/user/edit_pengguna.php';
			} elseif ($act == 'edit_password') {
        		include 'admin/module/user/edit_password.php';
            } else {
                include 'admin/module/user/manage.php';
            }
        } else {
            // Modul lain (termasuk profil admin = page=user)
            include 'admin/module/' . $page . '/index.php';
        }
    } else {
        include 'admin/template/home.php';
    }

    include 'admin/template/footer.php';
// End admin session
} else {
    echo '<script>window.location="login.php";</script>';
    exit;
}
?>
