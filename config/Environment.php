<?php
/**
 * Environment Configuration Loader
 * Loads and manages environment variables from .env file
 */
class Environment {
    private static $loaded = false;
    private static $env = [];
    
    /**
     * Load environment variables from .env file
     */
    public static function load($path = null) {
        if (self::$loaded) {
            return;
        }
        
        if ($path === null) {
            $path = dirname(__DIR__) . '/.env';
        }
        
        if (!file_exists($path)) {
            // Try .env.example as fallback
            $fallback = dirname(__DIR__) . '/.env.example';
            if (file_exists($fallback)) {
                $path = $fallback;
            } else {
                throw new Exception('.env file not found. Please create one from .env.example');
            }
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Skip comments
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            
            // Parse key=value pairs
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                    (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                    $value = substr($value, 1, -1);
                }
                
                self::$env[$key] = $value;
                
                // Set as environment variable if not already set
                if (!isset($_ENV[$key])) {
                    $_ENV[$key] = $value;
                    putenv("$key=$value");
                }
            }
        }
        
        self::$loaded = true;
    }
    
    /**
     * Get environment variable value
     */
    public static function get($key, $default = null) {
        self::load();
        
        // Check $_ENV first, then our loaded values, then default
        if (isset($_ENV[$key])) {
            return self::parseValue($_ENV[$key]);
        }
        
        if (isset(self::$env[$key])) {
            return self::parseValue(self::$env[$key]);
        }
        
        return $default;
    }
    
    /**
     * Parse value to appropriate type
     */
    private static function parseValue($value) {
        if ($value === '') {
            return '';
        }
        
        // Convert boolean strings
        $lower = strtolower($value);
        if ($lower === 'true') {
            return true;
        }
        if ($lower === 'false') {
            return false;
        }
        if ($lower === 'null') {
            return null;
        }
        
        // Convert numeric strings
        if (is_numeric($value)) {
            if (strpos($value, '.') !== false) {
                return (float) $value;
            }
            return (int) $value;
        }
        
        return $value;
    }
    
    /**
     * Check if running in development mode
     */
    public static function isDevelopment() {
        return self::get('APP_ENV') === 'development';
    }
    
    /**
     * Check if running in production mode
     */
    public static function isProduction() {
        return self::get('APP_ENV') === 'production';
    }
    
    /**
     * Check if debug mode is enabled
     */
    public static function isDebug() {
        return self::get('DEBUG_MODE', false);
    }
    
    /**
     * Get all loaded environment variables
     */
    public static function all() {
        self::load();
        return array_merge($_ENV, self::$env);
    }
}
