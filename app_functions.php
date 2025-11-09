<?php
// app_functions.php - Utility functions untuk settings

function getAppSetting($name, $default = '') {
    global $conn;
    $result = mysqli_query($conn, "SELECT setting_value FROM app_settings WHERE setting_name = '$name'");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['setting_value'];
    }
    return $default;
}

function saveAppSetting($name, $value) {
    global $conn;
    $name = mysqli_real_escape_string($conn, $name);
    $value = mysqli_real_escape_string($conn, $value);
    
    $sql = "INSERT INTO app_settings (setting_name, setting_value) 
            VALUES ('$name', '$value') 
            ON DUPLICATE KEY UPDATE setting_value = '$value'";
    return mysqli_query($conn, $sql);
}

function getThemeStyles() {
    $theme = getAppSetting('theme', 'light');
    $primary_color = getAppSetting('primary_color', '#667eea');
    
    $styles = "
        <style>
        /* Dynamic Theme Styles */
        .theme-primary { 
            --primary: $primary_color !important;
            --secondary: #764ba2 !important;
        }
        
        .btn, .nav a, .table-header, .stat-icon.icon-primary,
        .menu-item.active, .menu-item:hover {
            background: linear-gradient(135deg, $primary_color, #764ba2) !important;
        }
        
        .btn:hover, .nav a:hover {
            background: linear-gradient(135deg, $primary_color, #5a3d84) !important;
        }
    ";
    
    // Dark theme styles
    if ($theme === 'dark') {
        $styles .= "
        body.theme-dark {
            background: #1a202c !important;
            color: #e2e8f0 !important;
        }
        body.theme-dark .header,
        body.theme-dark .form-card,
        body.theme-dark .stat-card,
        body.theme-dark .chart-card,
        body.theme-dark .activity-card,
        body.theme-dark .table-container {
            background: #2d3748 !important;
            color: #e2e8f0 !important;
            border-color: #4a5568 !important;
        }
        body.theme-dark .form-control {
            background: #4a5568 !important;
            border-color: #718096 !important;
            color: #e2e8f0 !important;
        }
        body.theme-dark .form-control:focus {
            background: #2d3748 !important;
            border-color: $primary_color !important;
        }
        body.theme-dark table, 
        body.theme-dark th, 
        body.theme-dark td {
            color: #e2e8f0 !important;
        }
        body.theme-dark th {
            background: #4a5568 !important;
        }
        body.theme-dark .nav a {
            background: #4a5568 !important;
        }
        body.theme-dark .nav a:hover {
            background: #5a6575 !important;
        }
        body.theme-dark .sidebar {
            background: linear-gradient(180deg, #2d3748, #4a5568) !important;
        }
        body.theme-dark .stat-card {
            background: #2d3748 !important;
        }
        body.theme-dark .alert {
            background: #4a5568 !important;
            color: #e2e8f0 !important;
        }
        ";
    }
    
    // Form mode styles
    $form_mode = getAppSetting('form_mode', 'standard');
    if ($form_mode === 'compact') {
        $styles .= "
        .form-compact .form-group {
            margin-bottom: 12px !important;
        }
        .form-compact .form-control {
            padding: 10px 12px !important;
            font-size: 0.9rem !important;
        }
        .form-compact .form-card {
            padding: 20px !important;
        }
        ";
    } elseif ($form_mode === 'wizard') {
        $styles .= "
        .form-wizard .form-step {
            display: none;
        }
        .form-wizard .form-step.active {
            display: block;
        }
        .wizard-progress {
            display: flex;
            margin-bottom: 20px;
            gap: 10px;
        }
        .wizard-step {
            flex: 1;
            text-align: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            font-weight: 500;
        }
        .wizard-step.active {
            background: $primary_color;
            color: white;
        }
        ";
    }
    
    $styles .= "</style>";
    
    return $styles;
}

function getBodyClass() {
    $theme = getAppSetting('theme', 'light');
    $form_mode = getAppSetting('form_mode', 'standard');
    
    $classes = ['theme-primary'];
    if ($theme === 'dark') {
        $classes[] = 'theme-dark';
    }
    if ($form_mode !== 'standard') {
        $classes[] = 'form-' . $form_mode;
    }
    
    return implode(' ', $classes);
}

function applyFormSettings() {
    $form_mode = getAppSetting('form_mode', 'standard');
    $notifications = getAppSetting('notifications', '1');
    $auto_save = getAppSetting('auto_save', '0');
    
    return [
        'form_mode' => $form_mode,
        'notifications' => $notifications,
        'auto_save' => $auto_save
    ];
}
?>