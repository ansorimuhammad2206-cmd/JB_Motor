<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "jbmotor";

// Koneksi ke MySQL
$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("Koneksi MySQL gagal: " . mysqli_connect_error());
}

// Buat database jika belum ada
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $database";
if (mysqli_query($conn, $sql_create_db)) {
    mysqli_select_db($conn, $database);
} else {
    die("Error membuat database: " . mysqli_error($conn));
}

// Buat tabel motor
$sql_motor = "CREATE TABLE IF NOT EXISTS motor (
    id_motor INT AUTO_INCREMENT PRIMARY KEY,
    merk VARCHAR(100) NOT NULL,
    tipe VARCHAR(100) NOT NULL,
    tahun INT NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL
)";
mysqli_query($conn, $sql_motor);

// Buat tabel transaksi
$sql_transaksi = "CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_motor INT,
    tanggal DATE NOT NULL,
    jumlah INT NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_motor) REFERENCES motor(id_motor)
)";
mysqli_query($conn, $sql_transaksi);

// Buat tabel users untuk login
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_users);

// Buat tabel settings untuk pengaturan tema
$sql_settings = "CREATE TABLE IF NOT EXISTS app_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(100) UNIQUE NOT NULL,
    setting_value VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_settings);

// Insert default settings jika belum ada
$default_settings = [
    'theme' => 'light',
    'primary_color' => '#667eea',
    'form_mode' => 'standard',
    'notifications' => '1',
    'auto_save' => '0'
];

foreach ($default_settings as $name => $value) {
    $check = mysqli_query($conn, "SELECT id FROM app_settings WHERE setting_name = '$name'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO app_settings (setting_name, setting_value) VALUES ('$name', '$value')");
    }
}

// Buat user default jika belum ada
$check_user = mysqli_query($conn, "SELECT id FROM users WHERE username='admin'");
if (mysqli_num_rows($check_user) == 0) {
    $password_hash = password_hash('password123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('admin', '$password_hash', 'admin')");
    
    $password_hash = password_hash('password123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('staff', '$password_hash', 'staff')");
}
?>