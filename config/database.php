<?php
// Load environment configuration
require_once __DIR__ . '/Environment.php';

class Database {
    private $db_file;
    private $connection;
    private $db_type;
    
    public function __construct() {
        // Load environment variables
        Environment::load();
        
        $this->db_type = Environment::get('DB_TYPE', 'sqlite');
        
        if ($this->db_type === 'sqlite') {
            // Set path for SQLite database file
            $db_path = Environment::get('DB_PATH', 'database/doniv_marble.db');
            $this->db_file = dirname(__DIR__) . '/' . $db_path;
        }
        
        $this->connect();
        $this->createTables();
    }
    
    private function connect() {
        try {
            if ($this->db_type === 'sqlite') {
                // SQLite connection
                $db_dir = dirname($this->db_file);
                if (!is_dir($db_dir)) {
                    mkdir($db_dir, 0755, true);
                }
                
                $this->connection = new PDO("sqlite:" . $this->db_file);
                $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
            } elseif ($this->db_type === 'mysql') {
                // MySQL connection
                $host = Environment::get('DB_HOST', 'localhost');
                $port = Environment::get('DB_PORT', 3306);
                $dbname = Environment::get('DB_NAME', 'doniv_marble');
                $username = Environment::get('DB_USER', 'root');
                $password = Environment::get('DB_PASS', '');
                
                $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
                $this->connection = new PDO($dsn, $username, $password);
                $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            }
            
            return $this->connection;
        } catch(PDOException $e) {
            if (Environment::isDebug()) {
                die("Database Connection failed: " . $e->getMessage());
            } else {
                die("Database connection error. Please check your configuration.");
            }
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    private function createTables() {
        // Admin users table
        $admin_table = "CREATE TABLE IF NOT EXISTS admin_users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        
        // Services table
        $services_table = "CREATE TABLE IF NOT EXISTS services (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            image VARCHAR(255),
            icon VARCHAR(100),
            status INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        
        // Gallery table
        $gallery_table = "CREATE TABLE IF NOT EXISTS gallery (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            image VARCHAR(255) NOT NULL,
            category VARCHAR(100),
            status INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        
        // Slider table
        $slider_table = "CREATE TABLE IF NOT EXISTS slider (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(255) NOT NULL,
            subtitle VARCHAR(255),
            description TEXT,
            button_text VARCHAR(100),
            button_link VARCHAR(255),
            background_image VARCHAR(255),
            background_video VARCHAR(255),
            text_position VARCHAR(50) DEFAULT 'center',
            overlay_opacity DECIMAL(3,2) DEFAULT 0.7,
            sort_order INTEGER DEFAULT 0,
            status INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        
        $this->connection->exec($admin_table);
        $this->connection->exec($services_table);
        $this->connection->exec($gallery_table);
        $this->connection->exec($slider_table);
        
        // Create default admin user
        $this->createDefaultAdmin();
        $this->insertDefaultData();
        $this->insertDefaultSliders();
    }
    
    private function createDefaultAdmin() {
        $stmt = $this->connection->prepare("SELECT COUNT(*) FROM admin_users");
        $stmt->execute();
        $count = $stmt->fetchColumn();
        
        if ($count == 0) {
            $username = 'admin';
            $password = password_hash('admin123', PASSWORD_DEFAULT);
            $email = 'admin@donivmarble.com';
            
            $stmt = $this->connection->prepare("INSERT INTO admin_users (username, password, email) VALUES (?, ?, ?)");
            $stmt->execute([$username, $password, $email]);
        }
    }
    
    private function insertDefaultData() {
        // Insert default services if table is empty
        $stmt = $this->connection->prepare("SELECT COUNT(*) FROM services");
        $stmt->execute();
        $count = $stmt->fetchColumn();
        
        if ($count == 0) {
            $default_services = [
                [
                    'title' => 'Marble Installation',
                    'description' => 'Professional marble installation services for residential and commercial properties.',
                    'image' => 'images/service/1.jpg',
                    'icon' => 'flaticon-marble'
                ],
                [
                    'title' => 'Marble Restoration',
                    'description' => 'Expert marble restoration and refinishing to bring back the original beauty.',
                    'image' => 'images/service/2.jpg',
                    'icon' => 'flaticon-restoration'
                ],
                [
                    'title' => 'Custom Design',
                    'description' => 'Custom marble design and fabrication according to your specifications.',
                    'image' => 'images/service/3.jpg',
                    'icon' => 'flaticon-design'
                ]
            ];
            
            $stmt = $this->connection->prepare("INSERT INTO services (title, description, image, icon) VALUES (?, ?, ?, ?)");
            foreach ($default_services as $service) {
                $stmt->execute([$service['title'], $service['description'], $service['image'], $service['icon']]);
            }
        }
        
        // Insert default gallery items if table is empty
        $stmt = $this->connection->prepare("SELECT COUNT(*) FROM gallery");
        $stmt->execute();
        $count = $stmt->fetchColumn();
        
        if ($count == 0) {
            $default_gallery = [
                [
                    'title' => 'Beautiful Marble Floor',
                    'description' => 'Elegant marble flooring installation',
                    'image' => 'images/gallery/1.jpg',
                    'category' => 'Flooring'
                ],
                [
                    'title' => 'Marble Countertop',
                    'description' => 'Premium marble countertop design',
                    'image' => 'images/gallery/2.jpg',
                    'category' => 'Countertops'
                ],
                [
                    'title' => 'Marble Wall Design',
                    'description' => 'Stunning marble wall installation',
                    'image' => 'images/gallery/3.jpg',
                    'category' => 'Walls'
                ]
            ];
            
            $stmt = $this->connection->prepare("INSERT INTO gallery (title, description, image, category) VALUES (?, ?, ?, ?)");
            foreach ($default_gallery as $item) {
                $stmt->execute([$item['title'], $item['description'], $item['image'], $item['category']]);
            }
        }
    }
    
    private function insertDefaultSliders() {
        // Insert default slider items if table is empty
        $stmt = $this->connection->prepare("SELECT COUNT(*) FROM slider");
        $stmt->execute();
        $count = $stmt->fetchColumn();
        
        if ($count == 0) {
            $default_sliders = [
                [
                    'title' => 'Premium Marble & Tiles Solutions',
                    'subtitle' => 'Welcome to Doniv marble',
                    'description' => 'Quality craftsmanship and exceptional service for all your marble and tile needs',
                    'button_text' => 'Get Started',
                    'button_link' => 'contact.php',
                    'background_image' => 'images/background-Images/bg-img-1.jpg',
                    'background_video' => '',
                    'text_position' => 'center',
                    'overlay_opacity' => 0.7,
                    'sort_order' => 1
                ],
                [
                    'title' => 'Transform Your Space Today',
                    'subtitle' => 'Expert Installation Services',
                    'description' => 'Professional marble and tile installation with attention to detail and customer satisfaction',
                    'button_text' => 'View Services',
                    'button_link' => 'services.php',
                    'background_image' => 'images/background-Images/bg-img-2.png',
                    'background_video' => '',
                    'text_position' => 'center',
                    'overlay_opacity' => 0.6,
                    'sort_order' => 2
                ]
            ];
            
            $stmt = $this->connection->prepare("INSERT INTO slider (title, subtitle, description, button_text, button_link, background_image, background_video, text_position, overlay_opacity, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($default_sliders as $slider) {
                $stmt->execute([
                    $slider['title'], 
                    $slider['subtitle'], 
                    $slider['description'], 
                    $slider['button_text'], 
                    $slider['button_link'], 
                    $slider['background_image'], 
                    $slider['background_video'], 
                    $slider['text_position'], 
                    $slider['overlay_opacity'], 
                    $slider['sort_order']
                ]);
            }
        }
    }
}
?>
