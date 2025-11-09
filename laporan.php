<?php include('auth_check.php'); ?>
<?php include('koneksi.php'); ?>
<?php include('app_functions.php'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - JB Motor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <?php echo getThemeStyles(); ?>
</head>
<body class="<?php echo getBodyClass(); ?>">
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-chart-bar"></i>
                <div>
                    <h1>JB Motor</h1>
                    <p>Laporan Penjualan Lengkap</p>
                </div>
            </div>
            
            <div class="nav">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="inputdata.php"><i class="fas fa-plus-circle"></i> Input Motor</a>
                <a href="transaksi.php"><i class="fas fa-shopping-cart"></i> Transaksi</a>
                <a href="laporan.php" class="active"><i class="fas fa-chart-bar"></i> Laporan</a>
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

        <?php
        // Query data untuk statistik
        $total_penjualan = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi");
        $row_penjualan = mysqli_fetch_assoc($total_penjualan);
        
        $total_transaksi = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi");
        $row_transaksi = mysqli_fetch_assoc($total_transaksi);
        
        $motor_terjual = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi");
        $row_motor_terjual = mysqli_fetch_assoc($motor_terjual);
        
        $avg_transaksi = mysqli_query($conn, "SELECT AVG(total) as avg FROM transaksi");
        $row_avg = mysqli_fetch_assoc($avg_transaksi);
        ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3>Rp <?php echo $row_penjualan['total'] ? number_format($row_penjualan['total']) : '0'; ?></h3>
                    <p>Total Penjualan</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $row_transaksi['total']; ?></h3>
                    <p>Total Transaksi</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $row_motor_terjual['total'] ? $row_motor_terjual['total'] : 0; ?></h3>
                    <p>Unit Terjual</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calculator"></i>
                </div>
                <div class="stat-info">
                    <h3>Rp <?php echo $row_avg['avg'] ? number_format($row_avg['avg']) : '0'; ?></h3>
                    <p>Rata-rata/Transaksi</p>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-list"></i> Laporan Penjualan Detail</h3>
                <button class="btn btn-print" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Laporan
                </button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Motor</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT t.*, m.merk, m.tipe, m.harga as harga_satuan
                            FROM transaksi t
                            JOIN motor m ON t.id_motor = m.id_motor
                            ORDER BY t.tanggal DESC, t.id_transaksi DESC";
                    $result = mysqli_query($conn, $sql);
                    
                    $no = 1;
                    $grand_total = 0;
                    $grand_jumlah = 0;
                    
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$no}</td>
                                <td><strong>{$row['merk']}</strong> {$row['tipe']}</td>
                                <td>" . date('d/m/Y', strtotime($row['tanggal'])) . "</td>
                                <td>{$row['jumlah']} unit</td>
                                <td>Rp " . number_format($row['harga_satuan']) . "</td>
                                <td><strong>Rp " . number_format($row['total']) . "</strong></td>
                              </tr>";
                        $grand_total += $row['total'];
                        $grand_jumlah += $row['jumlah'];
                        $no++;
                    }
                    
                    if (mysqli_num_rows($result) > 0) {
                        echo "<tr class='total-row'>
                                <td colspan='3'><strong>TOTAL</strong></td>
                                <td><strong>{$grand_jumlah} unit</strong></td>
                                <td></td>
                                <td><strong>Rp " . number_format($grand_total) . "</strong></td>
                              </tr>";
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; padding: 30px; color: #666;'>
                                <i class='fas fa-info-circle' style='font-size: 2rem; margin-bottom: 10px; display: block;'></i>
                                Belum ada data transaksi untuk ditampilkan.
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-chart-pie"></i> Ringkasan per Merk</h3>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Merk</th>
                        <th>Jumlah Terjual</th>
                        <th>Total Penjualan</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_merk = "SELECT m.merk, SUM(t.jumlah) as total_unit, SUM(t.total) as total_penjualan
                                 FROM transaksi t
                                 JOIN motor m ON t.id_motor = m.id_motor
                                 GROUP BY m.merk
                                 ORDER BY total_penjualan DESC";
                    $result_merk = mysqli_query($conn, $sql_merk);
                    
                    $total_all = $grand_total;
                    
                    while ($row_merk = mysqli_fetch_assoc($result_merk)) {
                        $persentase = $total_all > 0 ? ($row_merk['total_penjualan'] / $total_all) * 100 : 0;
                        echo "<tr>
                                <td><strong>{$row_merk['merk']}</strong></td>
                                <td>{$row_merk['total_unit']} unit</td>
                                <td>Rp " . number_format($row_merk['total_penjualan']) . "</td>
                                <td>" . number_format($persentase, 1) . "%</td>
                              </tr>";
                    }
                    
                    if (mysqli_num_rows($result_merk) == 0) {
                        echo "<tr><td colspan='4' style='text-align: center; padding: 30px; color: #666;'>
                                Tidak ada data untuk ditampilkan.
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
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