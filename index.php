<?php include('auth_check.php'); ?>
<?php include('koneksi.php'); ?>
<?php include('app_functions.php'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - JB Motor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
    <?php echo getThemeStyles(); ?>
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #1f2937;
            --light: #f8fafc;
            --sidebar-width: 250px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            color: var(--dark);
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar - Responsive */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 1000;
            left: 0;
        }
        .sidebar-header {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .logo i {
            font-size: 1.8rem;
        }
        .logo-text h2 {
            font-size: 1.1rem;
            font-weight: 700;
        }
        .logo-text span {
            font-size: 0.7rem;
            opacity: 0.8;
        }
        .sidebar-menu {
            padding: 15px 0;
        }
        .menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            font-size: 0.9rem;
        }
        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            border-left-color: white;
        }
        .menu-item i {
            width: 18px;
            text-align: center;
            font-size: 1rem;
        }
        .user-info {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 15px;
            background: rgba(0,0,0,0.2);
            text-align: center;
            font-size: 0.8rem;
        }
        .user-role {
            background: var(--success);
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 0.6rem;
            margin-left: 5px;
        }
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 15px;
            transition: all 0.3s ease;
        }
        .header {
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .header h1 {
            color: var(--dark);
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .date-time {
            color: var(--dark);
            font-weight: 500;
            font-size: 0.8rem;
        }
        /* Stats Grid - Responsive */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .icon-primary { background: rgba(102, 126, 234, 0.1); color: var(--primary); }
        .icon-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .icon-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .icon-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .stat-info h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 3px;
        }
        .stat-info p {
            color: #6b7280;
            font-size: 0.8rem;
        }
        /* Charts Grid - Responsive */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        .chart-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 8px;
        }
        .chart-header h3 {
            color: var(--dark);
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        /* Recent Activity */
        .activity-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .activity-list {
            max-height: 250px;
            overflow-y: auto;
        }
        .activity-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-icon {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .activity-content {
            flex: 1;
            min-width: 0;
        }
        .activity-content p {
            margin-bottom: 3px;
            font-size: 0.85rem;
            line-height: 1.2;
        }
        .activity-time {
            color: #6b7280;
            font-size: 0.7rem;
        }
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 10px;
            margin-top: 20px;
        }
        .action-btn {
            background: white;
            padding: 15px 10px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: var(--dark);
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        .action-btn:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        .action-btn i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 5px;
        }
        .action-btn p {
            font-size: 0.75rem;
            margin: 0;
            font-weight: 500;
        }
        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1rem;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
        }
        /* Overlay for mobile */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        /* Chart responsive container */
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }
        /* ===== RESPONSIVE BREAKPOINTS ===== */
        /* Tablet */
        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            .charts-grid {
                grid-template-columns: 2fr 1fr;
                gap: 20px;
            }
            .main-content {
                padding: 20px;
            }
            .header {
                padding: 20px 25px;
            }
            .header h1 {
                font-size: 1.5rem;
            }
            .date-time {
                font-size: 0.9rem;
            }
            .stat-info h3 {
                font-size: 1.5rem;
            }
            .stat-info p {
                font-size: 0.9rem;
            }
            .chart-header h3 {
                font-size: 1.1rem;
            }
        }
        /* Desktop */
        @media (min-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            .main-content {
                padding: 25px;
            }
            .header {
                padding: 25px 30px;
                margin-bottom: 30px;
            }
            .stat-card {
                padding: 25px;
            }
            .chart-card, .activity-card {
                padding: 25px;
            }
        }
        /* Mobile */
        @media (max-width: 767px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .mobile-menu-toggle {
                display: block;
            }
            .overlay.active {
                display: block;
            }
            /* Compact stats for mobile */
            .stat-card {
                padding: 15px;
                gap: 12px;
            }
            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1.1rem;
            }
            .stat-info h3 {
                font-size: 1.1rem;
            }
            /* Adjust header for mobile */
            .header {
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }
            .date-time {
                text-align: center;
            }
            /* Hide logo text on very small screens */
            @media (max-width: 360px) {
                .logo-text span {
                    display: none;
                }
                
                .menu-item span {
                    font-size: 0.8rem;
                }
            }
        }
        /* Print Styles */
        @media print {
            .sidebar, .mobile-menu-toggle {
                display: none !important;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
        /* Refresh button styles */
        .last-refresh {
            font-size: 0.7rem;
            color: #6b7280;
            margin-top: 5px;
        }
        .fa-spin {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="<?php echo getBodyClass(); ?>">
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </button>
    <!-- Overlay for Mobile -->
    <div class="overlay" id="overlay"></div>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-motorcycle"></i>
                <div class="logo-text">
                    <h2>JB Motor</h2>
                    <span>Dealer Motor</span>
                </div>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <a href="index.php" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="inputdata.php" class="menu-item">
                <i class="fas fa-plus-circle"></i>
                <span>Input Motor</span>
            </a>
            <a href="transaksi.php" class="menu-item">
                <i class="fas fa-shopping-cart"></i>
                <span>Transaksi</span>
            </a>
            <a href="laporan.php" class="menu-item">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan</span>
            </a>
            <!-- TAMBAH MENU REFRESH -->
            <a href="#" class="menu-item" id="refreshData">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh Data</span>
            </a>
            <!-- TAMBAH MENU RESET DATA -->
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="reset_data.php" class="menu-item" style="color: #ff6b6b;">
                <i class="fas fa-trash-alt"></i>
                <span>Reset Data</span>
            </a>
            <?php endif; ?>
            <a href="pengaturan.php" class="menu-item">
                <i class="fas fa-cogs"></i>
                <span>Pengaturan</span>
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
        
        <div class="user-info">
            <p><i class="fas fa-user"></i> <?php echo $_SESSION['username']; ?>
                <span class="user-role"><?php echo $_SESSION['role']; ?></span>
            </p>
        </div>
    </div>
    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
            <div>
                <div class="date-time" id="datetime"></div>
                <div class="last-refresh" id="lastRefresh"></div>
            </div>
        </div>
        <?php
        // Query data statistik
        $total_motor = mysqli_query($conn, "SELECT COUNT(*) as total FROM motor");
        $row_motor = mysqli_fetch_assoc($total_motor);
        
        $total_terjual = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM transaksi");
        $row_terjual = mysqli_fetch_assoc($total_terjual);
        
        $total_penjualan = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi");
        $row_penjualan = mysqli_fetch_assoc($total_penjualan);
        
        $stok_terendah = mysqli_query($conn, "SELECT COUNT(*) as total FROM motor WHERE stok < 3");
        $row_stok = mysqli_fetch_assoc($stok_terendah);
        
        // Data untuk chart
        $penjualan_bulan = mysqli_query($conn, "
            SELECT MONTH(tanggal) as bulan, SUM(total) as total
            FROM transaksi
            WHERE YEAR(tanggal) = YEAR(CURDATE())
            GROUP BY MONTH(tanggal)
            ORDER BY bulan
        ");
        
        $merk_populer = mysqli_query($conn, "
            SELECT m.merk, COUNT(t.id_transaksi) as jumlah
            FROM motor m
            LEFT JOIN transaksi t ON m.id_motor = t.id_motor
            GROUP BY m.merk
            ORDER BY jumlah DESC
            LIMIT 5
        ");
        
        // Recent transactions
        $recent_transactions = mysqli_query($conn, "
            SELECT t.*, m.merk, m.tipe
            FROM transaksi t
            JOIN motor m ON t.id_motor = m.id_motor
            ORDER BY t.tanggal DESC, t.id_transaksi DESC
            LIMIT 5
        ");
        ?>
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-primary">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $row_motor['total']; ?></h3>
                    <p>Total Motor Tersedia</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-success">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $row_terjual['total'] ? $row_terjual['total'] : 0; ?></h3>
                    <p>Total Unit Terjual</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-warning">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3>Rp <?php echo $row_penjualan['total'] ? number_format($row_penjualan['total'] / 1000000, 1) : '0'; ?>JT</h3>
                    <p>Total Penjualan</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $row_stok['total']; ?></h3>
                    <p>Stok Menipis</p>
                </div>
            </div>
        </div>
        <!-- Charts Section -->
        <div class="charts-grid">
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-line"></i> Penjualan Tahunan</h3>
                </div>
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
            
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-star"></i> Merk Terpopuler</h3>
                </div>
                <div class="chart-container">
                    <canvas id="brandChart"></canvas>
                </div>
            </div>
        </div>
        <!-- Recent Activity & Quick Actions -->
        <div class="charts-grid">
            <div class="activity-card">
                <div class="chart-header">
                    <h3><i class="fas fa-clock"></i> Transaksi Terbaru</h3>
                </div>
                <div class="activity-list">
                    <?php while($transaction = mysqli_fetch_assoc($recent_transactions)): ?>
                    <div class="activity-item">
                        <div class="activity-icon" style="background: var(--success);">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong><?php echo $transaction['merk'] . ' ' . $transaction['tipe']; ?></strong></p>
                            <p>Terjual <?php echo $transaction['jumlah']; ?> unit - Rp <?php echo number_format($transaction['total']); ?></p>
                            <div class="activity-time">
                                <i class="far fa-clock"></i> <?php echo date('d M Y', strtotime($transaction['tanggal'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    
                    <?php if (mysqli_num_rows($recent_transactions) == 0): ?>
                    <div class="activity-item">
                        <div class="activity-icon" style="background: var(--info);">
                            <i class="fas fa-info"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>Belum ada transaksi</strong></p>
                            <p>Mulai dengan melakukan transaksi pertama</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                </div>
                <div class="quick-actions">
                    <a href="inputdata.php" class="action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <p>Tambah Motor</p>
                    </a>
                    <a href="transaksi.php" class="action-btn">
                        <i class="fas fa-cash-register"></i>
                        <p>Buat Transaksi</p>
                    </a>
                    <a href="laporan.php" class="action-btn">
                        <i class="fas fa-file-pdf"></i>
                        <p>Lihat Laporan</p>
                    </a>
                    
                </div>
            </div>
        </div>
    </div>
    <script>
        // Mobile Menu Toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        function toggleMobileMenu() {
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
        }
        mobileMenuToggle.addEventListener('click', toggleMobileMenu);
        overlay.addEventListener('click', toggleMobileMenu);
        // Close menu when clicking on menu items (mobile)
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth <= 767) {
                    toggleMobileMenu();
                }
            });
        });
        // Update datetime
        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('datetime').textContent = now.toLocaleDateString('id-ID', options);
            document.getElementById('lastRefresh').textContent = 'Terakhir diperbarui: ' + now.toLocaleTimeString('id-ID');
        }
        setInterval(updateDateTime, 60000);
        updateDateTime();
        // Refresh Data Functionality
        document.getElementById('refreshData').addEventListener('click', function(e) {
            e.preventDefault();
            
            // Tampilkan loading state
            const refreshBtn = this;
            const originalHTML = refreshBtn.innerHTML;
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
            refreshBtn.style.pointerEvents = 'none';
            
            // Refresh halaman setelah delay kecil untuk menunjukkan feedback
            setTimeout(() => {
                window.location.reload();
            }, 800);
        });
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Penjualan (Juta Rupiah)',
                    data: [12, 19, 15, 25, 22, 30, 28, 32, 35, 40, 38, 45],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        // Brand Chart
        const brandCtx = document.getElementById('brandChart').getContext('2d');
        const brandChart = new Chart(brandCtx, {
            type: 'doughnut',
            data: {
                labels: ['Honda', 'Yamaha', 'Suzuki', 'Kawasaki', 'Lainnya'],
                datasets: [{
                    data: [35, 25, 20, 15, 5],
                    backgroundColor: [
                        '#667eea',
                        '#764ba2',
                        '#f093fb',
                        '#f5576c',
                        '#4fd1c7'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });
        // Responsive chart resize
        window.addEventListener('resize', function() {
            salesChart.resize();
            brandChart.resize();
        });
    </script>
</body>
</html>