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
<?php include('auth_check.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JB Motor - <?php echo $page_title ?? 'Dashboard'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>