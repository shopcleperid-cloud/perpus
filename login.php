<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="justify-content: center; align-items: center; min-height: 100vh; display: flex;">
    <div class="card" style="width: 100%; max-width: 400px; text-align: center;">
        <h2 style="margin-bottom: 2rem;"><i class="fas fa-cloud-sun"></i> Login Admin</h2>
        <!-- Tampilkan pesan error jika ada -->
        <?php if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "gagal"){
                echo "<div style='color:#E53E3E; margin-bottom: 1rem; background: rgba(229, 62, 62, 0.1); padding: 0.5rem; border-radius: 4px;'>Login gagal! Username dan password salah!</div>";
            } else if($_GET['pesan'] == "logout"){
                echo "<div style='color:var(--primary-color); margin-bottom: 1rem; background: rgba(47, 133, 90, 0.1); padding: 0.5rem; border-radius: 4px;'>Anda telah berhasil logout</div>";
            } else if($_GET['pesan'] == "belum_login"){
                echo "<div style='color:#D69E2E; margin-bottom: 1rem; background: rgba(214, 158, 46, 0.1); padding: 0.5rem; border-radius: 4px;'>Anda harus login untuk mengakses halaman!</div>";
            }
        } ?>
        <form action="proses_login.php" method="POST" style="text-align: left;">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
            </div>
            
            <button type="submit" class="btn btn-nature" style="width: 100%;"><i class="fas fa-sign-in-alt"></i> Login</button>
        </form>
    </div>
</body>
</html>