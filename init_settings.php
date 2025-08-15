<?php
require_once 'config/config.php';

// Create settings table if it doesn't exist
$db->exec('CREATE TABLE IF NOT EXISTS settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setting_key TEXT UNIQUE NOT NULL,
    setting_value TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
)');

// Insert default settings if they don't exist
$defaults = [
    ['site_name', 'Doniv marble'],
    ['site_logo', 'images/Logo/logo.png'],
    ['site_tagline', 'Premium Marble & Tiles'],
    ['site_description', 'Leading supplier of premium marble and tiles with exceptional quality and service.']
];

foreach ($defaults as $setting) {
    $stmt = $db->prepare('INSERT OR IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)');
    $stmt->execute($setting);
}

echo 'Settings table created and default values inserted successfully!';
?>
