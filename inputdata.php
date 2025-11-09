<?php include('auth_check.php'); ?>
<?php include('koneksi.php'); ?>
<?php include('app_functions.php'); ?>

<?php
$success = '';
$error = '';
$edit_mode = false;
$edit_data = null;
// Handle Simpan Data Motor Baru
if (isset($_POST['simpan'])) {
    $merk = mysqli_real_escape_string($conn, $_POST['merk']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $sql = "INSERT INTO motor (merk, tipe, tahun, harga, stok)
            VALUES ('$merk', '$tipe', '$tahun', '$harga', '$stok')";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Data motor berhasil disimpan!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Edit Data Motor
if (isset($_POST['update'])) {
    $id_motor = mysqli_real_escape_string($conn, $_POST['id_motor']);
    $merk = mysqli_real_escape_string($conn, $_POST['merk']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $sql = "UPDATE motor SET merk='$merk', tipe='$tipe', tahun='$tahun', harga='$harga', stok='$stok'
            WHERE id_motor='$id_motor'";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Data motor berhasil diupdate!";
        $edit_mode = false;
        $edit_data = null;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Batal Edit
if (isset($_POST['batal'])) {
    $edit_mode = false;
    $edit_data = null;
}

// Handle Mode Edit (ketika tombol edit diklik)
if (isset($_GET['edit'])) {
    $id_edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM motor WHERE id_motor='$id_edit'");
    if (mysqli_num_rows($result) == 1) {
        $edit_mode = true;
        $edit_data = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Motor - JB Motor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <?php echo getThemeStyles(); ?>
    <style>
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.3s ease;
        }
        
        .btn-edit:hover {
            background: linear-gradient(135deg, #eab308, #b45309);
            transform: translateY(-1px);
        }
        
        .edit-notice {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn-batal {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-batal:hover {
            background: linear-gradient(135deg, #4b5563, #374151);
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="<?php echo getBodyClass(); ?>">
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-motorcycle"></i>
                <div>
                    <h1>JB Motor</h1>
                    <p><?php echo $edit_mode ? 'Edit Data Motor' : 'Input Data Motor Baru'; ?></p>
                </div>
            </div>
            
            <div class="nav">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="inputdata.php" class="active"><i class="fas fa-plus-circle"></i> Input Motor</a>
                <a href="transaksi.php"><i class="fas fa-shopping-cart"></i> Transaksi</a>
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

        <?php if ($edit_mode): ?>
            <div class="edit-notice">
                <i class="fas fa-edit"></i> MODE EDIT - Sedang mengedit data motor:
                <strong><?php echo $edit_data['merk'] . ' ' . $edit_data['tipe']; ?></strong>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <div class="form-card">
                <h2>
                    <i class="fas <?php echo $edit_mode ? 'fa-edit' : 'fa-plus-circle'; ?>"></i>
                    <?php echo $edit_mode ? 'Edit Data Motor' : 'Tambah Motor Baru'; ?>
                </h2>
                
                <form method="POST" action="">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id_motor" value="<?php echo $edit_data['id_motor']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="merk"><i class="fas fa-tag"></i> Merk Motor</label>
                        <input type="text" id="merk" name="merk" class="form-control"
                               placeholder="Contoh: Honda, Yamaha, Suzuki"
                               value="<?php echo $edit_mode ? $edit_data['merk'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="tipe"><i class="fas fa-bars"></i> Tipe Motor</label>
                        <input type="text" id="tipe" name="tipe" class="form-control"
                               placeholder="Contoh: Beat, NMAX, Satria"
                               value="<?php echo $edit_mode ? $edit_data['tipe'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="tahun"><i class="fas fa-calendar"></i> Tahun</label>
                        <input type="number" id="tahun" name="tahun" class="form-control"
                               placeholder="Contoh: 2023" min="2000" max="2030"
                               value="<?php echo $edit_mode ? $edit_data['tahun'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="harga"><i class="fas fa-money-bill-wave"></i> Harga</label>
                        <input type="number" id="harga" name="harga" class="form-control"
                               placeholder="Contoh: 15000000" min="0"
                               value="<?php echo $edit_mode ? $edit_data['harga'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="stok"><i class="fas fa-boxes"></i> Stok</label>
                        <input type="number" id="stok" name="stok" class="form-control"
                               placeholder="Contoh: 5" min="0"
                               value="<?php echo $edit_mode ? $edit_data['stok'] : ''; ?>" required>
                    </div>
                    <div class="form-actions">
                        <?php if ($edit_mode): ?>
                            <button type="submit" name="update" class="btn btn-success">
                                <i class="fas fa-save"></i> Update Data Motor
                            </button>
                            <button type="submit" name="batal" class="btn-batal">
                                <i class="fas fa-times"></i> Batal Edit
                            </button>
                        <?php else: ?>
                            <button type="submit" name="simpan" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Data Motor
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="form-card">
                <h2><i class="fas fa-info-circle"></i> Panduan Input</h2>
                <div style="color: #666; line-height: 1.6;">
                    <p><strong>Tips mengisi form:</strong></p>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li>Isi merk motor dengan nama brand (Honda, Yamaha, dll)</li>
                        <li>Tipe motor adalah model spesifik (Beat, Vario, NMAX)</li>
                        <li>Tahun produksi antara 2000-2030</li>
                        <li>Harga dalam Rupiah (tanpa titik)</li>
                        <li>Stok adalah jumlah unit yang tersedia</li>
                    </ul>
                    
                    <?php if (!$edit_mode): ?>
                    <div style="background: #f0f9ff; padding: 15px; border-radius: 8px; margin-top: 20px; border-left: 4px solid var(--primary);">
                        <p><strong>Contoh data:</strong></p>
                        <p>Merk: Honda<br>Tipe: Beat<br>Tahun: 2023<br>Harga: 15000000<br>Stok: 5</p>
                    </div>
                    <?php else: ?>
                    <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-top: 20px; border-left: 4px solid var(--warning);">
                        <p><strong>Mode Edit Aktif:</strong></p>
                        <p>Anda sedang mengedit data motor. Perubahan akan langsung tersimpan di database.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-list"></i> Daftar Motor Tersedia</h3>
                <span class="btn">
                    <i class="fas fa-motorcycle"></i>
                    <?php
                    $total = mysqli_query($conn, "SELECT COUNT(*) as total FROM motor");
                    $row = mysqli_fetch_assoc($total);
                    echo $row['total'] . ' Motor';
                    ?>
                </span>
            </div>
            
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Merk</th>
                            <th>Tipe</th>
                            <th>Tahun</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM motor ORDER BY id_motor DESC");
                        while ($row = mysqli_fetch_assoc($result)) {
                            $stok_class = $row['stok'] < 3 ? 'stok-low' : '';
                            echo "<tr>
                                    <td>{$row['id_motor']}</td>
                                    <td><strong>{$row['merk']}</strong></td>
                                    <td>{$row['tipe']}</td>
                                    <td>{$row['tahun']}</td>
                                    <td>Rp " . number_format($row['harga']) . "</td>
                                    <td class='$stok_class'>{$row['stok']} unit</td>
                                    <td>
                                        <div class='action-buttons'>
                                            <a href='inputdata.php?edit={$row['id_motor']}' class='btn-edit'>
                                                <i class='fas fa-edit'></i> Edit
                                            </a>
                                        </div>
                                    </td>
                                  </tr>";
                        }
                        
                        if (mysqli_num_rows($result) == 0) {
                            echo "<tr><td colspan='7' style='text-align: center; padding: 30px; color: #666;'>
                                    <i class='fas fa-info-circle' style='font-size: 2rem; margin-bottom: 10px; display: block;'></i>
                                    Belum ada data motor. Silakan tambah data motor baru.
                                  </td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Validasi form
        document.querySelector('form').addEventListener('submit', function(e) {
            const tahun = document.getElementById('tahun').value;
            const harga = document.getElementById('harga').value;
            const stok = document.getElementById('stok').value;
            
            if (tahun < 2000 || tahun > 2030) {
                e.preventDefault();
                alert('Tahun harus antara 2000-2030');
                return false;
            }
            
            if (harga < 0 || stok < 0) {
                e.preventDefault();
                alert('Harga dan stok tidak boleh negatif');
                return false;
            }
        });

        // Auto scroll ke form ketika mode edit
        <?php if ($edit_mode): ?>
        window.addEventListener('load', function() {
            document.querySelector('.form-container').scrollIntoView({
                behavior: 'smooth'
            });
        });
        <?php endif; ?>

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