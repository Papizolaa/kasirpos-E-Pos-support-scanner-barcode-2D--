<?php 
$id = $_SESSION['admin']['id_member'];
$hasil = $lihat->member_edit($id);
$success = isset($_GET['success']) ? $_GET['success'] : '';
$total_bayar = 0;
$hasil_penjualan = $lihat->penjualan();
foreach ($hasil_penjualan as $isi) {
    $total_bayar += $isi['total'];
}
?>


<h4>Keranjang Penjualan</h4>
<br>
<?php if ($success == 'tambah-data') { ?>
<div class="alert alert-success">
    <p>Barang berhasil ditambahkan ke keranjang!</p>
</div>
<?php } ?>

<?php if ($success == 'transaksi-selesai') { ?>
    <div class="alert alert-success">Transaksi berhasil disimpan!</div>
<?php } ?>
<?php if (isset($_GET['success']) && $_GET['success'] == 'hapus-keranjang') { ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Barang berhasil dihapus dari keranjang!
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php } ?>


<div class="row">
    <!-- SCAN BARCODE -->
    <div class="col-sm-4">
        <div class="card card-primary mb-3">
            <div class="card-header bg-gradient-success text-white">
                <h5><i class="fa fa-barcode"></i> Scan Barcode Barang</h5>
            </div>
            <div class="card-body">
                <form id="barcodeForm" action="fungsi/tambah/tambah.php?jual=barcode" method="POST">
					<input type="text" id="barcodeInput" name="barcode" class="form-control" placeholder="Scan Barcode..." autofocus required>
					<input type="number" id="jumlahInput" name="jumlah" class="form-control mt-2" placeholder="Jumlah Barang" min="1" value="1">
					<input type="hidden" name="id_kasir" value="<?= $_SESSION['admin']['id_member']; ?>">
					<button type="submit" class="btn btn-success btn-block mt-2">Tambah ke Keranjang</button>
				</form>

            </div>
        </div>
    </div>
	

	
    <!-- HASIL PENCARIAN -->
    <div class="col-sm-8">
        <div class="card card-primary mb-3">
            <div class="card-header bg-gradient-success text-white">
                <h5><i class="fa fa-list"></i> Hasil Pencarian</h5>
            </div>
            <div class="card-body">
				<form method="POST">
					<!-- <input type="text" id="cari" class="form-control" name="cari" placeholder="Ketik Nama Barang atau Kode..." /> -->
                    <input type="text" id="autocomplete-barang" class="form-control" name="cari" placeholder="Ketik Nama Barang atau Kode..." autocomplete="off"/>
                    <input type="hidden" id="barcode-terpilih">
                    <input type="hidden" id="jumlah-terpilih" value="1">

				</form>
				<br>
                <div class="table-responsive">
                    <div id="hasil_cari"></div>
                    <div id="tunggu"></div>
                </div>
            </div>
        </div>
    </div>
	
    <!-- KERANJANG -->
    <div class="col-sm-12">
        <div class="card card-primary">
            <div class="card-header bg-gradient-success text-white">
                <h5><i class="fa fa-shopping-cart"></i> Daftar Barang di Keranjang</h5>
            </div>
            <div class="card-body">
				<div class="table-responsive">
                    <table class="table table-bordered">
						<thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Kasir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
							<?php 
                            $total_bayar = 0; 
                            $no = 1; 
                            $hasil_penjualan = $lihat->penjualan();
                            foreach ($hasil_penjualan as $isi): 
                                $total_bayar += $isi['total'];
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $isi['nama_barang']; ?></td>
                                <td><?= $isi['jumlah']; ?></td>
                                <td>Rp.<?= number_format($isi['total']); ?>,-</td>
                                <td><?= $isi['nm_member']; ?></td>
                                <td>
									<form method="POST" action="fungsi/edit/edit.php?jual=update_jumlah" class="d-flex">
										<input type="number" name="jumlah" value="<?= $isi['jumlah']; ?>" class="form-control" min="1" style="width:70px;">
										<input type="hidden" name="id_penjualan" value="<?= $isi['id_penjualan']; ?>">
										<input type="hidden" name="id_barang" value="<?= $isi['id_barang']; ?>">
										<button type="submit" class="btn btn-warning btn-sm ml-2">Update</button> 
										<a href="fungsi/hapus/hapus.php?jual=jual&id=<?= $isi['id_penjualan']; ?>&brg=<?= $isi['id_barang']; ?>&jml=<?= $isi['jumlah']; ?>" class="btn btn-danger btn-sm ml-2">
                                        <i class="fa fa-trash"></i> Hapus
                                    </a>
									</form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
						
                    </table>
						<!-- Tombol Bayar -->
						<?php if ($total_bayar > 0): ?>
                            <button class="btn btn-success" data-toggle="modal" data-target="#modalBayar">
                                Bayar Sekarang
                            </button>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled title="Keranjang masih kosong">
                                Bayar Sekarang
                            </button>
                        <?php endif; ?>



						<div class="modal fade" id="modalBayar" tabindex="-1">
            <div class="modal-dialog">
                <form id="form-bayar" method="POST">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Pembayaran</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>

                        <div class="modal-body">
                            <p><strong>Total Belanja:</strong> Rp. <?= number_format($total_bayar); ?></p>
                            <input type="hidden" id="total-belanja" name="total" value="<?= $total_bayar; ?>">
                            <input type="hidden" name="id_kasir" value="<?= $_SESSION['admin']['id_member']; ?>">

                            <label>Metode Pembayaran:</label><br>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metode" id="cash" value="cash" checked>
                                <label class="form-check-label" for="cash">Cash</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metode" id="qris" value="qris">
                                <label class="form-check-label" for="qris">QRIS</label>
                            </div>

                            <div id="cashInput" class="mt-3">
                                <label>Jumlah Uang Diterima:</label>
                                <input type="number" id="inputBayar" name="bayar" class="form-control" min="<?= $total_bayar; ?>" required>
                                <small class="text-muted">Masukkan jumlah uang, lalu lihat kembalian di bawah.</small>
                                <p class="mt-2"><strong>Kembalian: <span id="kembalian">Rp. 0,-</span></p></strong>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" id="btnProsesBayar" class="btn btn-success" disabled>Proses Pembayaran</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>
</div>



<script>
document.addEventListener("DOMContentLoaded", function () {
    const inputCari = document.getElementById('autocomplete-barang');
    const hasilCari = document.getElementById('hasil_cari');
    const barcodeTerpilih = document.getElementById('barcode-terpilih');
    const jumlahTerpilih = document.getElementById('jumlah-terpilih');
    const idKasir = "<?= $_SESSION['admin']['id_member']; ?>";

    let daftar = [];
    let indexTerpilih = -1;

    inputCari.addEventListener('input', function () {
        const keyword = inputCari.value;

        if (keyword.length > 1) {
            fetch('fungsi/edit/edit.php?cari_barang=yes', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'keyword=' + encodeURIComponent(keyword)
            })
            .then(res => res.json())
            .then(data => {
                daftar = data;
                indexTerpilih = -1;
                hasilCari.innerHTML = data.map((item, i) => `
                    <div class="item-cari p-1" data-barcode="${item.barcode}" tabindex="${i}" style="cursor:pointer;">
                        <strong>${item.nama_barang}</strong> - ${item.merk}<br>
                        Harga: Rp. ${parseInt(item.harga_jual).toLocaleString()}, Stok: ${item.stok}
                    </div>
                `).join('');
            });
        } else {
            hasilCari.innerHTML = '';
            barcodeTerpilih.value = '';
        }
    });

    inputCari.addEventListener('keydown', function (e) {
        const items = hasilCari.querySelectorAll('.item-cari');

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (indexTerpilih < items.length - 1) {
                indexTerpilih++;
                updateSelection(items);
            }
        }

        if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (indexTerpilih > 0) {
                indexTerpilih--;
                updateSelection(items);
            }
        }

        if (e.key === 'Enter') {
            e.preventDefault();
            if (indexTerpilih >= 0 && daftar[indexTerpilih]) {
                barcodeTerpilih.value = daftar[indexTerpilih].barcode;
                tambahKeKeranjang();
            }
        }
    });

    hasilCari.addEventListener('click', function (e) {
        const div = e.target.closest('.item-cari');
        if (div) {
            barcodeTerpilih.value = div.dataset.barcode;
            tambahKeKeranjang();
        }
    });

    function updateSelection(items) {
        items.forEach(item => item.style.background = '');
        if (items[indexTerpilih]) {
            items[indexTerpilih].style.background = '#cce5ff';
            items[indexTerpilih].scrollIntoView({ block: 'nearest' });
        }
    }

    function tambahKeKeranjang() {
        fetch('fungsi/tambah/tambah.php?jual=barcode', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `barcode=${barcodeTerpilih.value}&jumlah=${jumlahTerpilih.value}&id_kasir=${idKasir}`
        }).then(() => {
            window.location.reload();
        });
    }
});
</script>


<script>
$(document).ready(function(){
    $("#cari").change(function(){
        $.ajax({
            type: "POST",
            url: "fungsi/edit/edit.php?cari_barang=yes",
            data: 'keyword=' + $(this).val(),
            beforeSend: function(){
                $("#hasil_cari").hide();
                $("#tunggu").html('<p style="color:green"><blink>tunggu sebentar</blink></p>');
            },
            success: function(html){
                $("#tunggu").html('');
                $("#hasil_cari").show();
                $("#hasil_cari").html(html);
            }
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const barcodeInput = document.getElementById('barcodeInput');
    const jumlahInput = document.getElementById('jumlahInput');
    const barcodeForm = document.getElementById('barcodeForm');

    barcodeInput.addEventListener('change', function() {
        const jumlah = parseInt(jumlahInput.value);

        // Jika jumlah 1, langsung submit tanpa tekan ENTER
        if (jumlah === 1 && barcodeInput.value.trim() !== '') {
            barcodeForm.submit();
        }
    });
});
</script>
<script>
$(document).ready(function() {
  $("#cari").on('input', function() {
    const keyword = $(this).val();
    if (keyword.length > 1) {
      $.ajax({
        type: "POST",
        url: "fungsi/edit/edit.php?cari_barang=yes",
        data: { keyword: keyword },
        beforeSend: function() {
          $("#hasil_cari").hide();
          $("#tunggu").html('<p style="color:green">Tunggu sebentar...</p>');
        },
        success: function(html) {
			$("#tunggu").html('');
			$("#hasil_cari").show();
          $("#hasil_cari").html(html);
        }
      });
    } else {
      $("#hasil_cari").html('');
    }
  });
});
</script>



<script>
document.addEventListener("DOMContentLoaded", function () {
    const metodeCash = document.getElementById('cash');
    const metodeQris = document.getElementById('qris');
    const cashInputDiv = document.getElementById('cashInput');
    const inputBayar = document.getElementById('inputBayar');
    const totalBelanja = parseInt(document.getElementById('total-belanja').value);
    const kembalianText = document.getElementById('kembalian');
    const btnProses = document.getElementById('btnProsesBayar');

    // Fungsi hitung kembalian
    function updateKembalian() {
        const bayar = parseInt(inputBayar.value || 0);
        const kembali = bayar - totalBelanja;
        kembalianText.textContent = kembali >= 0 ? `Rp. ${kembali.toLocaleString()},-` : 'Rp. 0,-';
        btnProses.disabled = bayar < totalBelanja || isNaN(bayar);
    }

    // Saat ganti input uang
    inputBayar.addEventListener('input', updateKembalian);

    // Saat ganti metode pembayaran
        metodeQris.addEventListener('change', () => {
        cashInputDiv.style.display = 'none';
        inputBayar.removeAttribute('required'); // Penting: tidak wajib isi saat QRIS
        btnProses.disabled = false;
    });

    metodeCash.addEventListener('change', () => {
        cashInputDiv.style.display = 'block';
        inputBayar.setAttribute('required', 'required'); // Wajib isi saat cash
        updateKembalian();
    });

});
</script>


<script>
document.getElementById('form-bayar').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);
  fetch('fungsi/tambah/tambah.php?jual=proses_bayar', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      const invoice = encodeURIComponent(data.invoice);
      const kasir = encodeURIComponent(data.kasir);
      const bayar = data.bayar;
      const kembali = data.kembali;
      const metode = document.querySelector('input[name="metode"]:checked').value;

      // Redirect ke halaman print.php langsung di tab ini
      window.location.href = `print.php?invoice=${invoice}&nm_member=${kasir}&bayar=${bayar}&kembali=${kembali}&metode=${metode}`;

    } else {
      alert('Gagal memproses pembayaran!');
    }
  })
  .catch(error => {
    alert('Terjadi kesalahan saat mengirim data!');
    console.error(error);
  });
});
</script>
