<?php
include '../header.php';
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM buku");
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h1><i class="fas fa-book"></i> Data Buku</h1>
            <p>Selamat Datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong></p>
        </div>
        <a href="tambah.php" class="btn btn-tambah">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Stok</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
            <?php while ($data = mysqli_fetch_array($query)): ?>
                <tr>
                    <td><?= $data['judul'] ?></td>
                    <td><?= $data['penulis'] ?></td>
                    <td><?= $data['penerbit'] ?></td>
                    <td><?= $data['stok'] ?></td>
                    <td style="text-align: center;">
                        <div class="actions" style="justify-content: center;">
                            <a href="edit.php?id=<?= $data['id_buku'] ?>" class="btn btn-edit"><i class="fas fa-edit"></i> Edit</a>
                            <a href="hapus.php?id=<?= $data['id_buku'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>