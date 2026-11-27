<?php
session_start();
if (!empty($_SESSION['admin'])) {
    require '../../config.php';

    // Hapus kategori
    if (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
        $id = $_GET['id'];
        $sql = 'DELETE FROM kategori WHERE id_kategori = ?';
        $row = $config->prepare($sql);
        $row->execute([$id]);
        echo '<script>window.location="../../index.php?page=kategori&remove=hapus-data"</script>';
        exit;
    }

    // Hapus barang
    if (isset($_GET['barang']) && !empty($_GET['barang'])) {
        $id = $_GET['id'];
        $sql = 'DELETE FROM barang WHERE id_barang = ?';
        $row = $config->prepare($sql);
        $row->execute([$id]);
        echo '<script>window.location="../../index.php?page=barang&remove=hapus-data"</script>';
        exit;
    }

    // Hapus item dari keranjang penjualan
    if (isset($_GET['jual']) && $_GET['jual'] == 'jual') {
        $id_penjualan = $_GET['id'] ?? null;
        $id_barang = $_GET['brg'] ?? null;
        $jumlah = $_GET['jml'] ?? 0;

        if ($id_penjualan && $id_barang) {
            // Update stok kembali
            $stok_lama = $config->prepare("SELECT stok FROM barang WHERE id_barang = ?");
            $stok_lama->execute([$id_barang]);
            $stok = $stok_lama->fetchColumn() + $jumlah;

            $update_stok = $config->prepare("UPDATE barang SET stok = ? WHERE id_barang = ?");
            $update_stok->execute([$stok, $id_barang]);

            $hapus = $config->prepare("DELETE FROM penjualan WHERE id_penjualan = ?");
            $hapus->execute([$id_penjualan]);
        }

       echo '<script>window.location="../../index.php?page=jual&success=hapus-keranjang"</script>';
        exit;
    }

    // Hapus seluruh penjualan
    if (isset($_GET['penjualan']) && $_GET['penjualan'] == 'yes') {
        $sql = 'DELETE FROM penjualan';
        $row = $config->prepare($sql);
        $row->execute();
        echo '<script>window.location="../../index.php?page=jual"</script>';
        exit;
    }

    // Hapus semua laporan
    if (isset($_GET['laporan']) && $_GET['laporan'] == 'yes') {
        $sql = 'DELETE FROM nota';
        $row = $config->prepare($sql);
        $row->execute();
        echo '<script>window.location="../../index.php?page=laporan&remove=hapus"</script>';
        exit;
    }

    // Hapus pengguna
    if (isset($_GET['pengguna']) && $_GET['pengguna'] == 'hapus') {
        $id_login = $_GET['id'];
        $sql = "DELETE FROM login WHERE id_login = ?";
        $stmt = $config->prepare($sql);
        $stmt->execute([$id_login]);

        echo '<script>window.location="../../index.php?page=pengguna&success=hapus"</script>';
        exit;
    }

} else {
    echo '<script>window.location="../../login.php";</script>';
    exit;
}
