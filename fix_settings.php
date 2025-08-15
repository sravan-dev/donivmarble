<?php
require_once 'config/config.php';

// Drop and recreate the settings table with proper structure
$db->exec('DROP TABLE IF EXISTS settings');
$db->exec('CREATE TABLE settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setting_key VARCHAR(255) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type VARCHAR(50) DEFAULT "text",
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
)');

// Insert default settings
$defaults = [
    ["site_name", "Doniv marble", "text"],
    ["site_logo", "images/Logo/logo.png", "file"],
    ["site_tagline", "Premium Marble & Tiles Solutions", "text"],
    ["site_description", "Leading supplier of premium marble and tiles with exceptional quality and service.", "text"]
];

$stmt = $db->prepare('INSERT INTO settings (setting_key, setting_value, setting_type) VALUES (?, ?, ?)');
foreach ($defaults as $setting) {
    $stmt->execute($setting);
}

echo 'Settings table recreated successfully with proper structure!';
?>
