<?php 
require_once '../config/config.php';
requireLogin();

$current_page = 'settings';
$page_title = 'Site Settings';

$message = '';
$message_type = '';

// Initialize settings table if it doesn't exist
try {
    $db->exec("CREATE TABLE IF NOT EXISTS settings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        setting_key VARCHAR(255) UNIQUE NOT NULL,
        setting_value TEXT,
        setting_type VARCHAR(50) DEFAULT 'text',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert default logo setting if it doesn't exist
    $stmt = $db->prepare("INSERT OR IGNORE INTO settings (setting_key, setting_value, setting_type) VALUES (?, ?, ?)");
    $stmt->execute(['site_logo', 'images/Logo/logo.png', 'file']);
    $stmt->execute(['site_name', 'Doniv marble', 'text']);
    $stmt->execute(['site_tagline', 'Premium Marble & Tiles Solutions', 'text']);
    
} catch (Exception $e) {
    $message = 'Error initializing settings: ' . $e->getMessage();
    $message_type = 'error';
}

// Handle form submission
if ($_POST) {
    if (isset($_POST['update_settings'])) {
        $site_name = sanitize($_POST['site_name'] ?? '');
        $site_tagline = sanitize($_POST['site_tagline'] ?? '');
        $current_logo = $_POST['current_logo'] ?? '';
        
        $logo_path = $current_logo; // Keep current logo by default
        
        // Handle logo upload
        if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] == 0) {
            $upload_result = uploadImage($_FILES['site_logo'], BASE_PATH . 'images/Logo/');
            if ($upload_result['success']) {
                // Delete old logo if it exists and is not the default
                if ($current_logo && $current_logo !== 'images/Logo/logo.png' && file_exists(BASE_PATH . $current_logo)) {
                    unlink(BASE_PATH . $current_logo);
                }
                $logo_path = 'images/Logo/' . $upload_result['filename'];
            } else {
                $message = $upload_result['message'];
                $message_type = 'error';
            }
        }
        
        if (empty($message)) {
            try {
                // Update settings
                $stmt = $db->prepare("UPDATE settings SET setting_value = ?, updated_at = CURRENT_TIMESTAMP WHERE setting_key = ?");
                $stmt->execute([$logo_path, 'site_logo']);
                $stmt->execute([$site_name, 'site_name']);
                $stmt->execute([$site_tagline, 'site_tagline']);
                
                $message = 'Settings updated successfully!';
                $message_type = 'success';
            } catch (Exception $e) {
                $message = 'Error updating settings: ' . $e->getMessage();
                $message_type = 'error';
            }
        }
    }
}

// Get current settings
$settings = [];
try {
    $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    $settings = [
        'site_logo' => 'images/Logo/logo.png',
        'site_name' => 'Doniv marble',
        'site_tagline' => 'Premium Marble & Tiles Solutions'
    ];
}

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Site Settings</h5>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                        <?php echo $message; ?>
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="current_logo" value="<?php echo htmlspecialchars($settings['site_logo'] ?? ''); ?>">
                        
                        <div class="form-group">
                            <label for="site_name">Site Name</label>
                            <input type="text" name="site_name" id="site_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="site_tagline">Site Tagline</label>
                            <input type="text" name="site_tagline" id="site_tagline" class="form-control" 
                                   value="<?php echo htmlspecialchars($settings['site_tagline'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="site_logo">Site Logo</label>
                            <input type="file" name="site_logo" id="site_logo" class="form-control-file" accept="image/*">
                            <small class="form-text text-muted">Recommended size: 200x60px. Supported formats: JPG, PNG, GIF, WebP</small>
                            
                            <?php if (!empty($settings['site_logo']) && file_exists(BASE_PATH . $settings['site_logo'])): ?>
                            <div class="mt-3">
                                <p><strong>Current Logo:</strong></p>
                                <img src="../<?php echo $settings['site_logo']; ?>" alt="Current Logo" style="max-height: 60px; border: 1px solid #ddd; padding: 10px; background: white;">
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="update_settings" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Logo Guidelines</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li><i class="fas fa-lightbulb text-warning"></i> <strong>Recommended size:</strong> 200x60px for best results</li>
                        <li><i class="fas fa-lightbulb text-warning"></i> <strong>Format:</strong> PNG with transparent background preferred</li>
                        <li><i class="fas fa-lightbulb text-warning"></i> <strong>File size:</strong> Keep under 500KB for faster loading</li>
                        <li><i class="fas fa-lightbulb text-warning"></i> <strong>Colors:</strong> Use colors that work on both light and dark backgrounds</li>
                        <li><i class="fas fa-lightbulb text-warning"></i> <strong>Text:</strong> Ensure text in logo is readable at small sizes</li>
                    </ul>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Preview</h6>
                </div>
                <div class="card-body text-center">
                    <div style="border: 1px solid #ddd; padding: 20px; background: #f8f9fa;">
                        <img src="../<?php echo $settings['site_logo'] ?? 'images/Logo/logo.png'; ?>" 
                             alt="Logo Preview" style="max-height: 60px;">
                        <div class="mt-2">
                            <h6 class="mb-1"><?php echo htmlspecialchars($settings['site_name'] ?? 'Doniv marble'); ?></h6>
                            <small class="text-muted"><?php echo htmlspecialchars($settings['site_tagline'] ?? 'Premium Marble & Tiles Solutions'); ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
