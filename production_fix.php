<?php
require_once 'config/config.php';

echo "<h2>Production Image Fix Utility</h2>";

if ($_POST['action'] ?? false) {
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    
    switch($_POST['action']) {
        case 'create_directories':
            $directories = [SERVICE_UPLOAD_DIR, GALLERY_UPLOAD_DIR, SLIDER_UPLOAD_DIR];
            foreach($directories as $dir) {
                if (!is_dir($dir)) {
                    if (mkdir($dir, 0755, true)) {
                        echo "<p>✅ Created directory: {$dir}</p>";
                    } else {
                        echo "<p>❌ Failed to create directory: {$dir}</p>";
                    }
                } else {
                    echo "<p>ℹ️ Directory already exists: {$dir}</p>";
                }
                
                // Set permissions
                if (is_dir($dir)) {
                    chmod($dir, 0755);
                    echo "<p>📝 Set permissions for: {$dir}</p>";
                }
            }
            break;
            
        case 'fix_permissions':
            $directories = [SERVICE_UPLOAD_DIR, GALLERY_UPLOAD_DIR, SLIDER_UPLOAD_DIR];
            foreach($directories as $dir) {
                if (is_dir($dir)) {
                    chmod($dir, 0755);
                    echo "<p>📝 Fixed permissions for: {$dir}</p>";
                    
                    // Fix file permissions too
                    $files = glob($dir . '*');
                    foreach($files as $file) {
                        if (is_file($file)) {
                            chmod($file, 0644);
                        }
                    }
                    echo "<p>📝 Fixed file permissions in: {$dir}</p>";
                }
            }
            break;
            
        case 'check_htaccess':
            $htaccess_content = '# Allow image access
<FilesMatch "\.(jpg|jpeg|png|gif|webp)$">
    Allow from all
    Require all granted
</FilesMatch>

# Prevent access to sensitive files
<FilesMatch "\.(db|sqlite|sqlite3)$">
    Deny from all
    Require all denied
</FilesMatch>';
            
            $upload_htaccess = UPLOAD_DIR . '.htaccess';
            if (file_put_contents($upload_htaccess, $htaccess_content)) {
                echo "<p>✅ Created .htaccess in uploads directory</p>";
            } else {
                echo "<p>❌ Failed to create .htaccess</p>";
            }
            break;
    }
    
    echo "</div>";
}

// Quick checks
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Quick Fixes</h3>";
echo "<form method='post' style='margin: 10px 0;'>";
echo "<input type='hidden' name='action' value='create_directories'>";
echo "<button type='submit' style='padding: 10px 15px; background: #007bff; color: white; border: none; border-radius: 3px; margin: 5px;'>Create Missing Directories</button>";
echo "</form>";

echo "<form method='post' style='margin: 10px 0;'>";
echo "<input type='hidden' name='action' value='fix_permissions'>";
echo "<button type='submit' style='padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 3px; margin: 5px;'>Fix Directory Permissions</button>";
echo "</form>";

echo "<form method='post' style='margin: 10px 0;'>";
echo "<input type='hidden' name='action' value='check_htaccess'>";
echo "<button type='submit' style='padding: 10px 15px; background: #ffc107; color: black; border: none; border-radius: 3px; margin: 5px;'>Create .htaccess for Images</button>";
echo "</form>";
echo "</div>";

// Common production issues and solutions
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Common Production Issues & Solutions</h3>";
echo "<ol>";
echo "<li><strong>Images not loading:</strong> Check if upload directories exist and have proper permissions (755)</li>";
echo "<li><strong>Path issues:</strong> Ensure BASE_PATH is correctly set for your server</li>";
echo "<li><strong>URL problems:</strong> Verify SITE_URL matches your domain</li>";
echo "<li><strong>File permissions:</strong> Upload directory should be 755, files should be 644</li>";
echo "<li><strong>Server configuration:</strong> Check if web server allows access to upload directories</li>";
echo "<li><strong>Database paths:</strong> Verify image paths in database are correct format</li>";
echo "</ol>";
echo "</div>";

// Manual checks
echo "<div style='background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Manual Checks to Perform</h3>";
echo "<ul>";
echo "<li>Verify upload directories exist: <code>" . UPLOAD_DIR . "</code></li>";
echo "<li>Check directory permissions: <code>chmod 755 uploads/</code></li>";
echo "<li>Test direct image access: Try accessing an image URL directly</li>";
echo "<li>Check server error logs for permission denials</li>";
echo "<li>Verify .htaccess doesn't block image access</li>";
echo "<li>Ensure images were actually uploaded to production server</li>";
echo "</ul>";
echo "</div>";

echo "<p><a href='production_debug.php' style='color: #007bff;'>← Back to Debug Info</a></p>";
?>
