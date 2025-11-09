<?php
include('auth_check.php');
include('koneksi.php');

// Load settings from database
function getSetting($key, $default = '') {
    global $conn;
    $result = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = '$key'");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['setting_value'];
    }
    return $default;
}

// Apply settings
$tema = getSetting('tema', 'light');
$warna_primary = getSetting('warna_primary', '#667eea');
$mode_form = getSetting('mode_form', 'standard');

// Add theme class to body
$body_class = "theme-$tema";
$form_class = "form-$mode_form";
?>
<?php
include('auth_check.php');
include('koneksi.php');

$success = '';
$error = '';

if (isset($_POST['ganti'])) {
    $username_lama = $_SESSION['username'];
    $username_baru = mysqli_real_escape_string($conn, $_POST['username_baru']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    if ($password_baru !== $konfirmasi_password) {
        $error = "Password dan konfirmasi password tidak sama!";
    } else {
        // Hash password baru
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        
        // Update database
        $sql = "UPDATE users SET username = '$username_baru', password = '$password_hash' WHERE username = '$username_lama'";
        
        if (mysqli_query($conn, $sql)) {
            // Update session
            $_SESSION['username'] = $username_baru;
            $success = "Username dan password berhasil diubah!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - JB Motor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-motorcycle"></i>
                <div>
                    <h1>JB Motor</h1>
                    <p>Ganti Username & Password</p>
                </div>
            </div>
            
            <div class="nav">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="inputdata.php"><i class="fas fa-plus-circle"></i> Input Motor</a>
                <a href="transaksi.php"><i class="fas fa-shopping-cart"></i> Transaksi</a>
                <a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a>
                <a href="ganti_password.php" class="active"><i class="fas fa-key"></i> Ganti Password</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <div class="form-card">
                <h2><i class="fas fa-key"></i> Ganti Username & Password</h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username_baru"><i class="fas fa-user"></i> Username Baru</label>
                        <input type="text" id="username_baru" name="username_baru" class="form-control" 
                               value="<?php echo $_SESSION['username']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password_baru"><i class="fas fa-lock"></i> Password Baru</label>
                        <input type="password" id="password_baru" name="password_baru" class="form-control" 
                               placeholder="Masukkan password baru" required>
                    </div>

                    <div class="form-group">
                        <label for="konfirmasi_password"><i class="fas fa-lock"></i> Konfirmasi Password</label>
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" 
                               placeholder="Ulangi password baru" required>
                    </div>

                    <button type="submit" name="ganti" class="btn btn-success btn-block">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>

            <div class="form-card">
                <h2><i class="fas fa-info-circle"></i> Informasi</h2>
                <div style="color: #666; line-height: 1.6;">
                    <p><strong>Tips password yang aman:</strong></p>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li>Minimal 8 karakter</li>
                        <li>Kombinasi huruf besar & kecil</li>
                        <li>Tambahkan angka dan simbol</li>
                        <li>Jangan gunakan password yang mudah ditebak</li>
                    </ul>
                    
                    <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-top: 20px; border-left: 4px solid var(--warning);">
                        <p><strong><i class="fas fa-exclamation-triangle"></i> Perhatian:</strong></p>
                        <p>Setelah mengganti username/password, Anda harus login kembali dengan data yang baru.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>