<?php
/**
 * Utility Functions
 * Common functions used throughout the application
 */

/**
 * Sanitize input data
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email address
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generate secure password hash
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password against hash
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate random coupon code
 */
function generateCouponCode($length = 8) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $code;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        // Determine the correct path to login.php based on current location
        $currentPath = $_SERVER['PHP_SELF'];
        if (strpos($currentPath, '/admin/') !== false) {
            header('Location: ../admin/login.php');
        } else {
            header('Location: login.php');
        }
        exit();
    }
}

/**
 * Redirect to a specific page
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Display success message
 */
function showSuccess($message) {
    $_SESSION['success'] = $message;
}

/**
 * Display error message
 */
function showError($message) {
    $_SESSION['error'] = $message;
}

/**
 * Get and clear flash messages
 */
function getFlashMessage($type) {
    if (isset($_SESSION[$type])) {
        $message = $_SESSION[$type];
        unset($_SESSION[$type]);
        return $message;
    }
    return null;
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

/**
 * Format date
 */
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Calculate days until expiry
 */
function daysUntilExpiry($expiryDate) {
    $today = new DateTime();
    $expiry = new DateTime($expiryDate);
    $diff = $today->diff($expiry);
    
    if ($expiry < $today) {
        return -1; // Expired
    }
    
    return $diff->days;
}

/**
 * Get coupon status based on dates and usage
 */
function getCouponStatus($startDate, $expiryDate, $usageLimit = null, $usedCount = 0) {
    $today = date('Y-m-d');
    
    if ($today < $startDate) {
        return 'inactive';
    } elseif ($today > $expiryDate) {
        return 'expired';
    } elseif ($usageLimit && $usedCount >= $usageLimit) {
        return 'expired';
    } else {
        return 'active';
    }
}

/**
 * Validate coupon code format
 */
function validateCouponCode($code) {
    return preg_match('/^[A-Z0-9]{3,20}$/', $code);
}

/**
 * Get discount display text
 */
function getDiscountDisplay($type, $value) {
    if ($type === 'percentage') {
        return $value . '% OFF';
    } else {
        return formatCurrency($value) . ' OFF';
    }
}

/**
 * Escape output for HTML
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>

