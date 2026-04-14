<?php
include '../header.php';
include '../koneksi.php';
$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_pinjam='$id'");
$data = mysqli_fetch_array($query);

$buku = mysqli_query($conn, "SELECT * FROM buku");
$anggota = mysqli_query($conn, "SELECT * FROM anggota");
?>

<div class="card" style="max-width: 600px; margin: auto;">
    <h2 style="margin-bottom: 2rem;"><i class="fas fa-edit"></i> Edit Peminjaman</h2>

    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id_pinjam" value="<?= $data['id_pinjam'] ?>">

        <div class="form-group">
            <label>Buku</label>
            <select name="id_buku" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                <?php while ($b = mysqli_fetch_array($buku)): ?>
                        <option value="<?= $b['id_buku'] ?>" <?= ($b['id_buku'] == $data['id_buku']) ? 'selected' : '' ?>><?= $b['judul'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Anggota</label>
            <select name="id_anggota" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>
                <?php while ($a = mysqli_fetch_array($anggota)): ?>
                        <option value="<?= $a['id_anggota'] ?>" <?= ($a['id_anggota'] == $data['id_anggota']) ? 'selected' : '' ?>><?= $a['nama'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" value="<?= $data['tgl_pinjam'] ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control" value="<?= $data['tgl_kembali'] ?>" required>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-nature"><i class="fas fa-save"></i> Update</button>
            <a href="index.php" class="btn btn-hapus" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>