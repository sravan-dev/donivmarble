<?php
// Start session
session_start();

// Load environment configuration
require_once __DIR__ . '/Environment.php';
Environment::load();

// Define base path
define('BASE_PATH', dirname(__DIR__) . '/');

// Include database
require_once __DIR__ . '/database.php';

// Initialize database
$database = new Database();
$db = $database->getConnection();

// Site configuration from environment
define('SITE_NAME', Environment::get('SITE_NAME', 'Doniv marble'));
define('SITE_URL', Environment::get('SITE_URL', 'http://localhost/doniv/'));
define('ADMIN_URL', Environment::get('ADMIN_URL', 'http://localhost/doniv/admin/'));

// Upload directories - using absolute paths
define('UPLOAD_DIR', BASE_PATH . Environment::get('UPLOAD_BASE_DIR', 'uploads/'));
define('SERVICE_UPLOAD_DIR', BASE_PATH . Environment::get('SERVICE_UPLOAD_DIR', 'uploads/services/'));
define('GALLERY_UPLOAD_DIR', BASE_PATH . Environment::get('GALLERY_UPLOAD_DIR', 'uploads/gallery/'));
define('SLIDER_UPLOAD_DIR', BASE_PATH . Environment::get('SLIDER_UPLOAD_DIR', 'uploads/slider/'));

// Web URL paths for uploads (relative to web root)
define('UPLOAD_URL', Environment::get('UPLOAD_BASE_DIR', 'uploads/'));
define('SERVICE_UPLOAD_URL', Environment::get('SERVICE_UPLOAD_DIR', 'uploads/services/'));
define('GALLERY_UPLOAD_URL', Environment::get('GALLERY_UPLOAD_DIR', 'uploads/gallery/'));
define('SLIDER_UPLOAD_URL', Environment::get('SLIDER_UPLOAD_DIR', 'uploads/slider/'));

// Security settings from environment
define('SESSION_LIFETIME', Environment::get('SESSION_LIFETIME', 3600));
define('UPLOAD_MAX_SIZE', Environment::get('UPLOAD_MAX_SIZE', 5242880)); // 5MB
define('ALLOWED_IMAGE_TYPES', explode(',', Environment::get('ALLOWED_IMAGE_TYPES', 'jpg,jpeg,png,gif,webp')));

// Debug mode
define('DEBUG_MODE', Environment::isDebug());

// Create upload directories if they don't exist
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
if (!is_dir(SERVICE_UPLOAD_DIR)) {
    mkdir(SERVICE_UPLOAD_DIR, 0755, true);
}
if (!is_dir(GALLERY_UPLOAD_DIR)) {
    mkdir(GALLERY_UPLOAD_DIR, 0755, true);
}
if (!is_dir(SLIDER_UPLOAD_DIR)) {
    mkdir(SLIDER_UPLOAD_DIR, 0755, true);
}

// Helper functions
function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(ADMIN_URL . 'login.php');
    }
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function uploadImage($file, $upload_dir) {
    $max_size = UPLOAD_MAX_SIZE;
    
    // Create allowed mime types array from environment
    $allowed_extensions = ALLOWED_IMAGE_TYPES;
    $allowed_types = [];
    foreach($allowed_extensions as $ext) {
        switch(strtolower($ext)) {
            case 'jpg':
            case 'jpeg':
                $allowed_types[] = 'image/jpeg';
                break;
            case 'png':
                $allowed_types[] = 'image/png';
                break;
            case 'gif':
                $allowed_types[] = 'image/gif';
                break;
            case 'webp':
                $allowed_types[] = 'image/webp';
                break;
        }
    }
    $allowed_types = array_unique($allowed_types);
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File size too large. Maximum 5MB allowed.'];
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
    } else {
        return ['success' => false, 'message' => 'Failed to upload file.'];
    }
}

function deleteImage($filepath) {
    if (file_exists($filepath)) {
        unlink($filepath);
    }
}

// Helper function to get web URL from filename or path
function getWebPath($filename_or_path, $upload_url) {
    if (empty($filename_or_path)) {
        return '';
    }
    
    // If it's already a web path (contains / or http), return as is
    if (strpos($filename_or_path, 'http') === 0 || strpos($filename_or_path, '/') === 0) {
        return $filename_or_path;
    }
    
    // If it contains path separators, it's likely a full system path - extract filename
    if (strpos($filename_or_path, '/') !== false || strpos($filename_or_path, '\\') !== false) {
        $filename_or_path = basename($filename_or_path);
    }
    
    // Return as web URL
    return $upload_url . $filename_or_path;
}

// Helper function to get system path from filename or path
function getSystemPath($filename_or_path, $upload_dir) {
    if (empty($filename_or_path)) {
        return '';
    }
    
    // If it's already a full system path, return as is
    if (strpos($filename_or_path, '/') !== false || strpos($filename_or_path, '\\') !== false) {
        return $filename_or_path;
    }
    
    // Return as system path
    return $upload_dir . $filename_or_path;
}

// Helper function to get site settings
function getSetting($key, $default = '') {
    global $db;
    try {
        $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetchColumn();
        return $result !== false ? $result : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Helper function to get all site settings
function getAllSettings() {
    global $db;
    $settings = [];
    try {
        $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    } catch (Exception $e) {
        // Return default settings if table doesn't exist
        $settings = [
            'site_logo' => 'images/Logo/logo.png',
            'site_name' => 'Doniv marble',
            'site_tagline' => 'Premium Marble & Tiles Solutions'
        ];
    }
    return $settings;
}
?>
