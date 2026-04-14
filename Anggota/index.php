<?php
include '../header.php';
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM anggota");
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h1><i class="fas fa-users"></i> Data Anggota</h1>
            <p>Selamat Datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong></p>
        </div>
        <a href="tambah.php" class="btn btn-tambah">
            <i class="fas fa-plus"></i> Tambah Anggota
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>Nama</th>
                <th>Telp</th>
                <th>Alamat</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
            <?php while($data = mysqli_fetch_array($query)): ?>
            <tr>
                <td><?= $data['nama'] ?></td>
                <td><?= $data['telp'] ?></td>
                <td><?= $data['alamat'] ?></td>
                <td style="text-align: center;">
                    <div class="actions" style="justify-content: center;">
                        <a href="edit.php?id=<?= $data['id_anggota'] ?>" class="btn btn-edit"><i class="fas fa-edit"></i> Edit</a>
                        <a href="hapus.php?id=<?= $data['id_anggota'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin menghapus anggota ini?')"><i class="fas fa-trash"></i> Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>
