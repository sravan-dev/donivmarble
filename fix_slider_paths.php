<?php
// Fix slider image paths - convert full paths to filenames only
require_once 'config/config.php';

echo "Starting slider path fix...\n";

try {
    // Get all slider records
    $stmt = $db->prepare("SELECT id, background_image, background_video FROM slider");
    $stmt->execute();
    $slides = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $updated_count = 0;
    
    foreach ($slides as $slide) {
        $update_needed = false;
        $new_image = $slide['background_image'];
        $new_video = $slide['background_video'];
        
        // Fix background image path
        if (!empty($slide['background_image'])) {
            if (strpos($slide['background_image'], '/') !== false || strpos($slide['background_image'], '\\') !== false) {
                // It's a full path, extract filename
                $new_image = basename($slide['background_image']);
                $update_needed = true;
                echo "Converting image path: {$slide['background_image']} -> {$new_image}\n";
            }
        }
        
        // Fix background video path
        if (!empty($slide['background_video'])) {
            if (strpos($slide['background_video'], '/') !== false || strpos($slide['background_video'], '\\') !== false) {
                // It's a full path, extract filename
                $new_video = basename($slide['background_video']);
                $update_needed = true;
                echo "Converting video path: {$slide['background_video']} -> {$new_video}\n";
            }
        }
        
        // Update if needed
        if ($update_needed) {
            $update_stmt = $db->prepare("UPDATE slider SET background_image = ?, background_video = ? WHERE id = ?");
            if ($update_stmt->execute([$new_image, $new_video, $slide['id']])) {
                $updated_count++;
                echo "Updated slide ID {$slide['id']}\n";
            } else {
                echo "Failed to update slide ID {$slide['id']}\n";
            }
        }
    }
    
    echo "\nCompleted! Updated {$updated_count} slider records.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
