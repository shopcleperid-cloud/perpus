<?php include '../header.php'; ?>

<div class="card" style="max-width: 600px; margin: auto;">
    <h2 style="margin-bottom: 2rem;"><i class="fas fa-plus-circle"></i> Tambah Data Buku</h2>

    <form action="proses_tambah.php" method="POST">
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" class="form-control" required placeholder="Masukkan judul buku">
        </div>

        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis" class="form-control" required placeholder="Masukkan nama penulis">
        </div>

        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control" required placeholder="Masukkan nama penerbit">
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required placeholder="Jumlah stok">
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-nature"><i class="fas fa-save"></i> Simpan</button>
            <a href="index.php" class="btn btn-hapus" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>