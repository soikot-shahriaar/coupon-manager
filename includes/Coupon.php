<?php
/**
 * Coupon Model Class
 * Handles all coupon-related database operations
 */

require_once 'Database.php';

class Coupon {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Create a new coupon
     */
    public function create($data) {
        // Validate required fields
        $required = ['title', 'coupon_code', 'discount_type', 'discount_value', 'start_date', 'expiry_date'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }
        
        // Check if coupon code already exists
        if ($this->findByCode($data['coupon_code'])) {
            throw new Exception("Coupon code already exists");
        }
        
        // Validate discount type
        if (!in_array($data['discount_type'], ['percentage', 'fixed'])) {
            throw new Exception("Invalid discount type");
        }
        
        // Validate dates
        if (strtotime($data['start_date']) > strtotime($data['expiry_date'])) {
            throw new Exception("Start date cannot be after expiry date");
        }
        
        $sql = "INSERT INTO coupons (title, description, coupon_code, discount_type, discount_value, 
                minimum_amount, usage_limit, start_date, expiry_date, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['title'],
            $data['description'] ?? '',
            strtoupper($data['coupon_code']),
            $data['discount_type'],
            $data['discount_value'],
            $data['minimum_amount'] ?? 0,
            $data['usage_limit'] ?? null,
            $data['start_date'],
            $data['expiry_date'],
            $data['created_by'] ?? null
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    /**
     * Update coupon
     */
    public function update($id, $data) {
        // Check if coupon exists
        $existing = $this->findById($id);
        if (!$existing) {
            throw new Exception("Coupon not found");
        }
        
        // Check if coupon code already exists for other coupons
        if (isset($data['coupon_code'])) {
            $existingCode = $this->findByCode($data['coupon_code']);
            if ($existingCode && $existingCode['id'] != $id) {
                throw new Exception("Coupon code already exists");
            }
        }
        
        // Validate dates if provided
        $startDate = $data['start_date'] ?? $existing['start_date'];
        $expiryDate = $data['expiry_date'] ?? $existing['expiry_date'];
        
        if (strtotime($startDate) > strtotime($expiryDate)) {
            throw new Exception("Start date cannot be after expiry date");
        }
        
        $sql = "UPDATE coupons SET 
                title = ?, description = ?, coupon_code = ?, discount_type = ?, 
                discount_value = ?, minimum_amount = ?, usage_limit = ?, 
                start_date = ?, expiry_date = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?";
        
        $params = [
            $data['title'] ?? $existing['title'],
            $data['description'] ?? $existing['description'],
            strtoupper($data['coupon_code'] ?? $existing['coupon_code']),
            $data['discount_type'] ?? $existing['discount_type'],
            $data['discount_value'] ?? $existing['discount_value'],
            $data['minimum_amount'] ?? $existing['minimum_amount'],
            $data['usage_limit'] ?? $existing['usage_limit'],
            $startDate,
            $expiryDate,
            $id
        ];
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Find coupon by ID
     */
    public function findById($id) {
        $sql = "SELECT c.*, u.username as created_by_name 
                FROM coupons c 
                LEFT JOIN users u ON c.created_by = u.id 
                WHERE c.id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Find coupon by code
     */
    public function findByCode($code) {
        $sql = "SELECT * FROM coupons WHERE coupon_code = ?";
        return $this->db->fetch($sql, [strtoupper($code)]);
    }
    
    /**
     * Get all coupons with optional filters
     */
    public function getAll($filters = []) {
        $sql = "SELECT c.*, u.username as created_by_name 
                FROM coupons c 
                LEFT JOIN users u ON c.created_by = u.id";
        
        $where = [];
        $params = [];
        
        // Apply filters
        if (!empty($filters['search'])) {
            $where[] = "(c.title LIKE ? OR c.coupon_code LIKE ? OR c.description LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['status'])) {
            $where[] = "c.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['discount_type'])) {
            $where[] = "c.discount_type = ?";
            $params[] = $filters['discount_type'];
        }
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get active coupons for public display
     */
    public function getActiveCoupons($search = '') {
        $sql = "SELECT * FROM coupons 
                WHERE status = 'active' 
                AND start_date <= CURDATE() 
                AND expiry_date >= CURDATE()";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (title LIKE ? OR coupon_code LIKE ? OR description LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY expiry_date ASC, created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Delete coupon
     */
    public function delete($id) {
        $sql = "DELETE FROM coupons WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Update coupon statuses based on dates and usage
     */
    public function updateStatuses() {
        // Mark expired coupons
        $sql = "UPDATE coupons SET status = 'expired' 
                WHERE expiry_date < CURDATE() AND status != 'expired'";
        $this->db->execute($sql);
        
        // Mark coupons that reached usage limit
        $sql = "UPDATE coupons SET status = 'expired' 
                WHERE usage_limit IS NOT NULL 
                AND used_count >= usage_limit 
                AND status != 'expired'";
        $this->db->execute($sql);
        
        // Activate coupons that should be active
        $sql = "UPDATE coupons SET status = 'active' 
                WHERE start_date <= CURDATE() 
                AND expiry_date >= CURDATE() 
                AND (usage_limit IS NULL OR used_count < usage_limit)
                AND status = 'inactive'";
        $this->db->execute($sql);
    }
    
    /**
     * Use a coupon (increment usage count)
     */
    public function useCoupon($couponId, $userEmail = null, $userIp = null) {
        $coupon = $this->findById($couponId);
        if (!$coupon) {
            throw new Exception("Coupon not found");
        }
        
        // Check if coupon is active and valid
        if ($coupon['status'] !== 'active') {
            throw new Exception("Coupon is not active");
        }
        
        if ($coupon['expiry_date'] < date('Y-m-d')) {
            throw new Exception("Coupon has expired");
        }
        
        if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
            throw new Exception("Coupon usage limit reached");
        }
        
        $this->db->beginTransaction();
        
        try {
            // Record usage
            $sql = "INSERT INTO coupon_usage (coupon_id, user_email, user_ip) VALUES (?, ?, ?)";
            $this->db->execute($sql, [$couponId, $userEmail, $userIp]);
            
            // Update usage count
            $sql = "UPDATE coupons SET used_count = used_count + 1 WHERE id = ?";
            $this->db->execute($sql, [$couponId]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    /**
     * Get coupon usage statistics
     */
    public function getUsageStats($couponId) {
        $sql = "SELECT 
                    COUNT(*) as total_uses,
                    COUNT(DISTINCT user_email) as unique_users,
                    DATE(used_at) as use_date,
                    COUNT(*) as daily_uses
                FROM coupon_usage 
                WHERE coupon_id = ? 
                GROUP BY DATE(used_at) 
                ORDER BY use_date DESC";
        
        return $this->db->fetchAll($sql, [$couponId]);
    }
    
    /**
     * Get dashboard statistics
     */
    public function getDashboardStats() {
        $stats = [];
        
        // Total coupons
        $sql = "SELECT COUNT(*) as total FROM coupons";
        $result = $this->db->fetch($sql);
        $stats['total_coupons'] = $result['total'];
        
        // Active coupons
        $sql = "SELECT COUNT(*) as active FROM coupons WHERE status = 'active'";
        $result = $this->db->fetch($sql);
        $stats['active_coupons'] = $result['active'];
        
        // Expired coupons
        $sql = "SELECT COUNT(*) as expired FROM coupons WHERE status = 'expired'";
        $result = $this->db->fetch($sql);
        $stats['expired_coupons'] = $result['expired'];
        
        // Total usage
        $sql = "SELECT COUNT(*) as total_uses FROM coupon_usage";
        $result = $this->db->fetch($sql);
        $stats['total_uses'] = $result['total_uses'];
        
        return $stats;
    }
}
?>

