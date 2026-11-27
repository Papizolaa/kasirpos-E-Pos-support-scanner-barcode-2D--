        <h4>Data Barang</h4>
        <br />
        <?php if(isset($_GET['success-stok'])){?>
        <div class="alert alert-success">
            <p>Tambah Stok Berhasil !</p>
        </div>
        <?php }?>
        <?php if(isset($_GET['success'])){?>
        <div class="alert alert-success">
            <p>Tambah Data Berhasil !</p>
        </div>
        <?php }?>
        <?php if(isset($_GET['remove'])){?>
        <div class="alert alert-danger">
            <p>Hapus Data Berhasil !</p>
        </div>
        <?php }?>

        <?php 
			$sql=" select * from barang where stok <= 50";
			$row = $config -> prepare($sql);
			$row -> execute();
			$r = $row -> rowCount();
			if($r > 0){
				echo "
				<div class='alert alert-warning'>
					<span class='glyphicon glyphicon-info-sign'></span> Ada <span style='color:red'>$r</span> barang yang Stok tersisa sudah kurang dari 50 items. silahkan pesan lagi !!
					<span class='pull-right'><a href='index.php?page=barang&stok=yes'>Cek Barang <i class='fa fa-angle-double-right'></i></a></span>
				</div>
				"; 
			}
		?>
        <!-- Trigger the modal with a button -->
        <?php if ($_SESSION['admin']['level'] == 'admin'): ?>
        <button type="button" class="btn btn-primary btn-md mr-2" data-toggle="modal" data-target="#myModal">
            <i class="fa fa-plus"></i> Tambah Data</button>
        <a href="index.php?page=barang&stok=yes" class="btn btn-warning btn-md mr-2">
            <i class="fa fa-list"></i> Sortir Stok Kurang</a>
        <?php endif; ?>
        <a href="index.php?page=barang" class="btn btn-success btn-md">
            <i class="fa fa-refresh"></i> Refresh Data</a>
        <div class="clearfix"></div>
        <br />
        <!-- view barang -->
        <div class="card card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm" id="example1">
                    <thead>
                        <tr style="background:#DFF0D8;color:#333;">
                            <th>No.</th>
                            <th>ID Barang</th>
                            <th>Barcode</th>
                            <th>Kategori</th>
                            <th>Nama Barang</th>
                            <th>Merek</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Satuan</th>
                            <?php if ($_SESSION['admin']['level'] == 'admin'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stok_param = isset($_GET['stok']) ? $_GET['stok'] : '';

                        $totalBeli = 0;
                        $totalJual = 0;
                        $totalStok = 0;

                        if($stok_param == 'yes') {
                            $hasil = $lihat->barang_stok();
                        } else {
                            $hasil = $lihat->barang();
                        }

                        $no = 1;
                        foreach ($hasil as $isi) {
                            echo "<tr>";
                            echo "<td>{$no}</td>";
                            echo "<td>{$isi['id_barang']}</td>";
                            echo "<td>{$isi['barcode']}</td>";
                            echo "<td>{$isi['nama_kategori']}</td>";
                            echo "<td>{$isi['nama_barang']}</td>";
                            echo "<td>{$isi['merk']}</td>";
                            echo "<td>";
                            if ((int)$isi['stok'] == 0) {
                                echo '<button class="btn btn-danger"> Habis</button>';
                            } else {
                                echo $isi['stok'];
                            }
                            echo "</td>";

                            echo "<td>Rp." . number_format((int)$isi['harga_beli']) . ",-</td>";
                            echo "<td>Rp." . number_format((int)$isi['harga_jual']) . ",-</td>";
                            echo "<td>{$isi['satuan_barang']}</td>";

                            if ($_SESSION['admin']['level'] == 'admin') {
                                echo "<td>";
                                if ((int)$isi['stok'] <= 50) {
                                    echo '<form method="POST" action="fungsi/edit/edit.php?stok=edit" class="mb-1">';
                                    echo '<div class="input-group">';
                                    echo '<input type="number" name="restok" class="form-control form-control-sm" placeholder="Stok" min="1" required>';
                                    echo '<input type="hidden" name="id" value="' . $isi['id_barang'] . '">';
                                    echo '<div class="input-group-append">';
                                    echo '<button class="btn btn-primary btn-sm" type="submit">Restok</button>';
                                    echo '</div>';
                                    echo '</div>';
                                    echo '</form>';

                                    echo '<a href="fungsi/hapus/hapus.php?barang=hapus&id=' . $isi['id_barang'] . '" onclick="return confirm(\'Hapus Data barang ?\')">';
                                    echo '<button class="btn btn-danger btn-sm">Hapus</button></a>';

                                } else {
                                    echo '<a href="index.php?page=barang/details&barang=' . $isi['id_barang'] . '"><button class="btn btn-primary btn-xs">Details</button></a> ';
                                    echo '<a href="index.php?page=barang/edit&barang=' . $isi['id_barang'] . '"><button class="btn btn-warning btn-xs">Edit</button></a> ';
                                    echo '<a href="fungsi/hapus/hapus.php?barang=hapus&id=' . $isi['id_barang'] . '" onclick="return confirm(\'Hapus Data barang ?\')"><button class="btn btn-danger btn-xs">Hapus</button></a>';
                                }
                                echo "</td>";
                            }

                            $totalBeli += (int)$isi['harga_beli'] * (int)$isi['stok'];
                            $totalJual += $isi['harga_jual'] * $isi['stok'];
                            $totalStok += $isi['stok'];
                            $no++;
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6">Total </th>
                            <th><?php echo $totalStok;?></th>
                            <th>Rp.<?php echo number_format($totalBeli);?>,-</th>
                            <th>Rp.<?php echo number_format($totalJual);?>,-</th>
                            <th colspan="2" style="background:#ddd"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <!-- end view barang -->

        <!-- tambah barang MODALS-->
        <?php if ($_SESSION['admin']['level'] == 'admin'): ?>
        <div id="myModal" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content" style=" border-radius:0px;">
                    <div class="modal-header" style="background:#285c64;color:#fff;">
                        <h5 class="modal-title"><i class="fa fa-plus"></i> Tambah Barang</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="fungsi/tambah/tambah.php?barang=tambah" method="POST">
                        <div class="modal-body">
                            <table class="table table-striped bordered">
                                <?php $format = $lihat -> barang_id(); ?>
                                <tr>
                                    <td>ID Barang</td>
                                    <td><input type="text" readonly="readonly" required value="<?php echo $format;?>" class="form-control" name="id"></td>
                                </tr>
                                <tr>
                                    <td>Barcode</td>
                                    <td><input type="text" placeholder="Scan barcode di sini" class="form-control" name="barcode" required></td>
                                </tr>
                                <tr>
                                    <td>Kategori</td>
                                    <td>
                                        <select name="kategori" class="form-control" required>
                                            <option value="#">Pilih Kategori</option>
                                            <?php  $kat = $lihat -> kategori(); foreach($kat as $isi){ ?>
                                            <option value="<?php echo $isi['id_kategori'];?>"> <?php echo $isi['nama_kategori'];?></option>
                                            <?php }?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nama Barang</td>
                                    <td><input type="text" placeholder="Nama Barang" required class="form-control" name="nama"></td>
                                </tr>
                                <tr>
                                    <td>Merek</td>
                                    <td><input type="text" placeholder="Merek" required class="form-control" name="merk"></td>
                                </tr>
                                <tr>
                                    <td>Harga Beli</td>
                                    <td><input type="number" placeholder="Harga beli" required class="form-control" name="beli"></td>
                                </tr>
                                <tr>
                                    <td>Harga Jual</td>
                                    <td><input type="number" placeholder="Harga Jual" required class="form-control" name="jual"></td>
                                </tr>
                                <tr>
                                    <td>Satuan Barang</td>
                                    <td>
                                        <select name="satuan" class="form-control" required>
                                            <option value="#">Pilih Satuan</option>
                                            <option value="Perbibit">Perbibit</option>
                                            <option value="PCS">PCS</option>
                                            <option value="KG">KG</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Stok</td>
                                    <td><input type="number" required Placeholder="Stok" class="form-control" name="stok"></td>
                                </tr>
                                <tr>
                                    <td>Tanggal Input</td>
                                    <td><input type="text" required readonly="readonly" class="form-control" value="<?php echo  date("j F Y, G:i");?>" name="tgl"></td>
                                </tr>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Data</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
