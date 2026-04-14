<?php
include '../header.php';
// STEP 1: Tangkap ID dari URL
include '../koneksi.php';
$id = $_GET['id'];

// STEP 2: Ambil data anggota berdasarkan ID
$query = mysqli_query($conn, 
    "SELECT * FROM anggota WHERE id_anggota='$id'");
$data = mysqli_fetch_array($query);
?>

<div class="card" style="max-width: 600px; margin: auto;">
    <h2 style="margin-bottom: 2rem;"><i class="fas fa-user-edit"></i> Edit Data Anggota</h2>

    <!-- STEP 3: Tampilkan form dengan data lama -->
    <form action="proses_edit.php" method="POST">
        
        <!-- Kirim ID lewat hidden input -->
        <input type="hidden" name="id_anggota" value="<?= $data['id_anggota'] ?>">
        
        <div class="form-group">
            <label>Nama Anggota</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
        </div>
        
        <div class="form-group">
            <label>No Telepon</label>
            <input type="text" name="telp" class="form-control" value="<?= $data['telp'] ?>" required>
        </div>
        
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="4" required><?= $data['alamat'] ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-nature"><i class="fas fa-save"></i> Update</button>
            <a href="index.php" class="btn btn-hapus" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>