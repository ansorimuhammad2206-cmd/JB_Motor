<?php
include('koneksi.php');

function getSetting($key, $default = '') {
    global $conn;
    $result = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = '$key'");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['setting_value'];
    }
    return $default;
}

// Get all settings
$settings = [
    'tema' => getSetting('tema', 'light'),
    'warna_primary' => getSetting('warna_primary', '#667eea'),
    'mode_form' => getSetting('mode_form', 'standard'),
    'notifikasi' => getSetting('notifikasi', '1'),
    'auto_save' => getSetting('auto_save', '0')
];

header('Content-Type: application/json');
echo json_encode($settings);
?>