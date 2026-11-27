
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!empty($_SESSION['admin'])) {
    require '../../config.php';

    // (1) Tambah pengguna
  if (!empty($_GET['pengguna']) && $_GET['pengguna'] == 'tambah') {
    $nama   = htmlentities($_POST['nama']);
    $user   = htmlentities($_POST['user']);
    $pass   = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    $email  = htmlentities($_POST['email']);
    $telp   = htmlentities($_POST['telepon']);
    $alamat = htmlentities($_POST['alamat']);
    $level  = htmlentities($_POST['level']);
    
    // Tambahan untuk pertanyaan keamanan (khusus admin)
    $pertanyaan = $_POST['pertanyaan'] ?? null;
    $jawaban    = $_POST['jawaban'] ?? null;

    // Cek username duplikat
    $cek_user = $config->prepare("SELECT * FROM login WHERE user = ?");
    $cek_user->execute([$user]);
    if ($cek_user->rowCount() > 0) {
        echo "<script>alert('Username sudah digunakan!');window.location='../../index.php?page=pengguna';</script>";
        exit;
    }

    // Insert ke member
    $sql1 = "INSERT INTO member (nm_member, email, telepon, alamat_member) VALUES (?, ?, ?, ?)";
    $stmt1 = $config->prepare($sql1);
    $stmt1->execute([$nama, $email, $telp, $alamat]);

    $id_member = $config->lastInsertId();

    // Insert ke login (tambahkan pertanyaan dan jawaban jika admin)
    $sql2 = "INSERT INTO login (user, pass, id_member, level, pertanyaan, jawaban) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt2 = $config->prepare($sql2);
    $stmt2->execute([$user, $pass, $id_member, $level, $pertanyaan, $jawaban]);

    echo "<script>window.location='../../index.php?page=pengguna&success=tambah';</script>";
}


    // (2) Tambah kategori
    if (!empty($_GET['kategori'])) {
        $nama = htmlentities($_POST['kategori']);
        $tgl = date("j F Y, G:i");
        $data = [$nama, $tgl];
        $sql = 'INSERT INTO kategori (nama_kategori, tgl_input) VALUES (?, ?)';
        $row = $config->prepare($sql);
        $row->execute($data);
        echo '<script>window.location="../../index.php?page=kategori&success=tambah-data"</script>';
    }

    // (3) Tambah barang
    if (!empty($_GET['barang'])) {
        $id = htmlentities($_POST['id']);
        $barcode = htmlentities($_POST['barcode']);
        $id_kategori = htmlentities($_POST['kategori']);
        $nama_barang = htmlentities($_POST['nama']);
        $merk = htmlentities($_POST['merk']);
        $harga_beli = htmlentities($_POST['beli']);
        $harga_jual = htmlentities($_POST['jual']);
        $satuan_barang = htmlentities($_POST['satuan']);
        $stok = htmlentities($_POST['stok']);
        $tgl_input = htmlentities($_POST['tgl']);

        $data = [$id, $barcode, $id_kategori, $nama_barang, $merk, $harga_beli, $harga_jual, $satuan_barang, $stok, $tgl_input];
        $sql = 'INSERT INTO barang (id_barang, barcode, id_kategori, nama_barang, merk, harga_beli, harga_jual, satuan_barang, stok, tgl_input) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $row = $config->prepare($sql);
        $row->execute($data);

        echo '<script>window.location="../../index.php?page=barang&success=tambah-data"</script>';
    }

    // (4) Tambah penjualan via barcode
    if (!empty($_GET['jual']) && $_GET['jual'] == 'barcode') {
        $barcode = trim($_POST['barcode']);
        $jumlah = isset($_POST['jumlah']) ? (int) $_POST['jumlah'] : 1;
        $id_kasir = $_POST['id_kasir'];

        $sql = "SELECT * FROM barang WHERE barcode = ?";
        $row = $config->prepare($sql);
        $row->execute([$barcode]);
        $barang = $row->fetch();

        if ($barang) {
            $id_barang = $barang['id_barang'];
            $harga = $barang['harga_jual'];

            if ($barang['stok'] < $jumlah) {
                echo "<script>alert('Stok barang tidak mencukupi!');window.location='../../index.php?page=jual';</script>";
                exit;
            }

            $cek = $config->prepare("SELECT * FROM penjualan WHERE id_barang = ? AND id_member = ?");
            $cek->execute([$id_barang, $id_kasir]);
            $data = $cek->fetch();

            if ($cek->rowCount() > 0) {
                $jumlah_baru = $data['jumlah'] + $jumlah;
                $total = $harga * $jumlah_baru;

                $update = $config->prepare("UPDATE penjualan SET jumlah = ?, total = ? WHERE id_barang = ? AND id_member = ?");
                $update->execute([$jumlah_baru, $total, $id_barang, $id_kasir]);
            } else {
                $sql = "INSERT INTO penjualan (id_barang, id_member, jumlah, total) VALUES (?, ?, ?, ?)";
                $row = $config->prepare($sql);
                $row->execute([$id_barang, $id_kasir, $jumlah, $harga * $jumlah]);
            }

            echo "<script>window.location='../../index.php?page=jual&success=tambah-data';</script>";
        } else {
            echo "<script>alert('Barcode tidak ditemukan!');window.location='../../index.php?page=jual';</script>";
        }
    }

    // (5) Proses bayar
    if (!empty($_GET['jual']) && $_GET['jual'] == 'proses_bayar') {
        header('Content-Type: application/json');

        $id_kasir = $_POST['id_kasir'];
        $metode = $_POST['metode'];
        $bayar = isset($_POST['bayar']) ? (int) $_POST['bayar'] : 0;
        $tanggal_input = date("d-m-Y H:i");
        $periode = date("m-Y");
        $total = (int) $_POST['total'];

        if ($metode === 'qris') {
            $bayar = $total;
            $kembali = 0;
        } else {
            $bayar = (int) $_POST['bayar'];
            $kembali = $bayar - $total;
            if ($bayar < $total) {
                die("Pembayaran kurang dari total belanja!");
            }
        }

        $kode_tanggal = date("ymd");
        $no_urut = rand(100, 999);
        $invoice = "INV/$kode_tanggal/$no_urut";

        $penjualan = $config->prepare("SELECT * FROM penjualan WHERE id_member = ?");
        $penjualan->execute([$id_kasir]);
        $data_penjualan = $penjualan->fetchAll();

        $total_bayar = 0;

        foreach ($data_penjualan as $data) {
            $id_barang = $data['id_barang'];
            $jumlah = $data['jumlah'];
            $total = $data['total'];
            $total_bayar += $total;

            $sql = "INSERT INTO nota (invoice, id_barang, id_member, jumlah, total, tanggal_input, periode, metode_pembayaran) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $config->prepare($sql);
            $stmt->execute([$invoice, $id_barang, $id_kasir, $jumlah, $total, $tanggal_input, $periode, $metode]);

            $update_stok = $config->prepare("UPDATE barang SET stok = stok - ? WHERE id_barang = ?");
            $update_stok->execute([$jumlah, $id_barang]);
        }

        $hapus = $config->prepare("DELETE FROM penjualan WHERE id_member = ?");
        $hapus->execute([$id_kasir]);

        $kasir = $_SESSION['admin']['nama'] ?? 'Kasir';

        echo json_encode([
            'success' => true,
            'invoice' => $invoice,
            'kasir' => $kasir,
            'bayar' => $bayar,
            'kembali' => $kembali
        ]);
        exit;
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
}
