<?php
include '../header.php';
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT peminjaman.*, buku.judul, anggota.nama FROM peminjaman 
                              LEFT JOIN buku ON peminjaman.id_buku = buku.id_buku
                              LEFT JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota");
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h1><i class="fas fa-handshake"></i> Data Peminjaman</h1>
            <p>Selamat Datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong></p>
        </div>
        <a href="tambah.php" class="btn btn-tambah">
            <i class="fas fa-plus"></i> Tambah Peminjaman
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>Buku</th>
                <th>Anggota</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
            <?php while ($data = mysqli_fetch_array($query)): ?>
                <tr>
                    <td><?= $data['judul'] ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= date('d M Y', strtotime($data['tgl_pinjam'])) ?></td>
                    <td><?= date('d M Y', strtotime($data['tgl_kembali'])) ?></td>
                    <td style="text-align: center;">
                        <div class="actions" style="justify-content: center;">
                            <a href="edit.php?id=<?= $data['id_pinjam'] ?>" class="btn btn-edit"><i class="fas fa-edit"></i> Edit</a>
                            <a href="hapus.php?id=<?= $data['id_pinjam'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin menghapus data pinjam ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>