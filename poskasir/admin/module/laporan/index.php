<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require 'fungsi/view/view.php';
$lihat = new view($config);

// Simpan session filter dari form agar tetap terbaca setelah reload
if (!empty($_POST['bln']) && !empty($_POST['thn'])) {
    $_SESSION['filter_bln'] = $_POST['bln'];
    $_SESSION['filter_thn'] = $_POST['thn'];
}
if (!empty($_POST['hari'])) {
    $_SESSION['filter_hari'] = $_POST['hari'];
}
if (!empty($_POST['tahun'])) {
    $_SESSION['filter_tahun'] = $_POST['tahun'];
}

$bulan_tes = array(
    '01' => "Januari", '02' => "Februari", '03' => "Maret", '04' => "April",
    '05' => "Mei", '06' => "Juni", '07' => "Juli", '08' => "Agustus",
    '09' => "September", '10' => "Oktober", '11' => "November", '12' => "Desember"
);
?>

<div class="row">
    <div class="col-md-12">
        <h4>Data Laporan Penjualan Berdasarkan Invoice</h4>

        <!-- FORM FILTER -->
        <form method="post" class="form-inline mb-2" action="index.php?page=laporan&cari=ok">
            <select name="bln" class="form-control mr-2" required>
                <option value="">Bulan</option>
                <?php
                $bln_arr = ['01','02','03','04','05','06','07','08','09','10','11','12'];
                foreach ($bln_arr as $bl) {
                    $selected = (isset($_SESSION['filter_bln']) && $_SESSION['filter_bln'] == $bl) ? 'selected' : '';
                    echo "<option value='$bl' $selected>$bulan_tes[$bl]</option>";
                }
                ?>
            </select>
            <select name="thn" class="form-control mr-2" required>
                <option value="">Tahun</option>
                <?php
                $now = date('Y');
                for ($i = 2020; $i <= $now; $i++) {
                    $selected = (isset($_SESSION['filter_thn']) && $_SESSION['filter_thn'] == $i) ? 'selected' : '';
                    echo "<option value='$i' $selected>$i</option>";
                }
                ?>
            </select>
            <button type="submit" class="btn btn-primary mr-2">Filter Bulanan</button>
        </form>

        <form method="post" class="form-inline mb-2" action="index.php?page=laporan&hari=cek">
            <input type="date" name="hari" value="<?= $_SESSION['filter_hari'] ?? date('Y-m-d'); ?>" class="form-control">
            <button type="submit" class="btn btn-primary mr-2">Filter Harian</button>
        </form>

        <form method="post" class="form-inline mb-3" action="index.php?page=laporan&tahun=cek">
            <select name="tahun" class="form-control mr-2" required>
                <option value="">Pilih Tahun</option>
                <?php
                for ($t = 2020; $t <= date('Y'); $t++) {
                    $selected = (isset($_SESSION['filter_tahun']) && $_SESSION['filter_tahun'] == $t) ? 'selected' : '';
                    echo "<option value='$t' $selected>$t</option>";
                }
                ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter Tahunan</button>
        </form>

        <!-- TOMBOL EXCEL -->
        <div class="mb-2">
            <?php if (!empty($_GET['cari']) && isset($_POST['bln'], $_POST['thn'])): ?>
                <a href="excel.php?cari=yes&bln=<?= $_POST['bln']; ?>&thn=<?= $_POST['thn']; ?>" class="btn btn-success">Download Bulanan</a>
                <!-- <a href="detail_excel.php?cari=yes&bln=<?= $_POST['bln']; ?>&thn=<?= $_POST['thn']; ?>" class="btn btn-warning">Download Detail bulanan</a> -->
            <?php elseif (!empty($_GET['hari']) && isset($_POST['hari'])): ?>
                <a href="excel.php?hari=cek&tgl=<?= $_POST['hari']; ?>" class="btn btn-success">Download Harian</a>
                <!-- <a href="detail_excel.php?hari=cek&tgl=<?= $_POST['hari']; ?>" class="btn btn-warning">Download Detail Harian</a> -->
            <?php elseif (!empty($_GET['tahun']) && isset($_POST['tahun'])): ?>
                <a href="excel.php?tahun=<?= $_POST['tahun']; ?>" class="btn btn-success">Download Tahunan</a>
                <!-- <a href="detail_excel.php?tahun=<?= $_POST['tahun']; ?>" class="btn btn-warning">Download Detail Tahunan</a> -->
                <?php endif; ?>
                <a href="index.php?page=laporan" class="btn btn-success btn-md">
                <i class="fa fa-refresh"></i> Refresh Data</a>
                <div class="clearfix"></div>
            </div>
            
        <!-- TABEL INVOICE -->
        <div class="card card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="example1">
                    <thead class="bg-success text-white">
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Kasir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hasil = [];
                        if (!empty($_GET['cari']) && isset($_SESSION['filter_bln'], $_SESSION['filter_thn'])) {
                            $periode = $_SESSION['filter_bln'] . '-' . $_SESSION['filter_thn'];
                            $hasil = $lihat->invoice_periode($periode);
                        } elseif (!empty($_GET['hari']) && isset($_SESSION['filter_hari'])) {
                            $hasil = $lihat->invoice_harian($_SESSION['filter_hari']);
                        } elseif (!empty($_GET['tahun']) && isset($_SESSION['filter_tahun'])) {
                            $hasil = $lihat->invoice_tahunan($_SESSION['filter_tahun']);
                        } else {
                            $hasil = $lihat->invoice_all();
                        }

                        $no = 1;
                        $total = 0;
                        foreach ($hasil as $isi) {
                            $total += $isi['total'];
                            echo "<tr>
                                <td>$no</td>
                                <td>{$isi['invoice']}</td>
                                <td>{$isi['tanggal_input']}</td>
                                <td>Rp." . number_format($isi['total']) . ",-</td>
                                <td>{$isi['nm_member']}</td>
                                <td><button class='btn btn-info btn-sm detail-invoice' data-id='{$isi['invoice']}'>Detail</button></td>
                            </tr>";
                            $no++;
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total</th>
                            <th colspan="3">Rp.<?= number_format($total); ?>,-</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="detailModalLabel">Detail Invoice</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="isiDetail">
        <!-- Data invoice detail dimuat lewat ajax -->
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('.detail-invoice').click(function() {
    var id = $(this).data('id');
    $.ajax({
      type: 'POST',
      url: 'admin/module/laporan/invoice_detail.php',
      data: {id: id},
      success: function(response) {
        $('#isiDetail').html(response);
        $('#modalDetail').modal('show');
      },
      error: function() {
        alert("Gagal memuat detail invoice.");
      }
    });
  });
});
</script>

