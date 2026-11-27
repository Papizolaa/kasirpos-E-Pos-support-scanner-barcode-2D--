<?php
@ob_start();
session_start();

if (empty($_SESSION['admin'])) {
    echo '<script>window.location="login.php";</script>';
    exit;
}

require 'config.php';
require 'fungsi/view/view.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$lihat = new view($config);
$toko = $lihat->toko();
$bulan_tes = [
    '01' => "Januari", '02' => "Februari", '03' => "Maret", '04' => "April",
    '05' => "Mei", '06' => "Juni", '07' => "Juli", '08' => "Agustus",
    '09' => "September", '10' => "Oktober", '11' => "November", '12' => "Desember"
];

if (!empty($_GET['cari'])) {
    $periode = $_GET['bln'] . '-' . $_GET['thn'];
    $invoice = $lihat->invoice_periode($periode);
    $detail = $lihat->periode_jual($periode);
    $judul = "Laporan Penjualan Bulan {$bulan_tes[$_GET['bln']]} {$_GET['thn']}";
    $laris = "Produk Terlaris {$bulan_tes[$_GET['bln']]} {$_GET['thn']}";
} elseif (!empty($_GET['hari'])) {
    $invoice = $lihat->invoice_harian($_GET['tgl']);
    $detail = $lihat->hari_jual($_GET['tgl']);
    $judul = "Laporan Penjualan Tanggal {$_GET['tgl']}";
    $laris = "Produk Terlaris {$_GET['tgl']}";
} elseif (!empty($_GET['tahun'])) {
    $invoice = $lihat->invoice_tahunan($_GET['tahun']);
    $detail = $lihat->tahun_jual($_GET['tahun']);
    $judul = "Laporan Penjualan Tahun {$_GET['tahun']}";
    $laris = "Produk Terlaris {$_GET['tahun']}";
} else {
    $invoice = $lihat->invoice_all();
    $detail = $lihat->jual();
    $judul = "Laporan Penjualan Semua Invoice";
    
}

$produkTerlapis = [];
$barangData = $lihat->barang();
foreach ($detail as $item) {
    $barang_id = $item['id_barang'];
    $jumlah = $item['jumlah'];
    $barangInfo = array_filter($barangData, fn($b) => $b['id_barang'] === $barang_id);
    $barangInfo = reset($barangInfo);
    $kategori = $barangInfo['nama_kategori'] ?? 'Tidak diketahui';
    $produk = $item['nama_barang'];
    $produkTerlapis[$kategori][$produk] = ($produkTerlapis[$kategori][$produk] ?? 0) + $jumlah;
}

$spreadsheet = new Spreadsheet();
$spreadsheet->getProperties()->setCreator('POS Kasir')->setTitle('Laporan Penjualan');

$sheet1 = $spreadsheet->setActiveSheetIndex(0);
$sheet1->setTitle('Invoice');
$logo = new Drawing();
$logo->setPath('../poskasir/assets/img/pp.png');
$logo->setHeight(80);
$logo->setCoordinates('B1');
$logo->setWorksheet($sheet1);
$sheet1->setCellValue('C1', $toko['nama_toko']);
$sheet1->setCellValue('C2', $toko['alamat_toko']);
$sheet1->getStyle('C1')->getFont()->setBold(true)->setSize(14);
$sheet1->getStyle('C2')->getFont()->setSize(12);
$sheet1->setCellValue('A5', $judul);
$sheet1->mergeCells('A5:E5');
$sheet1->getStyle('A5')->getFont()->setBold(true)->setSize(13);
$sheet1->fromArray(['No', 'Invoice', 'Tanggal', 'Total', 'Kasir'], null, 'A7');
$sheet1->getStyle('A7:E7')->applyFromArray([
    'font' => ['bold' => true],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'FFFF00']
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN
        ]
    ]
]);

$row = 8; $no = 1; $total = 0;
foreach ($invoice as $isi) {
    $sheet1->fromArray([$no++, $isi['invoice'], $isi['tanggal_input'], $isi['total'], $isi['nm_member']], null, "A$row");
    $total += $isi['total'];
    $row++;
}
$sheet1->mergeCells("A$row:C$row");
$sheet1->setCellValue("A$row", "Total");
$sheet1->setCellValue("D$row", $total);
$sheet1->getStyle("A$row:E$row")->applyFromArray([
    'font' => ['bold' => true],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'B6D7A8']
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ]
]);

foreach (range('A', 'E') as $col) {
    $sheet1->getColumnDimension($col)->setAutoSize(true);
}

// Tambahkan border pada data invoice
for ($r = 8; $r <= $row; $r++) {
    foreach (['A', 'B', 'C', 'D', 'E'] as $col) {
        $sheet1->getStyle("{$col}{$r}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ]
            ]
        ]);
    }
}


$sheet2 = $spreadsheet->createSheet();
$sheet2->setTitle('Detail Penjualan');
$logo = new Drawing();
$logo->setPath('../poskasir/assets/img/pp.png');
$logo->setHeight(80);
$logo->setCoordinates('B1');
$logo->setWorksheet($sheet2);
$sheet2->setCellValue('D1', $toko['nama_toko']);
$sheet2->setCellValue('D2', $toko['alamat_toko']);
$sheet2->mergeCells('D1:H1');
$sheet2->mergeCells('D2:H2');
$sheet2->getStyle('D1')->getFont()->setBold(true)->setSize(14);
$sheet2->getStyle('D2')->getFont()->setSize(12);
$sheet2->setCellValue('D4', $laris);
$sheet2->mergeCells('D4:H4');
$sheet2->getStyle('D4')->getFont()->setBold(true);
$sheet2->fromArray(['No', 'Invoice', 'ID Barang', 'Nama Barang', 'Jumlah', 'Harga Beli', 'Harga Jual', 'Total'], null, 'A6');
$sheet2->getStyle('A6:H6')->applyFromArray([
    'font' => ['bold' => true],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'FFFF00']
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ]
]);

$row = 7; $no = 1;
foreach ($detail as $isi) {
    $harga_jual = $isi['total'] / $isi['jumlah'];
    $sheet2->fromArray([
        $no++, $isi['invoice'], $isi['id_barang'], $isi['nama_barang'], 
        $isi['jumlah'], $isi['harga_beli'], round($harga_jual), $isi['total']
    ], null, "A$row");
    $row++;
}

$startCol = 'J';
$sheet2->setCellValue('J4', $laris);
$sheet2->setCellValue("{$startCol}6", "Kategori");
$sheet2->setCellValue("K6", "Produk");
$sheet2->setCellValue("L6", "Jumlah Terjual");
$sheet2->mergeCells('J4:L4');
$sheet2->getStyle('J4')->getFont()->setBold(true);
$sheet2->getStyle("J6:L6")->applyFromArray([
    'font' => ['bold' => true],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'FFFF00']
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ]
]);

$row = 7;
foreach ($produkTerlapis as $kategori => $produkList) {
    arsort($produkList);
    foreach (array_slice($produkList, 0, 5) as $produk => $jumlah) {
        $sheet2->fromArray([$kategori, $produk, $jumlah], null, "J{$row}");
        $row++;
    }
}

foreach (['A','B','C','D','E','F','G','H','J','K','L'] as $col) {
    $sheet2->getColumnDimension($col)->setAutoSize(true);
}

if (!empty($_GET['cari'])) {
    $filename = "laporan-penjualan-{$_GET['bln']}-{$_GET['thn']}.xlsx";
} elseif (!empty($_GET['hari'])) {
    $filename = "laporan-penjualan-{$_GET['tgl']}.xlsx";
} elseif (!empty($_GET['tahun'])) {
    $filename = "laporan-penjualan-{$_GET['tahun']}.xlsx";
} else {
    $filename = 'laporan-penjualan-' . date('Ymd') . '.xlsx';
}

if (ob_get_length()) ob_end_clean();

// Tambahkan border pada data detail penjualan
for ($r = 7; $r < $row; $r++) {
    foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'] as $col) {
        $sheet2->getStyle("{$col}{$r}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ]
            ]
        ]);
    }
}

// Border untuk bagian produk terlaris
for ($r2 = 7; $r2 < $row; $r2++) {
    foreach (['J', 'K', 'L'] as $col) {
        $sheet2->getStyle("{$col}{$r2}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ]
            ]
        ]);
    }
}


header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
