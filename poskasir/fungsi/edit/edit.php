
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!empty($_SESSION['admin'])) {
    require '../../config.php';

    // Edit pengguna (manajemen pengguna)
    if (!empty($_GET['pengguna']) && $_GET['pengguna'] == 'edit') {
        $id_login = $_POST['id_login'];
        $id_member = $_POST['id_member'];
        $nama = htmlentities($_POST['nama']);
        $user = htmlentities($_POST['user']);
        $email = htmlentities($_POST['email']);
        $telp = htmlentities($_POST['telepon']);
        $alamat = htmlentities($_POST['alamat']);
        $level = htmlentities($_POST['level']);

        $sql1 = "UPDATE member SET nm_member=?, email=?, telepon=?, alamat_member=? WHERE id_member=?";
        $stmt1 = $config->prepare($sql1);
        $stmt1->execute([$nama, $email, $telp, $alamat, $id_member]);

        $sql2 = "UPDATE login SET user=?, level=? WHERE id_login=?";
        $stmt2 = $config->prepare($sql2);
        $stmt2->execute([$user, $level, $id_login]);

        echo '<script>window.location="../../index.php?page=pengguna&success=edit"</script>';
    }

    // Ganti password (manajemen pengguna)
    if (!empty($_GET['pengguna']) && $_GET['pengguna'] == 'password') {
        $id_login = $_POST['id_login'];
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Ambil level user (admin atau kasir)
        $stmt = $config->prepare("SELECT level FROM login WHERE id_login = ?");
        $stmt->execute([$id_login]);
        $user = $stmt->fetch();

        if (!$user) {
            echo "<script>alert('Pengguna tidak ditemukan!'); window.location='../../index.php?page=pengguna';</script>";
            exit;
        }

        if ($user['level'] == 'admin') {
            // Jika admin, kita anggap verifikasi jawaban sudah dilakukan di client (dengan disabled tombol jika salah)
            $sql = "UPDATE login SET pass = ? WHERE id_login = ?";
            $stmt = $config->prepare($sql);
            $stmt->execute([$pass, $id_login]);
            echo "<script>window.location='../../index.php?page=pengguna&success=password';</script>";
        } else if ($user['level'] == 'kasir') {
            // Jika kasir, langsung simpan password
            $sql = "UPDATE login SET pass = ? WHERE id_login = ?";
            $stmt = $config->prepare($sql);
            $stmt->execute([$pass, $id_login]);
            echo "<script>window.location='../../index.php?page=pengguna&success=password';</script>";
        } else {
            echo "<script>alert('Level tidak dikenali.'); window.location='../../index.php?page=pengguna';</script>";
        }
    }


    // Ganti foto pengguna
    if (!empty($_GET['gambar']) && $_GET['gambar'] == 'user') {
        $id = $_POST['id'];
        $foto_lama = $_POST['foto2'];

        if ($_FILES['foto']['name'] != '') {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $nama_file = 'user-' . time() . '.' . $ext;
            $path = '../../assets/img/user/' . $nama_file;

            if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                move_uploaded_file($_FILES['foto']['tmp_name'], $path);

                if ($foto_lama != '' && file_exists("../../assets/img/user/$foto_lama")) {
                    unlink("../../assets/img/user/$foto_lama");
                }

                $sql = "UPDATE member SET gambar=? WHERE id_member=?";
                $stmt = $config->prepare($sql);
                $stmt->execute([$nama_file, $id]);
            }
        }

        echo '<script>window.location="../../index.php?page=user&success"</script>';
    }

    // Ubah data profil dari halaman user
    if (!empty($_GET['user']) && $_GET['user'] == 'edit') {
        $id = $_POST['id'];
        $nama = htmlentities($_POST['nama']);
        $email = htmlentities($_POST['email']);
        $tlp = htmlentities($_POST['tlp']);
        $nik = htmlentities($_POST['nik']);
        $alamat = htmlentities($_POST['alamat']);

        $sql = "UPDATE member SET nm_member=?, email=?, telepon=?, NIK=?, alamat_member=? WHERE id_member=?";
        $stmt = $config->prepare($sql);
        $stmt->execute([$nama, $email, $tlp, $nik, $alamat, $id]);

        echo '<script>window.location="../../index.php?page=user&success"</script>';
    }

    // Ganti password dari halaman profil user
    if (!empty($_GET['pass']) && $_GET['pass'] == 'ganti-pas') {
        $id_member = $_POST['id'];
        $password = password_hash($_POST['pass'], PASSWORD_DEFAULT);

        $sql = "UPDATE login SET pass=? WHERE id_member=?";
        $stmt = $config->prepare($sql);
        $stmt->execute([$password, $id_member]);

        echo '<script>window.location="../../index.php?page=user&success"</script>';
    }

    // Pengaturan toko + logo (admin only)
    if (!empty($_GET['pengaturan']) && $_GET['pengaturan'] == 'ubah') {
    $nama = $_POST['namatoko'];
    $alamat = $_POST['alamat'];
    $tlp = $_POST['kontak'];
    $pemilik = $_POST['pemilik'];

    $logo_lama = $_POST['logo_lama'];
    $logo = $logo_lama;

    if (!empty($_FILES['logo']['name'])) {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $logo = 'logo-' . time() . '.' . $ext;
        $path = '../../assets/img/logo/' . $logo;

        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
            move_uploaded_file($_FILES['logo']['tmp_name'], $path);
            // hapus logo lama jika ada
            if ($logo_lama != '' && file_exists('../../assets/img/logo/' . $logo_lama)) {
                unlink('../../assets/img/logo/' . $logo_lama);
            }
        }
    }

    $sql = "UPDATE toko SET nama_toko=?, alamat_toko=?, tlp=?, nama_pemilik=?, logo_toko=? WHERE id_toko='1'";
    $stmt = $config->prepare($sql);
    $stmt->execute([$nama, $alamat, $tlp, $pemilik, $logo]);

    echo "<script>window.location='../../index.php?page=pengaturan&success';</script>";
}



if (!empty($_GET['kategori']) && $_GET['kategori'] == 'edit') {
    $id = $_POST['id'];
    $nama = htmlentities($_POST['kategori']);

    $sql = "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?";
    $stmt = $config->prepare($sql);
    $stmt->execute([$nama, $id]);

    echo "<script>window.location='../../index.php?page=kategori&success=edit';</script>";
    exit;
}

if (!empty($_GET['barang']) && $_GET['barang'] == 'edit') {
    $id = htmlentities($_POST['id']);
    $barcode = htmlentities($_POST['barcode']);
    $id_kategori = htmlentities($_POST['kategori']);
    $nama = htmlentities($_POST['nama']);
    $merk = htmlentities($_POST['merk']);
    $beli = htmlentities($_POST['beli']);
    $jual = htmlentities($_POST['jual']);
    $satuan = htmlentities($_POST['satuan']);
    $stok = htmlentities($_POST['stok']);
    $tgl = htmlentities($_POST['tgl']);

    $data = [$barcode, $id_kategori, $nama, $merk, $beli, $jual, $satuan, $stok, $tgl, $id];

    $sql = "UPDATE barang SET 
                barcode = ?, 
                id_kategori = ?, 
                nama_barang = ?, 
                merk = ?, 
                harga_beli = ?, 
                harga_jual = ?, 
                satuan_barang = ?, 
                stok = ?, 
                tgl_input = ? 
            WHERE id_barang = ?";

    $row = $config->prepare($sql);
    $row->execute($data);

    echo "<script>window.location='../../index.php?page=barang&success=edit';</script>";
    exit;
}


if (!empty($_GET['stok']) && $_GET['stok'] == 'edit') {
    $id = htmlentities($_POST['id']);
    $tambah_stok = isset($_POST['restok']) ? (int)$_POST['restok'] : 0;

    // Ambil stok lama
    $query = $config->prepare("SELECT stok FROM barang WHERE id_barang = ?");
    $query->execute([$id]);
    $stok_lama = $query->fetchColumn();

    $stok_baru = (int)$stok_lama + $tambah_stok;

    $sql = "UPDATE barang SET stok = ? WHERE id_barang = ?";
    $stmt = $config->prepare($sql);
    $stmt->execute([$stok_baru, $id]);

    echo "<script>window.location='../../index.php?page=barang&success=stok';</script>";
    exit;
}


// Update jumlah barang di keranjang (jual)
if (!empty($_GET['jual']) && $_GET['jual'] == 'update_jumlah') {
    $id_penjualan = (int)$_POST['id_penjualan'];
    $id_barang = $_POST['id_barang'];
    $jumlah = (int)$_POST['jumlah'];

    // Ambil harga jual dari barang
    $barang = $config->prepare("SELECT harga_jual FROM barang WHERE id_barang = ?");
    $barang->execute([$id_barang]);
    $harga = $barang->fetchColumn();

    $total = $jumlah * $harga;

    $update = $config->prepare("UPDATE penjualan SET jumlah = ?, total = ? WHERE id_penjualan = ?");
    $update->execute([$jumlah, $total, $id_penjualan]);

    echo "<script>window.location='../../index.php?page=jual';</script>";
    exit;
}



if (!empty($_GET['cari_barang']) && $_GET['cari_barang'] == 'yes') {
    require '../../fungsi/view/view.php';
    $lihat = new view($config);

    $keyword = $_POST['keyword'] ?? '';
    $hasil = $lihat->barang_cari($keyword);

    $result = [];
    foreach ($hasil as $isi) {
        $result[] = [
            'barcode' => $isi['barcode'],
            'nama_barang' => $isi['nama_barang'],
            'merk' => $isi['merk'],
            'harga_jual' => $isi['harga_jual'],
            'stok' => $isi['stok']
        ];
    }

    echo json_encode($result);
    exit;
}






} else {
    echo '<script>window.location="../../login.php";</script>';
    exit;
}
