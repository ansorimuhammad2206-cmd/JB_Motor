<?php include('auth_check.php'); ?>
<?php include('koneksi.php'); ?>
<?php include('app_functions.php'); ?>

<?php
if (isset($_POST['jual'])) {
    $id_motor = mysqli_real_escape_string($conn, $_POST['id_motor']);
    $jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);
    
    $q = mysqli_query($conn, "SELECT * FROM motor WHERE id_motor='$id_motor'");
    $data = mysqli_fetch_assoc($q);
    
    if ($data['stok'] >= $jumlah) {
        $total = $data['harga'] * $jumlah;
        $tanggal = date('Y-m-d');
        
        mysqli_query($conn, "INSERT INTO transaksi (id_motor, tanggal, jumlah, total)
        VALUES ('$id_motor', '$tanggal', '$jumlah', '$total')");
        
        mysqli_query($conn, "UPDATE motor SET stok = stok - $jumlah WHERE id_motor = '$id_motor'");
        
        $success = "Transaksi berhasil! Total: Rp " . number_format($total);
    } else {
        $error = "Stok tidak mencukupi! Stok tersedia: " . $data['stok'] . " unit";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - JB Motor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <?php echo getThemeStyles(); ?>
</head>
<body class="<?php echo getBodyClass(); ?>">
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-cash-register"></i>
                <div>
                    <h1>JB Motor</h1>
                    <p>Transaksi Penjualan Motor</p>
                </div>
            </div>
            
            <div class="nav">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="inputdata.php"><i class="fas fa-plus-circle"></i> Input Motor</a>
                <a href="transaksi.php" class="active"><i class="fas fa-shopping-cart"></i> Transaksi</a>
                <a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a>
                <!-- TAMBAH MENU REFRESH -->
                <a href="#" id="refreshData"><i class="fas fa-sync-alt"></i> Refresh</a>
                <!-- TAMBAH MENU RESET DATA HANYA UNTUK ADMIN -->
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="reset_data.php" style="background: #ef4444;"><i class="fas fa-trash-alt"></i> Reset Data</a>
                <?php endif; ?>
                <a href="pengaturan.php"><i class="fas fa-cogs"></i> Pengaturan</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <div class="form-card">
                <h2><i class="fas fa-shopping-cart"></i> Proses Penjualan</h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="id_motor"><i class="fas fa-motorcycle"></i> Pilih Motor</label>
                        <select id="id_motor" name="id_motor" class="form-control" required>
                            <option value="">-- Pilih Motor --</option>
                            <?php
                            $data = mysqli_query($conn, "SELECT * FROM motor WHERE stok > 0 ORDER BY merk, tipe");
                            while ($row = mysqli_fetch_assoc($data)) {
                                $stok_class = $row['stok'] < 3 ? 'stok-low' : '';
                                echo "<option value='{$row['id_motor']}' data-stok='{$row['stok']}' data-harga='{$row['harga']}'>
                                        {$row['merk']} {$row['tipe']} ({$row['tahun']}) - Rp " . number_format($row['harga']) . "
                                      </option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jumlah"><i class="fas fa-boxes"></i> Jumlah Unit</label>
                        <input type="number" id="jumlah" name="jumlah" class="form-control" placeholder="Masukkan jumlah unit" min="1" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-info-circle"></i> Informasi Stok</label>
                        <div id="stok-info" style="background: #f0f9ff; padding: 12px; border-radius: 8px; border-left: 4px solid var(--primary);">
                            Pilih motor terlebih dahulu
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-calculator"></i> Total Pembayaran</label>
                        <div id="total-info" style="background: #f0f9ff; padding: 15px; border-radius: 8px; font-size: 1.2rem; font-weight: bold; text-align: center; border-left: 4px solid var(--success);">
                            Rp 0
                        </div>
                    </div>
                    <button type="submit" name="jual" class="btn btn-success" style="width: 100%; padding: 15px; font-size: 1.1rem;">
                        <i class="fas fa-cash-register"></i> Proses Transaksi
                    </button>
                </form>
            </div>
            <div class="form-card">
                <h2><i class="fas fa-info-circle"></i> Informasi Transaksi</h2>
                <div style="color: #666; line-height: 1.6;">
                    <p><strong>Proses transaksi:</strong></p>
                    <ol style="margin-left: 20px; margin-top: 10px;">
                        <li>Pilih motor dari dropdown list</li>
                        <li>Masukkan jumlah unit yang akan dibeli</li>
                        <li>Sistem akan menampilkan stok tersedia</li>
                        <li>Total harga akan otomatis terhitung</li>
                        <li>Klik "Proses Transaksi" untuk menyimpan</li>
                    </ol>
                    
                    <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-top: 20px; border-left: 4px solid var(--warning);">
                        <p><strong><i class="fas fa-exclamation-triangle"></i> Perhatian:</strong></p>
                        <p>Pastikan stok mencukupi sebelum memproses transaksi. Stok akan otomatis berkurang setelah transaksi berhasil.</p>
                    </div>
                    <div style="background: #d1fae5; padding: 15px; border-radius: 8px; margin-top: 20px; border-left: 4px solid var(--success);">
                        <p><strong><i class="fas fa-lightbulb"></i> Tips:</strong></p>
                        <p>Motor dengan stok kurang dari 3 unit akan ditandai dengan warna merah.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-history"></i> Riwayat Transaksi Terbaru</h3>
                <span class="btn">
                    <i class="fas fa-list"></i>
                    <?php
                    $total = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi");
                    $row = mysqli_fetch_assoc($total);
                    echo $row['total'] . ' Transaksi';
                    ?>
                </span>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Motor</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT t.*, m.merk, m.tipe FROM transaksi t
                            JOIN motor m ON t.id_motor = m.id_motor
                            ORDER BY t.tanggal DESC, t.id_transaksi DESC
                            LIMIT 10";
                    $result = mysqli_query($conn, $sql);
                    
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$row['id_transaksi']}</td>
                                <td><strong>{$row['merk']}</strong> {$row['tipe']}</td>
                                <td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>
                                <td>{$row['jumlah']} unit</td>
                                <td><strong>Rp " . number_format($row['total']) . "</strong></td>
                              </tr>";
                    }
                    
                    if (mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='5' style='text-align: center; padding: 30px; color: #666;'>
                                <i class='fas fa-info-circle' style='font-size: 2rem; margin-bottom: 10px; display: block;'></i>
                                Belum ada transaksi. Silakan lakukan transaksi pertama.
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.getElementById('id_motor').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stok = selectedOption.getAttribute('data-stok');
            const harga = selectedOption.getAttribute('data-harga');
            
            if (stok) {
                document.getElementById('stok-info').innerHTML =
                    `<strong>Stok Tersedia:</strong> ${stok} unit` +
                    (stok < 3 ? ` <span style="color: var(--danger); font-weight: bold;">(Stok Menipis!)</span>` : '');
                
                // Reset jumlah dan total
                document.getElementById('jumlah').value = '';
                document.getElementById('total-info').innerHTML = 'Rp 0';
                
                // Set max value untuk jumlah
                document.getElementById('jumlah').max = stok;
            } else {
                document.getElementById('stok-info').innerHTML = 'Pilih motor terlebih dahulu';
                document.getElementById('total-info').innerHTML = 'Rp 0';
            }
        });

        document.getElementById('jumlah').addEventListener('input', function() {
            const selectedOption = document.getElementById('id_motor').options[document.getElementById('id_motor').selectedIndex];
            const harga = selectedOption.getAttribute('data-harga');
            const jumlah = this.value;
            
            if (harga && jumlah) {
                const total = harga * jumlah;
                document.getElementById('total-info').innerHTML = 'Rp ' + total.toLocaleString('id-ID');
            }
        });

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