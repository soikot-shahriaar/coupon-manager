<?php
/**
 * Database Configuration
 * Update these settings according to your MySQL setup
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'coupon_manager');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application settings
define('APP_NAME', 'Coupon & Deal Manager');
define('APP_VERSION', '1.0.0');
define('TIMEZONE', 'UTC');

// Base URL configuration - automatically detects project name
// This ensures redirects always use http://localhost/project_name (no port)
if (!defined('BASE_URL')) {
    $projectName = '';
    
    // Method 1: Use __DIR__ to get the config directory, then get project root
    // This file is in config/, so go up one level to get project root
    $configDir = str_replace('\\', '/', __DIR__);
    if (isset($_SERVER['DOCUMENT_ROOT'])) {
        $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
        $projectRoot = str_replace('\\', '/', dirname($configDir));
        
        // Get relative path from document root
        $relativePath = str_replace($docRoot, '', $projectRoot);
        $relativePath = trim($relativePath, '/');
        
        if ($relativePath) {
            $projectName = '/' . $relativePath;
        }
    }
    
    // Method 2: Fallback - extract from SCRIPT_NAME
    if (empty($projectName) && isset($_SERVER['SCRIPT_NAME'])) {
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $parts = array_filter(explode('/', $scriptName));
        if (!empty($parts)) {
            $projectName = '/' . $parts[0];
        }
    }
    
    // Method 3: Final fallback - use REQUEST_URI if available
    if (empty($projectName) && isset($_SERVER['REQUEST_URI'])) {
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $parts = array_filter(explode('/', $requestUri));
        if (!empty($parts)) {
            $projectName = '/' . $parts[0];
        }
    }
    
    // Default to empty if nothing found (project in root)
    if (empty($projectName)) {
        $projectName = '';
    }
    
    // Ensure we always use localhost without port
    define('BASE_URL', 'http://localhost' . $projectName);
}

// Security settings
define('SESSION_LIFETIME', 3600); // 1 hour
define('PASSWORD_MIN_LENGTH', 6);

// Set timezone
date_default_timezone_set(TIMEZONE);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

