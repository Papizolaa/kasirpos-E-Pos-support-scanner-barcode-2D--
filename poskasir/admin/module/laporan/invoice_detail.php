<?php
session_start();
require('../../../config.php');
include '../../../fungsi/view/view.php';


$lihat = new view($config);
$invoice = $_POST['id'] ?? '';
$data = $lihat->nota_detail($invoice);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Invoice <?= $invoice; ?></title>
    <link rel="stylesheet" href="../sb-admin/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h4>Detail Invoice: <?= $invoice; ?></h4>
    <table class="table table-bordered">
        <thead class="bg-success text-white">
            <tr>
                <th>No</th>
                <th>ID Barang</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total = 0;
            foreach ($data as $d) {
                $subtotal = $d['jumlah'] * $d['harga_jual'];
                $total += $subtotal;
                echo "<tr>
                    <td>$no</td>
                    <td>{$d['id_barang']}</td>
                    <td>{$d['nama_barang']}</td>
                    <td>Rp." . number_format($d['harga_jual']) . "</td>
                    <td>{$d['jumlah']}</td>
                    <td>Rp." . number_format($subtotal) . "</td>
                </tr>";
                $no++;
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5"><strong>Total</strong></td>
                <td><strong>Rp.<?= number_format($total); ?></strong></td>
            </tr>
        </tfoot>
    </table>
    <a href="/kasirpos/poskasir/index.php?page=laporan" class="btn btn-secondary">Kembali</a>

</div>
</body>
</html>
