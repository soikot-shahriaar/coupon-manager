<?php
/**
 * View Coupon Details Page
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/Coupon.php';

// Require login
requireLogin();

$couponModel = new Coupon();

// Get coupon ID
$couponId = intval($_GET['id'] ?? 0);
if (!$couponId) {
    showError('Invalid coupon ID');
    redirect('coupons.php');
}

// Get coupon data
$coupon = $couponModel->findById($couponId);
if (!$coupon) {
    showError('Coupon not found');
    redirect('coupons.php');
}

// Get usage statistics
$usageStats = $couponModel->getUsageStats($couponId);

// Calculate coupon status and other details
$status = getCouponStatus($coupon['start_date'], $coupon['expiry_date'], $coupon['usage_limit'], $coupon['used_count']);
$discount = getDiscountDisplay($coupon['discount_type'], $coupon['discount_value']);
$daysLeft = daysUntilExpiry($coupon['expiry_date']);

$pageTitle = 'View Coupon: ' . $coupon['title'];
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
                <h1>Coupon Details</h1>
                <div class="page-actions">
                    <a href="edit-coupon.php?id=<?php echo $couponId; ?>" class="btn btn-primary">Edit Coupon</a>
                    <a href="coupons.php" class="btn btn-outline">← Back to List</a>
                </div>
            </div>
            
            <?php if ($success = getFlashMessage('success')): ?>
                <div class="alert alert-success">
                    <?php echo e($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Coupon Overview -->
            <div class="coupon-overview">
                <div class="coupon-card">
                    <div class="coupon-header">
                        <h2><?php echo e($coupon['title']); ?></h2>
                        <span class="status status-<?php echo $status; ?>"><?php echo ucfirst($status); ?></span>
                    </div>
                    
                    <div class="coupon-body">
                        <div class="coupon-code-display">
                            <label>Coupon Code</label>
                            <div class="code-container">
                                <code class="coupon-code-large"><?php echo e($coupon['coupon_code']); ?></code>
                                <button class="copy-btn" onclick="copyToClipboard('<?php echo e($coupon['coupon_code']); ?>')" title="Copy code">📋</button>
                            </div>
                        </div>
                        
                        <div class="discount-display">
                            <label>Discount</label>
                            <div class="discount-value-large"><?php echo $discount; ?></div>
                            <?php if ($coupon['minimum_amount'] > 0): ?>
                                <small class="minimum-amount">Minimum order: <?php echo formatCurrency($coupon['minimum_amount']); ?></small>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($coupon['description']): ?>
                            <div class="coupon-description">
                                <label>Description</label>
                                <p><?php echo e($coupon['description']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Coupon Details Grid -->
            <div class="details-grid">
                <div class="detail-card">
                    <h3>Validity Period</h3>
                    <div class="detail-content">
                        <div class="date-info">
                            <div class="date-item">
                                <label>Start Date</label>
                                <span><?php echo formatDate($coupon['start_date']); ?></span>
                            </div>
                            <div class="date-item">
                                <label>Expiry Date</label>
                                <span><?php echo formatDate($coupon['expiry_date']); ?></span>
                            </div>
                        </div>
                        
                        <?php if ($daysLeft >= 0): ?>
                            <div class="countdown">
                                <?php if ($daysLeft <= 7 && $status === 'active'): ?>
                                    <div class="expiry-warning">
                                        ⚠️ Expires in <?php echo $daysLeft; ?> day<?php echo $daysLeft !== 1 ? 's' : ''; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="days-left">
                                        <?php echo $daysLeft; ?> day<?php echo $daysLeft !== 1 ? 's' : ''; ?> remaining
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="expired-notice">
                                Expired <?php echo abs($daysLeft); ?> day<?php echo abs($daysLeft) !== 1 ? 's' : ''; ?> ago
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="detail-card">
                    <h3>Usage Statistics</h3>
                    <div class="detail-content">
                        <div class="usage-stats">
                            <div class="stat-item">
                                <label>Total Uses</label>
                                <span class="stat-value"><?php echo number_format($coupon['used_count']); ?></span>
                            </div>
                            
                            <?php if ($coupon['usage_limit']): ?>
                                <div class="stat-item">
                                    <label>Usage Limit</label>
                                    <span class="stat-value"><?php echo number_format($coupon['usage_limit']); ?></span>
                                </div>
                                
                                <div class="usage-progress-container">
                                    <label>Usage Progress</label>
                                    <div class="usage-bar">
                                        <div class="usage-progress" style="width: <?php echo ($coupon['used_count'] / $coupon['usage_limit']) * 100; ?>%"></div>
                                    </div>
                                    <small><?php echo round(($coupon['used_count'] / $coupon['usage_limit']) * 100, 1); ?>% used</small>
                                </div>
                            <?php else: ?>
                                <div class="stat-item">
                                    <label>Usage Limit</label>
                                    <span class="stat-value">Unlimited</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="detail-card">
                    <h3>Coupon Information</h3>
                    <div class="detail-content">
                        <div class="info-list">
                            <div class="info-item">
                                <label>Created By</label>
                                <span><?php echo e($coupon['created_by_name'] ?? 'Unknown'); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Created On</label>
                                <span><?php echo formatDate($coupon['created_at'], 'M j, Y g:i A'); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Last Updated</label>
                                <span><?php echo formatDate($coupon['updated_at'], 'M j, Y g:i A'); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Discount Type</label>
                                <span><?php echo ucfirst($coupon['discount_type']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Usage History -->
            <?php if (!empty($usageStats)): ?>
                <div class="usage-history">
                    <h3>Usage History</h3>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Daily Uses</th>
                                    <th>Unique Users</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usageStats as $stat): ?>
                                    <tr>
                                        <td><?php echo formatDate($stat['use_date']); ?></td>
                                        <td><?php echo number_format($stat['daily_uses']); ?></td>
                                        <td><?php echo number_format($stat['unique_users']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Action Buttons -->
            <div class="action-section">
                <div class="action-buttons">
                    <a href="edit-coupon.php?id=<?php echo $couponId; ?>" class="btn btn-primary">Edit Coupon</a>
                    <button onclick="deleteCoupon(<?php echo $couponId; ?>, '<?php echo e($coupon['title']); ?>')" class="btn btn-danger">Delete Coupon</button>
                    <a href="../public/" class="btn btn-outline" target="_blank">View on Public Site</a>
                </div>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
    <script>
        // Copy coupon code to clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Show temporary success message
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = '✓';
                btn.style.color = 'green';
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.color = '';
                }, 1000);
            });
        }
        
        // Delete coupon confirmation
        function deleteCoupon(id, title) {
            if (confirm(`Are you sure you want to delete the coupon "${title}"? This action cannot be undone.`)) {
                const token = '<?php echo generateCSRFToken(); ?>';
                window.location.href = `coupons.php?action=delete&id=${id}&token=${token}`;
            }
        }
    </script>
</body>
</html>

