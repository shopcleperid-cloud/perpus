<?php
include '../header.php';
// STEP 1: Tangkap ID dari URL
include '../koneksi.php';
$id = $_GET['id'];

// STEP 2: Ambil data berdasarkan ID
$query = mysqli_query(
       $conn,
       "SELECT * FROM buku WHERE id_buku='$id'"
);
$data = mysqli_fetch_array($query);
?>

<div class="card" style="max-width: 600px; margin: auto;">
    <h2 style="margin-bottom: 2rem;"><i class="fas fa-edit"></i> Edit Data Buku</h2>

    <!-- STEP 3: Tampilkan form dengan data lama -->
    <form action="proses_edit.php" method="POST">
        <!-- Kirim ID lewat hidden input -->
        <input type="hidden" name="id_buku" value="<?= $data['id_buku'] ?>">

        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?>" required>
        </div>

        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis" class="form-control" value="<?= $data['penulis'] ?>" required>
        </div>

        <div class="form-group">
            <label>Penerbit</label>
             <input type="text" name="penerbit" class="form-control" value="<?= $data['penerbit'] ?>" required>
        </div>

        <div class="form-group">
             <label>Stok</label>
             <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" required>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-nature"><i class="fas fa-save"></i> Update</button>
            <a href="index.php" class="btn btn-hapus" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>