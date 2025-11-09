<?php 
include('auth_check.php');
include('koneksi.php');
include('app_functions.php');

// Hanya admin yang boleh reset data
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$success = '';
$error = '';

// Handle reset data
if (isset($_POST['reset_data'])) {
    $confirmation = $_POST['confirmation'] ?? '';
    
    if ($confirmation === 'HAPUS SEMUA DATA') {
        // Mulai transaction
        mysqli_begin_transaction($conn);
        
        try {
            // 1. Hapus data transaksi terlebih dahulu (karena ada foreign key)
            mysqli_query($conn, "DELETE FROM transaksi");
            
            // 2. Hapus data motor
            mysqli_query($conn, "DELETE FROM motor");
            
            // 3. Reset auto increment
            mysqli_query($conn, "ALTER TABLE transaksi AUTO_INCREMENT = 1");
            mysqli_query($conn, "ALTER TABLE motor AUTO_INCREMENT = 1");
            
            // Commit transaction
            mysqli_commit($conn);
            
            $success = "Semua data berhasil direset! Database sekarang kosong.";
            
        } catch (Exception $e) {
            // Rollback jika ada error
            mysqli_rollback($conn);
            $error = "Error mereset data: " . $e->getMessage();
        }
    } else {
        $error = "Konfirmasi tidak sesuai! Ketik 'HAPUS SEMUA DATA' untuk melanjutkan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Data - JB Motor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <?php echo getThemeStyles(); ?>
    <style>
        .danger-zone {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 2px solid #ef4444;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }
        
        .danger-header {
            color: #dc2626;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .danger-header i {
            font-size: 3rem;
            margin-bottom: 10px;
            display: block;
        }
        
        .confirmation-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #ef4444;
            margin: 20px 0;
        }
        
        .stats-warning {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .stat-warning {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e5e7eb;
        }
        
        .stat-warning .number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ef4444;
            display: block;
        }
        
        .stat-warning .label {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
        }
        
        .btn-danger:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        
        .confirmation-input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ef4444;
            border-radius: 6px;
            font-size: 1rem;
            text-align: center;
            font-weight: 600;
            margin: 10px 0;
        }
    </style>
</head>
<body class="<?php echo getBodyClass(); ?>">
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-trash-alt" style="color: #ef4444;"></i>
                <div>
                    <h1>JB Motor</h1>
                    <p>Reset Data Sistem</p>
                </div>
            </div>
            
            <div class="nav">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="inputdata.php"><i class="fas fa-plus-circle"></i> Input Motor</a>
                <a href="transaksi.php"><i class="fas fa-shopping-cart"></i> Transaksi</a>
                <a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a>
                <a href="reset_data.php" class="active" style="background: #ef4444;"><i class="fas fa-trash-alt"></i> Reset Data</a>
                <a href="pengaturan.php"><i class="fas fa-cogs"></i> Pengaturan</a>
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

        <div class="danger-zone">
            <div class="danger-header">
                <i class="fas fa-exclamation-triangle"></i>
                <h2>ZONA BERBAHAYA</h2>
                <p>Tindakan ini akan menghapus SEMUA data yang tersimpan</p>
            </div>

            <!-- Statistik Data yang Akan Dihapus -->
            <div class="stats-warning">
                <?php
                $total_motor = mysqli_query($conn, "SELECT COUNT(*) as total FROM motor");
                $row_motor = mysqli_fetch_assoc($total_motor);
                
                $total_transaksi = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi");
                $row_transaksi = mysqli_fetch_assoc($total_transaksi);
                
                $total_penjualan = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi");
                $row_penjualan = mysqli_fetch_assoc($total_penjualan);
                ?>
                
                <div class="stat-warning">
                    <span class="number"><?php echo $row_motor['total']; ?></span>
                    <span class="label">Data Motor</span>
                </div>
                
                <div class="stat-warning">
                    <span class="number"><?php echo $row_transaksi['total']; ?></span>
                    <span class="label">Transaksi</span>
                </div>
                
                <div class="stat-warning">
                    <span class="number">Rp <?php echo $row_penjualan['total'] ? number_format($row_penjualan['total']) : '0'; ?></span>
                    <span class="label">Total Penjualan</span>
                </div>
            </div>

            <form method="POST" action="" onsubmit="return confirmReset()">
                <div class="confirmation-box">
                    <h3 style="color: #dc2626; text-align: center; margin-bottom: 15px;">
                        <i class="fas fa-skull-crossbones"></i> KONFIRMASI PENGHAPUSAN
                    </h3>
                    
                    <p style="text-align: center; margin-bottom: 15px;">
                        Untuk mengkonfirmasi penghapusan SEMUA data, ketik:
                    </p>
                    
                    <div style="background: #fef2f2; padding: 10px; border-radius: 6px; text-align: center; margin: 10px 0;">
                        <strong style="color: #dc2626; font-size: 1.2rem;">HAPUS SEMUA DATA</strong>
                    </div>
                    
                    <input type="text" 
                           name="confirmation" 
                           class="confirmation-input" 
                           placeholder="Ketik di sini..."
                           required
                           oninput="checkConfirmation(this)">
                    
                    <p style="text-align: center; font-size: 0.9rem; color: #6b7280;">
                        <i class="fas fa-info-circle"></i> Data yang dihapus TIDAK DAPAT dikembalikan
                    </p>
                </div>

                <button type="submit" 
                        name="reset_data" 
                        class="btn-danger" 
                        id="resetButton"
                        disabled>
                    <i class="fas fa-bomb"></i> HAPUS SEMUA DATA
                </button>
            </form>
        </div>

        <div class="form-card">
            <h3><i class="fas fa-info-circle"></i> Informasi Reset Data</h3>
            <div style="line-height: 1.6;">
                <p><strong>Data yang akan dihapus:</strong></p>
                <ul style="margin-left: 20px; margin-bottom: 15px;">
                    <li>Semua data motor dalam database</li>
                    <li>Semua riwayat transaksi</li>
                    <li>Semua laporan penjualan</li>
                </ul>
                
                <p><strong>Data yang TIDAK terpengaruh:</strong></p>
                <ul style="margin-left: 20px;">
                    <li>Data user/admin (username & password)</li>
                    <li>Pengaturan sistem dan tema</li>
                    <li>Struktur database dan tabel</li>
                </ul>
                
                <div style="background: #f0f9ff; padding: 15px; border-radius: 8px; margin-top: 15px; border-left: 4px solid #3b82f6;">
                    <p><strong><i class="fas fa-lightbulb"></i> Tips:</strong></p>
                    <p>Sebelum reset, pastikan Anda sudah:<br>
                    - Backup data penting<br>
                    - Informasikan kepada tim<br>
                    - Pastikan tidak ada transaksi yang sedang berjalan</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function checkConfirmation(input) {
            const resetButton = document.getElementById('resetButton');
            const confirmationText = 'HAPUS SEMUA DATA';
            
            if (input.value === confirmationText) {
                resetButton.disabled = false;
                input.style.borderColor = '#10b981';
                input.style.background = '#f0fdf4';
            } else {
                resetButton.disabled = true;
                input.style.borderColor = '#ef4444';
                input.style.background = '#fef2f2';
            }
        }
        
        function confirmReset() {
            return confirm('APAKAH ANDA YAKIN?\n\nTindakan ini akan menghapus SEMUA data dan TIDAK DAPAT DIBATALKAN!');
        }
        
        // Safety measure: double confirmation
        document.querySelector('form').addEventListener('submit', function(e) {
            const confirmation = document.querySelector('input[name="confirmation"]').value;
            if (confirmation === 'HAPUS SEMUA DATA') {
                if (!confirm('FINAL WARNING! Semua data motor dan transaksi akan dihapus permanen. Lanjutkan?')) {
                    e.preventDefault();
                }
            }
        });
    </script>
</body>
</html>