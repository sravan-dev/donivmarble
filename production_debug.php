<?php
require_once 'config/config.php';

echo "<h2>Production Image Debug</h2>";

// Environment check
echo "<div style='background: " . (Environment::isProduction() ? '#d4edda' : '#fff3cd') . "; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Environment Status</h3>";
echo "<p><strong>Environment:</strong> " . Environment::get('APP_ENV') . "</p>";
echo "<p><strong>Debug Mode:</strong> " . (Environment::isDebug() ? 'Enabled' : 'Disabled') . "</p>";
echo "<p><strong>Site URL:</strong> " . SITE_URL . "</p>";
echo "</div>";

// Check upload directories
echo "<div style='background: #e9ecef; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Upload Directory Status</h3>";
$directories = [
    'Base Upload' => UPLOAD_DIR,
    'Services' => SERVICE_UPLOAD_DIR,
    'Gallery' => GALLERY_UPLOAD_DIR,
    'Slider' => SLIDER_UPLOAD_DIR
];

foreach($directories as $name => $path) {
    $exists = is_dir($path);
    $writable = $exists ? is_writable($path) : false;
    $status = $exists ? ($writable ? '✅' : '⚠️') : '❌';
    
    echo "<p><strong>{$name}:</strong> {$path} {$status}</p>";
    
    if ($exists) {
        $files = scandir($path);
        $fileCount = count($files) - 2; // Exclude . and ..
        echo "<p style='margin-left: 20px; font-size: 0.9em; color: #666;'>Files: {$fileCount}</p>";
        
        // Show first few files as examples
        if ($fileCount > 0) {
            echo "<p style='margin-left: 20px; font-size: 0.8em; color: #888;'>Examples: ";
            $count = 0;
            foreach($files as $file) {
                if ($file !== '.' && $file !== '..' && $count < 3) {
                    echo $file . " ";
                    $count++;
                }
            }
            echo "</p>";
        }
    }
}
echo "</div>";

// Check web URLs
echo "<div style='background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Web URL Configuration</h3>";
$urls = [
    'Base Upload URL' => UPLOAD_URL,
    'Services URL' => SERVICE_UPLOAD_URL,
    'Gallery URL' => GALLERY_UPLOAD_URL,
    'Slider URL' => SLIDER_UPLOAD_URL
];

foreach($urls as $name => $url) {
    echo "<p><strong>{$name}:</strong> {$url}</p>";
}
echo "</div>";

// Test actual images from database
echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Database Image Test</h3>";

// Test services
$stmt = $db->prepare("SELECT id, title, image FROM services WHERE status = 1 LIMIT 3");
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h4>Services Images:</h4>";
foreach($services as $service) {
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 5px 0; border-radius: 3px;'>";
    echo "<p><strong>Service:</strong> " . htmlspecialchars($service['title']) . "</p>";
    echo "<p><strong>DB Path:</strong> " . htmlspecialchars($service['image']) . "</p>";
    
    // Test our path logic
    if (!empty($service['image'])) {
        if (strpos($service['image'], 'images/') === 0) {
            $web_path = $service['image'];
            $file_path = $service['image'];
            $format = "Old images/ format";
        } else if (strpos($service['image'], SERVICE_UPLOAD_DIR) === 0) {
            $filename = basename($service['image']);
            $web_path = SERVICE_UPLOAD_URL . $filename;
            $file_path = $service['image'];
            $format = "Full path format";
        } else {
            $web_path = SERVICE_UPLOAD_URL . $service['image'];
            $file_path = SERVICE_UPLOAD_DIR . $service['image'];
            $format = "Filename only";
        }
        
        echo "<p><strong>Format:</strong> {$format}</p>";
        echo "<p><strong>Web Path:</strong> {$web_path}</p>";
        echo "<p><strong>File Path:</strong> {$file_path}</p>";
        echo "<p><strong>File Exists:</strong> " . (file_exists($file_path) ? 'YES ✅' : 'NO ❌') . "</p>";
        
        if (file_exists($file_path)) {
            echo "<p><strong>File Size:</strong> " . number_format(filesize($file_path)) . " bytes</p>";
            echo "<img src='{$web_path}' style='max-width: 100px; height: auto; border: 1px solid #ccc;' alt='Test'>";
        }
    }
    echo "</div>";
}

// Test gallery
$stmt = $db->prepare("SELECT id, title, image FROM gallery WHERE status = 1 LIMIT 2");
$stmt->execute();
$galleries = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h4>Gallery Images:</h4>";
foreach($galleries as $gallery) {
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 5px 0; border-radius: 3px;'>";
    echo "<p><strong>Gallery:</strong> " . htmlspecialchars($gallery['title']) . "</p>";
    echo "<p><strong>DB Path:</strong> " . htmlspecialchars($gallery['image']) . "</p>";
    
    // Test gallery path logic
    if (!empty($gallery['image'])) {
        if (strpos($gallery['image'], 'images/') === 0) {
            $web_path = $gallery['image'];
            $file_path = $gallery['image'];
            $format = "Old images/ format";
        } else if (strpos($gallery['image'], GALLERY_UPLOAD_DIR) === 0) {
            $filename = basename($gallery['image']);
            $web_path = GALLERY_UPLOAD_URL . $filename;
            $file_path = $gallery['image'];
            $format = "Full path format";
        } else {
            $web_path = GALLERY_UPLOAD_URL . $gallery['image'];
            $file_path = GALLERY_UPLOAD_DIR . $gallery['image'];
            $format = "Filename only";
        }
        
        echo "<p><strong>Format:</strong> {$format}</p>";
        echo "<p><strong>Web Path:</strong> {$web_path}</p>";
        echo "<p><strong>File Path:</strong> {$file_path}</p>";
        echo "<p><strong>File Exists:</strong> " . (file_exists($file_path) ? 'YES ✅' : 'NO ❌') . "</p>";
        
        if (file_exists($file_path)) {
            echo "<p><strong>File Size:</strong> " . number_format(filesize($file_path)) . " bytes</p>";
            echo "<img src='{$web_path}' style='max-width: 100px; height: auto; border: 1px solid #ccc;' alt='Test'>";
        }
    }
    echo "</div>";
}
echo "</div>";

// Server info
echo "<div style='background: #fff; padding: 15px; border-radius: 5px; margin: 10px 0; border: 1px solid #ddd;'>";
echo "<h3>Server Information</h3>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Script Path:</strong> " . __FILE__ . "</p>";
echo "<p><strong>BASE_PATH:</strong> " . BASE_PATH . "</p>";
echo "<p><strong>Current Working Directory:</strong> " . getcwd() . "</p>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "</div>";
?>
