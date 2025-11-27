<?php
/**
 * Admin Dashboard
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/Coupon.php';

// Require login
requireLogin();

$couponModel = new Coupon();

// Update coupon statuses
$couponModel->updateStatuses();

// Get dashboard statistics
$stats = $couponModel->getDashboardStats();

// Get recent coupons
$recentCoupons = $couponModel->getAll(['limit' => 5]);

$pageTitle = 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo e($_SESSION['username']); ?>!</p>
            </div>
            
            <?php if ($success = getFlashMessage('success')): ?>
                <div class="alert alert-success">
                    <?php echo e($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error = getFlashMessage('error')): ?>
                <div class="alert alert-error">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <h3><?php echo number_format($stats['total_coupons']); ?></h3>
                        <p>Total Coupons</p>
                    </div>
                </div>
                
                <div class="stat-card active">
                    <div class="stat-icon">✅</div>
                    <div class="stat-content">
                        <h3><?php echo number_format($stats['active_coupons']); ?></h3>
                        <p>Active Coupons</p>
                    </div>
                </div>
                
                <div class="stat-card expired">
                    <div class="stat-icon">⏰</div>
                    <div class="stat-content">
                        <h3><?php echo number_format($stats['expired_coupons']); ?></h3>
                        <p>Expired Coupons</p>
                    </div>
                </div>
                
                <div class="stat-card used">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-content">
                        <h3><?php echo number_format($stats['total_uses']); ?></h3>
                        <p>Total Uses</p>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="add-coupon.php" class="btn btn-primary">
                        <span class="icon">➕</span>
                        Add New Coupon
                    </a>
                    <a href="coupons.php" class="btn btn-secondary">
                        <span class="icon">📋</span>
                        Manage Coupons
                    </a>
                    <a href="../public/" class="btn btn-outline" target="_blank">
                        <span class="icon">👁️</span>
                        View Public Page
                    </a>
                </div>
            </div>
            
            <!-- Recent Coupons -->
            <div class="recent-coupons">
                <h2>Recent Coupons</h2>
                <?php if (empty($recentCoupons)): ?>
                    <div class="empty-state">
                        <p>No coupons found. <a href="add-coupon.php">Create your first coupon</a></p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Code</th>
                                    <th>Discount</th>
                                    <th>Status</th>
                                    <th>Expires</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentCoupons as $coupon): ?>
                                    <?php 
                                    $status = getCouponStatus($coupon['start_date'], $coupon['expiry_date'], $coupon['usage_limit'], $coupon['used_count']);
                                    $discount = getDiscountDisplay($coupon['discount_type'], $coupon['discount_value']);
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($coupon['title']); ?></strong>
                                            <?php if ($coupon['description']): ?>
                                                <br><small class="text-muted"><?php echo e(substr($coupon['description'], 0, 50)); ?>...</small>
                                            <?php endif; ?>
                                        </td>
                                        <td><code><?php echo e($coupon['coupon_code']); ?></code></td>
                                        <td><?php echo $discount; ?></td>
                                        <td>
                                            <span class="status status-<?php echo $status; ?>">
                                                <?php echo ucfirst($status); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo formatDate($coupon['expiry_date']); ?>
                                            <?php 
                                            $daysLeft = daysUntilExpiry($coupon['expiry_date']);
                                            if ($daysLeft >= 0 && $daysLeft <= 7): 
                                            ?>
                                                <br><small class="text-warning"><?php echo $daysLeft; ?> days left</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="edit-coupon.php?id=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                                <a href="view-coupon.php?id=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-secondary">View</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-footer">
                        <a href="coupons.php" class="btn btn-outline">View All Coupons</a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>

