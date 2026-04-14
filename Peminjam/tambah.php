<?php
include '../header.php';
include '../koneksi.php';
$buku = mysqli_query($conn, "SELECT * FROM buku");
$anggota = mysqli_query($conn, "SELECT * FROM anggota");
?>

<div class="card" style="max-width: 600px; margin: auto;">
    <h2 style="margin-bottom: 2rem;"><i class="fas fa-plus-circle"></i> Tambah Peminjaman</h2>

    <form action="proses_tambah.php" method="POST">
        <div class="form-group">
            <label>Buku</label>
            <select name="id_buku" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                <?php while ($b = mysqli_fetch_array($buku)): ?>
                    <option value="<?= $b['id_buku'] ?>"><?= $b['judul'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Anggota</label>
            <select name="id_anggota" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>
                <?php while ($a = mysqli_fetch_array($anggota)): ?>
                    <option value="<?= $a['id_anggota'] ?>"><?= $a['nama'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control" required>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-nature"><i class="fas fa-save"></i> Simpan</button>
            <a href="index.php" class="btn btn-hapus" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>