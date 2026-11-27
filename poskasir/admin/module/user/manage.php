<h4>Manajemen Pengguna</h4>
<a href="index.php?page=pengguna&act=tambah" class="btn btn-success mb-3">
    + Tambah Pengguna
</a>
<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Level</th>
            <th>Email</th>
            <th>No. HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $config->prepare("SELECT m.nm_member, m.email, m.telepon, m.alamat_member, l.* 
                                  FROM login l JOIN member m ON l.id_member = m.id_member");
        $stmt->execute();
        $no = 1;
        while ($row = $stmt->fetch()) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nm_member'] ?></td>
            <td><?= $row['user'] ?></td>
            <td><?= ucfirst($row['level']) ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['telepon'] ?></td>
            <td><?= $row['alamat_member'] ?></td>
            <td>
                <a href="index.php?page=pengguna&act=edit&id=<?= $row['id_login'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="index.php?page=pengguna&act=edit_password&id=<?= $row['id_login'] ?>" class="btn btn-secondary btn-sm">Ganti Password</a>
                <a href="fungsi/hapus/hapus.php?pengguna=hapus&id=<?= $row['id_login'] ?>" 
                class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus pengguna ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
