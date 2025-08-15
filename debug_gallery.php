<?php
require_once 'config/config.php';

echo "<h2>Gallery Debug Information</h2>";

// Get all gallery items
$stmt = $db->prepare("SELECT * FROM gallery ORDER BY created_at DESC");
$stmt->execute();
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<p>Total gallery items found: " . count($gallery_items) . "</p>";

foreach($gallery_items as $item) {
    echo "<hr>";
    echo "<h3>Gallery ID: " . $item['id'] . " - " . htmlspecialchars($item['title']) . "</h3>";
    echo "<p><strong>Status:</strong> " . ($item['status'] ? 'Active' : 'Inactive') . "</p>";
    echo "<p><strong>Image Value:</strong> " . htmlspecialchars($item['image']) . "</p>";
    echo "<p><strong>Category:</strong> " . htmlspecialchars($item['category']) . "</p>";
    
    if (!empty($item['image'])) {
        // Test different path formats
        if (strpos($item['image'], 'images/') === 0) {
            // Old format
            $web_path = $item['image'];
            $file_path = $item['image'];
            echo "<p><strong>Format:</strong> Old images/ format</p>";
        } else if (strpos($item['image'], GALLERY_UPLOAD_DIR) === 0) {
            // Full path format
            $filename = basename($item['image']);
            $web_path = GALLERY_UPLOAD_URL . $filename;
            $file_path = $item['image'];
            echo "<p><strong>Format:</strong> Full path format</p>";
            echo "<p><strong>Extracted filename:</strong> " . $filename . "</p>";
        } else {
            // Just filename
            $web_path = GALLERY_UPLOAD_URL . $item['image'];
            $file_path = GALLERY_UPLOAD_DIR . $item['image'];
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
    
    echo "<p><strong>Created:</strong> " . $item['created_at'] . "</p>";
}

echo "<hr>";
echo "<h3>Directory Information</h3>";
echo "<p><strong>GALLERY_UPLOAD_DIR:</strong> " . GALLERY_UPLOAD_DIR . "</p>";
echo "<p><strong>GALLERY_UPLOAD_URL:</strong> " . GALLERY_UPLOAD_URL . "</p>";
echo "<p><strong>Directory exists:</strong> " . (is_dir(GALLERY_UPLOAD_DIR) ? 'YES' : 'NO') . "</p>";

if (is_dir(GALLERY_UPLOAD_DIR)) {
    $files = scandir(GALLERY_UPLOAD_DIR);
    echo "<p><strong>Files in gallery directory:</strong></p>";
    echo "<ul>";
    foreach($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>" . $file . " (" . filesize(GALLERY_UPLOAD_DIR . $file) . " bytes)</li>";
        }
    }
    echo "</ul>";
}
?>
