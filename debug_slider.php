<?php
require_once 'config/config.php';

echo "<h2>Slider Debug Information</h2>";

// Get all slides
$stmt = $db->prepare("SELECT * FROM slider");
$stmt->execute();
$slides = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<p>Total slides found: " . count($slides) . "</p>";

foreach($slides as $slide) {
    echo "<hr>";
    echo "<h3>Slide ID: " . $slide['id'] . " - " . htmlspecialchars($slide['title']) . "</h3>";
    echo "<p><strong>Status:</strong> " . ($slide['status'] ? 'Active' : 'Inactive') . "</p>";
    echo "<p><strong>Background Image:</strong> " . htmlspecialchars($slide['background_image']) . "</p>";
    
    if (!empty($slide['background_image'])) {
        // Check both path formats
        if (strpos($slide['background_image'], '/') !== false || strpos($slide['background_image'], '\\') !== false) {
            // Old format
            $image_web_path = $slide['background_image'];
            $image_file_path = $slide['background_image'];
        } else {
            // New format
            $image_web_path = SLIDER_UPLOAD_URL . $slide['background_image'];
            $image_file_path = SLIDER_UPLOAD_DIR . $slide['background_image'];
        }
        
        echo "<p><strong>Web Path:</strong> " . $image_web_path . "</p>";
        echo "<p><strong>File Path:</strong> " . $image_file_path . "</p>";
        echo "<p><strong>File Exists:</strong> " . (file_exists($image_file_path) ? 'YES' : 'NO') . "</p>";
        
        if (file_exists($image_file_path)) {
            echo "<p><strong>File Size:</strong> " . filesize($image_file_path) . " bytes</p>";
            echo "<p><strong>Preview:</strong></p>";
            echo "<img src='" . $image_web_path . "' style='max-width: 300px; height: auto; border: 1px solid #ccc;' alt='Preview'>";
        }
    }
    
    echo "<p><strong>Created:</strong> " . $slide['created_at'] . "</p>";
}

echo "<hr>";
echo "<h3>Directory Information</h3>";
echo "<p><strong>SLIDER_UPLOAD_DIR:</strong> " . SLIDER_UPLOAD_DIR . "</p>";
echo "<p><strong>SLIDER_UPLOAD_URL:</strong> " . SLIDER_UPLOAD_URL . "</p>";
echo "<p><strong>Directory exists:</strong> " . (is_dir(SLIDER_UPLOAD_DIR) ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Directory writable:</strong> " . (is_writable(SLIDER_UPLOAD_DIR) ? 'YES' : 'NO') . "</p>";

if (is_dir(SLIDER_UPLOAD_DIR)) {
    $files = scandir(SLIDER_UPLOAD_DIR);
    echo "<p><strong>Files in slider directory:</strong></p>";
    echo "<ul>";
    foreach($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>" . $file . " (" . filesize(SLIDER_UPLOAD_DIR . $file) . " bytes)</li>";
        }
    }
    echo "</ul>";
}
?>
