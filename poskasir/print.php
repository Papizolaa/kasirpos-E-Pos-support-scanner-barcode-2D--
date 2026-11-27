<?php
@ob_start();
session_start();
require 'config.php';
require 'fungsi/view/view.php';

$lihat = new view($config);
$toko = $lihat->toko();

// Ambil parameter
$invoice = $_GET['invoice'] ?? '';
$kasir = $_SESSION['admin']['user'] ?? 'Kasir';
$bayar   = (int) ($_GET['bayar'] ?? 0);
$kembali = (int) ($_GET['kembali'] ?? 0);
$metode = $_GET['metode'] ?? 'cash'; 

// Cek apakah invoice valid
if ($invoice == '') {
    echo "<h3 style='color:red;text-align:center;margin-top:50px'>Transaksi tidak ditemukan (invoice kosong).</h3>";
    exit;
}

// Ambil data nota berdasarkan invoice
$query = $config->prepare("SELECT nota.*, barang.nama_barang FROM nota 
    JOIN barang ON nota.id_barang = barang.id_barang 
    WHERE nota.invoice = ?
    ORDER BY nota.id_nota ASC");
$query->execute([$invoice]);
$items = $query->fetchAll();

// Ambil waktu dari salah satu baris nota
$waktu = $items[0]['tanggal_input'] ?? '-';

if (count($items) === 0) {
    echo "<h3 style='color:red;text-align:center;margin-top:50px'>Data transaksi tidak ditemukan.</h3>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Cetak Struk</title>
  <style>
    body {
      width: 58mm;
      font-family: monospace;
      font-size: 11px;
      margin: 0;
      padding: 10px;
    }
    .center {
      text-align: center;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    td {
      padding: 2px 0;
    }
    .total {
      margin-top: 10px;
      font-weight: bold;
      text-align: right;
    }
    .footer {
      margin-top: 10px;
      text-align: center;
    }
    .divider {
      border-top: 1px dashed #000;
      margin: 5px 0 10px;
    }
    @media print {
      @page {
        size: auto;
        margin: 0;
      }
    }
    img.logo {
      width: 60px;
      height: 60px;
      margin-bottom: 5px;
    }
  </style>
</head>
<body>
  <div class="center">
    <img src="../poskasir/assets/img/pp.png" class="logo" alt="Logo"><br>
    <strong><?= $toko['nama_toko'] ?? 'Toko Anda' ?></strong><br>
    <?= $toko['alamat_toko'] ?? '-' ?><br>
    Tanggal: <?= $waktu ?><br>
    <?=$invoice ?><br>
    Kasir: <?= $kasir ?>
    <div class="divider"></div>
  </div>

  <table style="width:100%; font-size:14px;">
    <thead>
      <tr>
        <td><strong>Barang</strong></td>
        <td><strong>jml</strong></td>
        <td style="text-align:right"><strong>Total</strong></td>
      </tr>
    </thead>
    <tbody>
      <?php
      $grand = 0;
      foreach ($items as $row):
        $grand += $row['total'];
      ?>
      <tr>
        <td><?= $row['nama_barang'] ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td style="text-align:right">Rp.<?= number_format($row['total']) ?>,-</td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <br>
  <div class="divider"></div>

  <!-- Total & Pembayaran -->
  <?php $metodeLabel = ($metode === 'qris') ? 'QRIS' : 'Cash'; ?>
  <table style="width:100%; font-size:14px; margin-top: 10px;">
    <tr>
      <td>Total</td>
      <td style="text-align:right;">Rp.<?= number_format($grand) ?>,-</td>
    </tr>
    <tr>
      <td>Bayar (<?= $metodeLabel ?>)</td>
      <td style="text-align:right;">Rp.<?= number_format($bayar) ?>,-</td>
    </tr>
    <tr>
      <td>Kembali</td>
      <td style="text-align:right;">Rp.<?= number_format($kembali) ?>,-</td>
    </tr>
  </table>

  <br>
  <div class="footer" style="text-align:center; font-size:12px; margin-top: 20px;">
    <p>Terima Kasih Telah Berbelanja!<br>
    Barang yang sudah dibeli tidak dapat dikembalikan</p>
  </div>

  <script>
    window.onload = function() {
      window.print();
      setTimeout(() => {
        window.location.href = "index.php?page=jual&success=transaksi-selesai";
      }, 500);
    };
  </script>
</body>
</html>
