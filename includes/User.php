<?php
/**
 * User Model Class
 * Handles all user-related database operations
 */

require_once 'Database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Create a new user
     */
    public function create($username, $email, $password) {
        // Check if username or email already exists
        if ($this->findByUsername($username)) {
            throw new Exception("Username already exists");
        }
        
        if ($this->findByEmail($email)) {
            throw new Exception("Email already exists");
        }
        
        // Validate password length
        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            throw new Exception("Password must be at least " . PASSWORD_MIN_LENGTH . " characters long");
        }
        
        $sql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
        $params = [$username, $email, hashPassword($password)];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    /**
     * Find user by username
     */
    public function findByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = ?";
        return $this->db->fetch($sql, [$username]);
    }
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }
    
    /**
     * Find user by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Authenticate user login
     */
    public function authenticate($username, $password) {
        $user = $this->findByUsername($username);
        
        if (!$user) {
            return false;
        }
        
        if (verifyPassword($password, $user['password_hash'])) {
            return $user;
        }
        
        return false;
    }
    
    /**
     * Update user password
     */
    public function updatePassword($userId, $newPassword) {
        if (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
            throw new Exception("Password must be at least " . PASSWORD_MIN_LENGTH . " characters long");
        }
        
        $sql = "UPDATE users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $params = [hashPassword($newPassword), $userId];
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($userId, $username, $email) {
        // Check if username or email already exists for other users
        $existingUser = $this->findByUsername($username);
        if ($existingUser && $existingUser['id'] != $userId) {
            throw new Exception("Username already exists");
        }
        
        $existingUser = $this->findByEmail($email);
        if ($existingUser && $existingUser['id'] != $userId) {
            throw new Exception("Email already exists");
        }
        
        $sql = "UPDATE users SET username = ?, email = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $params = [$username, $email, $userId];
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Get all users
     */
    public function getAll() {
        $sql = "SELECT id, username, email, created_at, updated_at FROM users ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Delete user
     */
    public function delete($userId) {
        $sql = "DELETE FROM users WHERE id = ?";
        return $this->db->execute($sql, [$userId]);
    }
}
?>

