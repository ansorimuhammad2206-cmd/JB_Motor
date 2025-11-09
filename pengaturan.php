<?php
include('auth_check.php');
include('koneksi.php');
include('app_functions.php');

$success = '';
$error = '';

// Handle form submissions
if (isset($_POST['ganti_password'])) {
    $username_lama = $_SESSION['username'];
    $username_baru = mysqli_real_escape_string($conn, $_POST['username_baru']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    if (empty($username_baru) || empty($password_baru)) {
        $error = "Username dan password tidak boleh kosong!";
    } elseif ($password_baru !== $konfirmasi_password) {
        $error = "Password dan konfirmasi password tidak sama!";
    } elseif (strlen($password_baru) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username = '$username_baru', password = '$password_hash' WHERE username = '$username_lama'";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['username'] = $username_baru;
            $success = "Username dan password berhasil diubah!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle theme settings
if (isset($_POST['simpan_tema'])) {
    $theme = $_POST['theme'];
    $primary_color = $_POST['primary_color'];
    
    if (saveAppSetting('theme', $theme) && saveAppSetting('primary_color', $primary_color)) {
        $success = "Pengaturan tema berhasil disimpan! Halaman akan direfresh...";
        echo "<script>setTimeout(() => window.location.reload(), 1500);</script>";
    } else {
        $error = "Error menyimpan pengaturan tema!";
    }
}

// Handle form settings
if (isset($_POST['simpan_form'])) {
    $form_mode = $_POST['form_mode'];
    $notifications = isset($_POST['notifications']) ? '1' : '0';
    $auto_save = isset($_POST['auto_save']) ? '1' : '0';
    
    if (saveAppSetting('form_mode', $form_mode) &&
        saveAppSetting('notifications', $notifications) &&
        saveAppSetting('auto_save', $auto_save)) {
        $success = "Pengaturan form berhasil disimpan! Halaman akan direfresh...";
        echo "<script>setTimeout(() => window.location.reload(), 1500);</script>";
    } else {
        $error = "Error menyimpan pengaturan form!";
    }
}

// Get current settings
$current_theme = getAppSetting('theme', 'light');
$current_primary_color = getAppSetting('primary_color', '#667eea');
$current_form_mode = getAppSetting('form_mode', 'standard');
$current_notifications = getAppSetting('notifications', '1');
$current_auto_save = getAppSetting('auto_save', '0');

// Get current user info
$current_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '{$_SESSION['username']}'");
$user_data = mysqli_fetch_assoc($current_user);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - JB Motor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <?php echo getThemeStyles(); ?>
    <style>
        .settings-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }
        .tab-button {
            padding: 12px 20px;
            background: #f8f9fa;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tab-button.active {
            background: var(--primary);
            color: white;
        }
        .tab-button:hover {
            transform: translateY(-2px);
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        .setting-group {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .setting-group h3 {
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
        }
        .color-options {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        .color-option {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
        }
        .color-option:hover {
            transform: scale(1.1);
        }
        .color-option.active {
            border-color: var(--dark);
        }
        .theme-preview {
            width: 100%;
            height: 120px;
            border-radius: 8px;
            margin-top: 15px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: var(--primary);
        }
        input:checked + .slider:before {
            transform: translateX(30px);
        }
        .radio-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .radio-option input[type="radio"] {
            width: 18px;
            height: 18px;
        }
        .user-info-card {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .user-info-card h3 {
            color: white;
            margin-bottom: 15px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .info-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .info-label {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        .info-value {
            font-size: 1rem;
            font-weight: 600;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Responsive */
        @media (max-width: 768px) {
            .settings-tabs {
                flex-direction: column;
            }
            
            .tab-button {
                justify-content: center;
            }
            
            .color-options {
                justify-content: center;
            }
            
            .radio-group {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body class="<?php echo getBodyClass(); ?>">
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-cogs"></i>
                <div>
                    <h1>JB Motor</h1>
                    <p>Pengaturan Sistem</p>
                </div>
            </div>
            
            <div class="nav">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="inputdata.php"><i class="fas fa-plus-circle"></i> Input Motor</a>
                <a href="transaksi.php"><i class="fas fa-shopping-cart"></i> Transaksi</a>
                <a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a>
                <!-- TAMBAH MENU REFRESH -->
                <a href="#" id="refreshData"><i class="fas fa-sync-alt"></i> Refresh</a>
                <!-- TAMBAH MENU RESET DATA HANYA UNTUK ADMIN -->
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="reset_data.php" style="background: #ef4444;"><i class="fas fa-trash-alt"></i> Reset Data</a>
                <?php endif; ?>
                <a href="pengaturan.php" class="active"><i class="fas fa-cogs"></i> Pengaturan</a>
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

        <!-- User Info Card -->
        <div class="user-info-card">
            <h3><i class="fas fa-user-circle"></i> Informasi Akun</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Username</span>
                    <span class="info-value"><?php echo $user_data['username']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Role</span>
                    <span class="info-value"><?php echo ucfirst($user_data['role']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Bergabung</span>
                    <span class="info-value"><?php echo date('d M Y', strtotime($user_data['created_at'])); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value">Aktif</span>
                </div>
            </div>
        </div>

        <!-- Settings Tabs -->
        <div class="settings-tabs">
            <button class="tab-button active" onclick="showTab('tab-tema')">
                <i class="fas fa-palette"></i> Tampilan
            </button>
            <button class="tab-button" onclick="showTab('tab-password')">
                <i class="fas fa-key"></i> Keamanan
            </button>
            <button class="tab-button" onclick="showTab('tab-form')">
                <i class="fas fa-edit"></i> Form Settings
            </button>
        </div>

        <!-- Tab Tema -->
        <div class="tab-content active" id="tab-tema">
            <div class="form-container">
                <div class="form-card">
                    <h2><i class="fas fa-palette"></i> Pengaturan Tampilan</h2>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label><i class="fas fa-moon"></i> Mode Tampilan</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="theme" value="light" <?php echo $current_theme == 'light' ? 'checked' : ''; ?>>
                                    <i class="fas fa-sun"></i> Terang
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="theme" value="dark" <?php echo $current_theme == 'dark' ? 'checked' : ''; ?>>
                                    <i class="fas fa-moon"></i> Gelap
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-paint-brush"></i> Warna Tema</label>
                            <div class="color-options">
                                <div class="color-option <?php echo $current_primary_color == '#667eea' ? 'active' : ''; ?>" style="background: #667eea;" data-color="#667eea" onclick="selectColor(this)"></div>
                                <div class="color-option <?php echo $current_primary_color == '#f56565' ? 'active' : ''; ?>" style="background: #f56565;" data-color="#f56565" onclick="selectColor(this)"></div>
                                <div class="color-option <?php echo $current_primary_color == '#48bb78' ? 'active' : ''; ?>" style="background: #48bb78;" data-color="#48bb78" onclick="selectColor(this)"></div>
                                <div class="color-option <?php echo $current_primary_color == '#ed8936' ? 'active' : ''; ?>" style="background: #ed8936;" data-color="#ed8936" onclick="selectColor(this)"></div>
                                <div class="color-option <?php echo $current_primary_color == '#9f7aea' ? 'active' : ''; ?>" style="background: #9f7aea;" data-color="#9f7aea" onclick="selectColor(this)"></div>
                                <div class="color-option <?php echo $current_primary_color == '#4299e1' ? 'active' : ''; ?>" style="background: #4299e1;" data-color="#4299e1" onclick="selectColor(this)"></div>
                            </div>
                            <input type="hidden" name="primary_color" id="primary_color" value="<?php echo $current_primary_color; ?>">
                        </div>
                        <div class="theme-preview" id="themePreview">
                            JB Motor - Preview Tema
                        </div>
                        <button type="submit" name="simpan_tema" class="btn btn-success btn-block" style="margin-top: 20px;">
                            <i class="fas fa-save"></i> Simpan Pengaturan Tampilan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab Password -->
        <div class="tab-content" id="tab-password">
            <div class="form-container">
                <div class="form-card">
                    <h2><i class="fas fa-key"></i> Ganti Password</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Username Baru</label>
                            <input type="text" name="username_baru" class="form-control" value="<?php echo $_SESSION['username']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Password Baru</label>
                            <input type="password" name="password_baru" class="form-control" required minlength="6">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Konfirmasi Password</label>
                            <input type="password" name="konfirmasi_password" class="form-control" required minlength="6">
                        </div>
                        <button type="submit" name="ganti_password" class="btn btn-success btn-block">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab Form Settings -->
        <div class="tab-content" id="tab-form">
            <div class="form-container">
                <div class="form-card">
                    <h2><i class="fas fa-edit"></i> Pengaturan Form</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label><i class="fas fa-layer-group"></i> Mode Form</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="form_mode" value="standard" <?php echo $current_form_mode == 'standard' ? 'checked' : ''; ?>>
                                    <i class="fas fa-file-alt"></i> Standar
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="form_mode" value="compact" <?php echo $current_form_mode == 'compact' ? 'checked' : ''; ?>>
                                    <i class="fas fa-compress"></i> Kompak
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="form_mode" value="wizard" <?php echo $current_form_mode == 'wizard' ? 'checked' : ''; ?>>
                                    <i class="fas fa-magic"></i> Wizard
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="display: flex; justify-content: between; align-items: center;">
                                <span><i class="fas fa-bell"></i> Notifikasi Real-time</span>
                                <label class="switch">
                                    <input type="checkbox" name="notifications" <?php echo $current_notifications == '1' ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </label>
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Tampilkan notifikasi saat data berhasil disimpan
                            </small>
                        </div>
                        <div class="form-group">
                            <label style="display: flex; justify-content: between; align-items: center;">
                                <span><i class="fas fa-save"></i> Auto-save Draft</span>
                                <label class="switch">
                                    <input type="checkbox" name="auto_save" <?php echo $current_auto_save == '1' ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </label>
                            <small style="color: #666; display: block; margin-top: 5px;">
                                Simpan draft otomatis setiap 30 detik
                            </small>
                        </div>
                        <button type="submit" name="simpan_form" class="btn btn-success btn-block">
                            <i class="fas fa-save"></i> Simpan Pengaturan Form
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabId) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabId).classList.add('active');
            event.target.classList.add('active');
        }

        function selectColor(element) {
            document.querySelectorAll('.color-option').forEach(opt => {
                opt.classList.remove('active');
            });
            element.classList.add('active');
            document.getElementById('primary_color').value = element.dataset.color;
            
            // Update preview
            document.querySelector('.theme-preview').style.background =
                `linear-gradient(135deg, ${element.dataset.color}, #764ba2)`;
        }

        // Password validation
        const passwordInputs = document.querySelectorAll('input[type="password"]');
        passwordInputs.forEach(input => {
            input.addEventListener('input', function() {
                const password = document.querySelector('input[name="password_baru"]').value;
                const confirm = document.querySelector('input[name="konfirmasi_password"]').value;
                
                if (password && confirm && password !== confirm) {
                    document.querySelector('input[name="konfirmasi_password"]').style.borderColor = 'var(--danger)';
                } else {
                    document.querySelector('input[name="konfirmasi_password"]').style.borderColor = '';
                }
            });
        });

        // Initialize theme preview
        const currentColor = document.getElementById('primary_color').value;
        document.querySelector('.theme-preview').style.background =
            `linear-gradient(135deg, ${currentColor}, #764ba2)`;

        // Refresh functionality
        document.getElementById('refreshData')?.addEventListener('click', function(e) {
            e.preventDefault();
            
            const refreshBtn = this;
            const originalHTML = refreshBtn.innerHTML;
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            refreshBtn.style.pointerEvents = 'none';
            
            setTimeout(() => {
                window.location.reload();
            }, 500);
        });
    </script>
</body>
</html>