<?php include '../header.php'; ?>

<div class="card" style="max-width: 600px; margin: auto;">
    <h2 style="margin-bottom: 2rem;"><i class="fas fa-user-plus"></i> Tambah Data Anggota</h2>
    
    <form action="proses_tambah.php" method="POST">
        <div class="form-group">
            <label>Nama Anggota</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
        </div>
        
        <div class="form-group">
            <label>No Telepon</label>
            <input type="text" name="telp" class="form-control" required placeholder="Masukkan nomor telepon">
        </div>
        
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="4" required placeholder="Masukkan alamat lengkap"></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-nature"><i class="fas fa-save"></i> Simpan</button>
            <a href="index.php" class="btn btn-hapus" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>