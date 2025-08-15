<?php
require_once 'config/config.php';

echo "<h2>Services Debug Information</h2>";

// Get all services
$stmt = $db->prepare("SELECT * FROM services");
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<p>Total services found: " . count($services) . "</p>";

foreach($services as $service) {
    echo "<hr>";
    echo "<h3>Service ID: " . $service['id'] . " - " . htmlspecialchars($service['title']) . "</h3>";
    echo "<p><strong>Status:</strong> " . ($service['status'] ? 'Active' : 'Inactive') . "</p>";
    echo "<p><strong>Image Value:</strong> " . htmlspecialchars($service['image']) . "</p>";
    echo "<p><strong>Icon:</strong> " . htmlspecialchars($service['icon']) . "</p>";
    
    if (!empty($service['image'])) {
        // Test different path formats
        if (strpos($service['image'], 'images/') === 0) {
            // Old format
            $web_path = $service['image'];
            $file_path = $service['image'];
            echo "<p><strong>Format:</strong> Old images/ format</p>";
        } else if (strpos($service['image'], SERVICE_UPLOAD_DIR) === 0) {
            // Full path format
            $filename = basename($service['image']);
            $web_path = SERVICE_UPLOAD_URL . $filename;
            $file_path = $service['image'];
            echo "<p><strong>Format:</strong> Full path format</p>";
            echo "<p><strong>Extracted filename:</strong> " . $filename . "</p>";
        } else {
            // Just filename
            $web_path = SERVICE_UPLOAD_URL . $service['image'];
            $file_path = SERVICE_UPLOAD_DIR . $service['image'];
            echo "<p><strong>Format:</strong> Filename only</p>";
        }
        
        echo "<p><strong>Web Path:</strong> " . $web_path . "</p>";
        echo "<p><strong>File Path:</strong> " . $file_path . "</p>";
        echo "<p><strong>File Exists:</strong> " . (file_exists($file_path) ? 'YES' : 'NO') . "</p>";
        
        if (file_exists($file_path)) {
            echo "<p><strong>File Size:</strong> " . filesize($file_path) . " bytes</p>";
            echo "<p><strong>Preview:</strong></p>";
            echo "<img src='" . $web_path . "' style='max-width: 200px; height: auto; border: 1px solid #ccc;' alt='Preview'>";
        }
    }
    
    echo "<p><strong>Created:</strong> " . $service['created_at'] . "</p>";
}

echo "<hr>";
echo "<h3>Directory Information</h3>";
echo "<p><strong>SERVICE_UPLOAD_DIR:</strong> " . SERVICE_UPLOAD_DIR . "</p>";
echo "<p><strong>SERVICE_UPLOAD_URL:</strong> " . SERVICE_UPLOAD_URL . "</p>";
echo "<p><strong>Directory exists:</strong> " . (is_dir(SERVICE_UPLOAD_DIR) ? 'YES' : 'NO') . "</p>";

if (is_dir(SERVICE_UPLOAD_DIR)) {
    $files = scandir(SERVICE_UPLOAD_DIR);
    echo "<p><strong>Files in services directory:</strong></p>";
    echo "<ul>";
    foreach($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>" . $file . " (" . filesize(SERVICE_UPLOAD_DIR . $file) . " bytes)</li>";
        }
    }
    echo "</ul>";
}
?>
