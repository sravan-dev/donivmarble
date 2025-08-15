<!DOCTYPE html>
<html>
<head>
    <title>Slider Image Test</title>
</head>
<body>
    <h2>Testing Slider Images</h2>
    
    <?php
    require_once 'config/config.php';
    
    // Get slider images
    $stmt = $db->prepare("SELECT * FROM slider");
    $stmt->execute();
    $slides = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($slides as $slide) {
        echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 10px;'>";
        echo "<h3>" . htmlspecialchars($slide['title']) . "</h3>";
        echo "<p><strong>DB Image Value:</strong> " . htmlspecialchars($slide['background_image']) . "</p>";
        
        if ($slide['background_image']) {
            // Test different path combinations
            $test_paths = [
                $slide['background_image'], // Direct value
                'uploads/slider/' . $slide['background_image'], // New format
                SLIDER_UPLOAD_URL . $slide['background_image'], // Using constant
            ];
            
            foreach($test_paths as $index => $test_path) {
                echo "<p><strong>Test Path " . ($index + 1) . ":</strong> " . htmlspecialchars($test_path) . "</p>";
                echo "<img src='" . $test_path . "' style='width: 150px; height: 100px; object-fit: cover; margin: 5px; border: 1px solid #999;' ";
                echo "onerror=\"this.style.border='2px solid red'; this.alt='FAILED: " . $test_path . "';\" ";
                echo "onload=\"this.style.border='2px solid green';\" ";
                echo "alt='Testing: " . $test_path . "'>";
            }
        }
        echo "</div>";
    }
    ?>
    
    <h3>Constants Info:</h3>
    <p><strong>SLIDER_UPLOAD_URL:</strong> <?php echo SLIDER_UPLOAD_URL; ?></p>
    <p><strong>SLIDER_UPLOAD_DIR:</strong> <?php echo SLIDER_UPLOAD_DIR; ?></p>
    
    <h3>Direct File Listing:</h3>
    <?php
    if (is_dir(SLIDER_UPLOAD_DIR)) {
        $files = scandir(SLIDER_UPLOAD_DIR);
        foreach($files as $file) {
            if ($file != '.' && $file != '..') {
                echo "<p>File: " . $file . " - ";
                echo "<img src='" . SLIDER_UPLOAD_URL . $file . "' style='width: 100px; height: 60px; object-fit: cover;' ";
                echo "onerror=\"this.style.border='1px solid red';\" ";
                echo "onload=\"this.style.border='1px solid green';\">";
                echo "</p>";
            }
        }
    }
    ?>
</body>
</html>
