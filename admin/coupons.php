<?php
/**
 * Manage Coupons Page
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/Coupon.php';

// Require login
requireLogin();

$couponModel = new Coupon();

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    if (verifyCSRFToken($_GET['token'] ?? '')) {
        try {
            $couponModel->delete($_GET['id']);
            showSuccess('Coupon deleted successfully');
        } catch (Exception $e) {
            showError('Error deleting coupon: ' . $e->getMessage());
        }
    } else {
        showError('Invalid security token');
    }
    redirect('coupons.php');
}

// Update coupon statuses
$couponModel->updateStatuses();

// Get filters
$filters = [
    'search' => sanitize($_GET['search'] ?? ''),
    'status' => sanitize($_GET['status'] ?? ''),
    'discount_type' => sanitize($_GET['discount_type'] ?? '')
];

// Get coupons with filters
$coupons = $couponModel->getAll($filters);

$pageTitle = 'Manage Coupons';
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
                <h1>Manage Coupons</h1>
                <div class="page-actions">
                    <a href="add-coupon.php" class="btn btn-primary">+ Add New Coupon</a>
                </div>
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
            
            <!-- Filters -->
            <div class="filters-section">
                <form method="GET" action="" class="filters-form">
                    <div class="filter-row">
                        <div class="filter-group">
                            <input type="text" name="search" placeholder="Search coupons..." 
                                   value="<?php echo e($filters['search']); ?>" class="filter-input">
                        </div>
                        
                        <div class="filter-group">
                            <select name="status" class="filter-select">
                                <option value="">All Statuses</option>
                                <option value="active" <?php echo $filters['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $filters['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="expired" <?php echo $filters['status'] === 'expired' ? 'selected' : ''; ?>>Expired</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <select name="discount_type" class="filter-select">
                                <option value="">All Types</option>
                                <option value="percentage" <?php echo $filters['discount_type'] === 'percentage' ? 'selected' : ''; ?>>Percentage</option>
                                <option value="fixed" <?php echo $filters['discount_type'] === 'fixed' ? 'selected' : ''; ?>>Fixed Amount</option>
                            </select>
                        </div>
                        
                        <div class="filter-actions">
                            <button type="submit" class="btn btn-outline">Filter</button>
                            <a href="coupons.php" class="btn btn-text">Clear</a>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Coupons Table -->
            <div class="table-container">
                <?php if (empty($coupons)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">🎫</div>
                        <h3>No coupons found</h3>
                        <?php if (empty($filters['search']) && empty($filters['status']) && empty($filters['discount_type'])): ?>
                            <p>You haven't created any coupons yet.</p>
                            <a href="add-coupon.php" class="btn btn-primary">Create Your First Coupon</a>
                        <?php else: ?>
                            <p>No coupons match your current filters.</p>
                            <a href="coupons.php" class="btn btn-outline">Clear Filters</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Coupon Details</th>
                                    <th>Code</th>
                                    <th>Discount</th>
                                    <th>Usage</th>
                                    <th>Status</th>
                                    <th>Validity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($coupons as $coupon): ?>
                                    <?php 
                                    $status = getCouponStatus($coupon['start_date'], $coupon['expiry_date'], $coupon['usage_limit'], $coupon['used_count']);
                                    $discount = getDiscountDisplay($coupon['discount_type'], $coupon['discount_value']);
                                    $daysLeft = daysUntilExpiry($coupon['expiry_date']);
                                    ?>
                                    <tr class="coupon-row">
                                        <td>
                                            <div class="coupon-info">
                                                <strong class="coupon-title"><?php echo e($coupon['title']); ?></strong>
                                                <?php if ($coupon['description']): ?>
                                                    <p class="coupon-description"><?php echo e(substr($coupon['description'], 0, 80)); ?><?php echo strlen($coupon['description']) > 80 ? '...' : ''; ?></p>
                                                <?php endif; ?>
                                                <small class="text-muted">Created by <?php echo e($coupon['created_by_name'] ?? 'Unknown'); ?></small>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <code class="coupon-code"><?php echo e($coupon['coupon_code']); ?></code>
                                            <button class="copy-btn" onclick="copyToClipboard('<?php echo e($coupon['coupon_code']); ?>')" title="Copy code">📋</button>
                                        </td>
                                        
                                        <td>
                                            <div class="discount-info">
                                                <strong class="discount-value"><?php echo $discount; ?></strong>
                                                <?php if ($coupon['minimum_amount'] > 0): ?>
                                                    <small class="minimum-amount">Min: <?php echo formatCurrency($coupon['minimum_amount']); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="usage-info">
                                                <?php if ($coupon['usage_limit']): ?>
                                                    <span class="usage-count"><?php echo $coupon['used_count']; ?> / <?php echo $coupon['usage_limit']; ?></span>
                                                    <div class="usage-bar">
                                                        <div class="usage-progress" style="width: <?php echo ($coupon['used_count'] / $coupon['usage_limit']) * 100; ?>%"></div>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="usage-count"><?php echo $coupon['used_count']; ?> uses</span>
                                                    <small class="text-muted">Unlimited</small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <span class="status status-<?php echo $status; ?>">
                                                <?php echo ucfirst($status); ?>
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <div class="validity-info">
                                                <div class="date-range">
                                                    <small><?php echo formatDate($coupon['start_date'], 'M j'); ?> - <?php echo formatDate($coupon['expiry_date'], 'M j, Y'); ?></small>
                                                </div>
                                                <?php if ($daysLeft >= 0 && $daysLeft <= 7 && $status === 'active'): ?>
                                                    <div class="expiry-warning">
                                                        ⚠️ <?php echo $daysLeft; ?> day<?php echo $daysLeft !== 1 ? 's' : ''; ?> left
                                                    </div>
                                                <?php elseif ($daysLeft < 0): ?>
                                                    <div class="expired-notice">
                                                        Expired <?php echo abs($daysLeft); ?> day<?php echo abs($daysLeft) !== 1 ? 's' : ''; ?> ago
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="action-buttons">
                                                <a href="view-coupon.php?id=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-outline" title="View Details">👁️</a>
                                                <a href="edit-coupon.php?id=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-secondary" title="Edit">✏️</a>
                                                <button onclick="deleteCoupon(<?php echo $coupon['id']; ?>, '<?php echo e($coupon['title']); ?>')" 
                                                        class="btn btn-sm btn-danger" title="Delete">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-footer">
                        <p class="results-count">
                            Showing <?php echo count($coupons); ?> coupon<?php echo count($coupons) !== 1 ? 's' : ''; ?>
                        </p>
                    </div>
                <?php endif; ?>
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
        
        // Auto-submit form on filter change
        document.querySelectorAll('.filter-select').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
</body>
</html>

