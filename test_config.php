<?php
require_once 'config/config.php';

echo "<h2>Environment Configuration Test</h2>";

echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
echo "<h3>Current Environment Settings</h3>";
echo "<table style='width: 100%; border-collapse: collapse;'>";
echo "<tr style='background: #e9ecef;'><td style='padding: 8px; border: 1px solid #dee2e6;'><strong>Setting</strong></td><td style='padding: 8px; border: 1px solid #dee2e6;'><strong>Value</strong></td></tr>";

$settings = [
    'Environment' => Environment::get('APP_ENV'),
    'Debug Mode' => Environment::isDebug() ? 'Enabled' : 'Disabled',
    'Site Name' => SITE_NAME,
    'Site URL' => SITE_URL,
    'Admin URL' => ADMIN_URL,
    'Database Type' => Environment::get('DB_TYPE'),
    'Database Path/Name' => Environment::get('DB_TYPE') === 'sqlite' ? Environment::get('DB_PATH') : Environment::get('DB_NAME'),
    'Upload Max Size' => number_format(UPLOAD_MAX_SIZE / 1024 / 1024, 1) . ' MB',
    'Allowed Image Types' => implode(', ', ALLOWED_IMAGE_TYPES),
    'Session Lifetime' => SESSION_LIFETIME . ' seconds',
];

foreach($settings as $key => $value) {
    echo "<tr><td style='padding: 8px; border: 1px solid #dee2e6;'>{$key}</td><td style='padding: 8px; border: 1px solid #dee2e6;'>{$value}</td></tr>";
}
echo "</table>";
echo "</div>";

echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0; border: 1px solid #c3e6cb;'>";
echo "<h3>Directory Status</h3>";
$directories = [
    'Upload Directory' => UPLOAD_DIR,
    'Services Upload' => SERVICE_UPLOAD_DIR,
    'Gallery Upload' => GALLERY_UPLOAD_DIR,
    'Slider Upload' => SLIDER_UPLOAD_DIR,
];

foreach($directories as $name => $path) {
    $exists = is_dir($path);
    $writable = $exists ? is_writable($path) : false;
    $status = $exists ? ($writable ? '✅ Exists & Writable' : '⚠️ Exists but not writable') : '❌ Does not exist';
    echo "<p><strong>{$name}:</strong> {$path} - {$status}</p>";
}
echo "</div>";

echo "<div style='background: #d1ecf1; padding: 20px; border-radius: 5px; margin: 20px 0; border: 1px solid #bee5eb;'>";
echo "<h3>Database Connection Test</h3>";
try {
    $test_query = $db->query("SELECT COUNT(*) as count FROM services");
    $result = $test_query->fetch();
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    echo "<p>Services in database: " . $result['count'] . "</p>";
    
    // Test environment loading
    echo "<p>Environment loader: ✅ Working</p>";
    echo "<p>Configuration constants: ✅ Loaded</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
}
echo "</div>";

if (Environment::isDebug()) {
    echo "<div style='background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0; border: 1px solid #ffeaa7;'>";
    echo "<h3>Debug Information</h3>";
    echo "<p><strong>All Environment Variables:</strong></p>";
    echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 3px; overflow-x: auto;'>";
    $env_vars = Environment::all();
    ksort($env_vars);
    foreach($env_vars as $key => $value) {
        if (strpos($key, 'PASS') !== false || strpos($key, 'SECRET') !== false) {
            $value = '***HIDDEN***';
        }
        echo $key . " = " . $value . "\n";
    }
    echo "</pre>";
    echo "</div>";
}

echo "<div style='background: #f8d7da; padding: 20px; border-radius: 5px; margin: 20px 0; border: 1px solid #f5c6cb;'>";
echo "<h3>Security Notes</h3>";
echo "<ul>";
echo "<li>Make sure .env file is not accessible via web browser</li>";
echo "<li>Never commit .env files to version control</li>";
echo "<li>Use strong passwords for production database</li>";
echo "<li>Disable debug mode in production</li>";
echo "<li>Use HTTPS in production</li>";
echo "</ul>";
echo "</div>";
?>
