<?php
// Import this file using: php create_stock_table.php

require_once '../config/config.php';

try {
    // Create the stock table
    $query = "CREATE TABLE IF NOT EXISTS stock (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        category TEXT NOT NULL,
        description TEXT,
        origin TEXT,
        thickness TEXT,
        finish TEXT,
        in_stock INTEGER DEFAULT 1,
        featured INTEGER DEFAULT 0,
        image TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    
    $db->exec($query);
    
    echo "Stock table created successfully.\n";
    
    // Add some sample stock items
    $sampleItems = [
        [
            'name' => 'Bianco Carrara',
            'category' => 'Marble',
            'description' => 'Classic Italian white marble with light gray veining. Ideal for countertops, flooring, and wall applications.',
            'origin' => 'Italy',
            'thickness' => '20mm',
            'finish' => 'Polished',
            'in_stock' => 1,
            'featured' => 1,
            'image' => 'uploads/stock/carrara_marble.jpg'
        ],
        [
            'name' => 'Absolute Black',
            'category' => 'Granite',
            'description' => 'Premium black granite with a consistent color and fine grain. Excellent for kitchen countertops and high-traffic areas.',
            'origin' => 'India',
            'thickness' => '30mm',
            'finish' => 'Honed',
            'in_stock' => 1,
            'featured' => 1,
            'image' => 'uploads/stock/absolute_black.jpg'
        ],
        [
            'name' => 'Calacatta Gold',
            'category' => 'Marble',
            'description' => 'Luxury white marble with distinctive gold veining. Perfect for statement pieces and elegant interiors.',
            'origin' => 'Italy',
            'thickness' => '20mm',
            'finish' => 'Polished',
            'in_stock' => 1,
            'featured' => 0,
            'image' => 'uploads/stock/calacatta_gold.jpg'
        ],
        [
            'name' => 'Blue Pearl',
            'category' => 'Granite',
            'description' => 'Elegant blue-gray granite with iridescent crystal flecks. Durable and stylish for various applications.',
            'origin' => 'Norway',
            'thickness' => '30mm',
            'finish' => 'Polished',
            'in_stock' => 1,
            'featured' => 0,
            'image' => 'uploads/stock/blue_pearl.jpg'
        ]
    ];
    
    // Check if the table is empty
    $stmt = $db->query("SELECT COUNT(*) as count FROM stock");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($count == 0) {
        $stmt = $db->prepare("INSERT INTO stock (name, category, description, origin, thickness, finish, in_stock, featured, image) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                             
        foreach ($sampleItems as $item) {
            $stmt->execute([
                $item['name'],
                $item['category'],
                $item['description'],
                $item['origin'],
                $item['thickness'],
                $item['finish'],
                $item['in_stock'],
                $item['featured'],
                $item['image']
            ]);
        }
        
        echo "Added sample stock items.\n";
    } else {
        echo "Table already contains data. Skipped adding sample items.\n";
    }
    
    echo "Setup complete!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
