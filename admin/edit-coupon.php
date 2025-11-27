<?php
/**
 * Edit Coupon Page
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/Coupon.php';

// Require login
requireLogin();

$couponModel = new Coupon();
$error = '';
$success = '';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $data = [
            'title' => sanitize($_POST['title'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'coupon_code' => sanitize($_POST['coupon_code'] ?? ''),
            'discount_type' => sanitize($_POST['discount_type'] ?? ''),
            'discount_value' => floatval($_POST['discount_value'] ?? 0),
            'minimum_amount' => floatval($_POST['minimum_amount'] ?? 0),
            'usage_limit' => !empty($_POST['usage_limit']) ? intval($_POST['usage_limit']) : null,
            'start_date' => sanitize($_POST['start_date'] ?? ''),
            'expiry_date' => sanitize($_POST['expiry_date'] ?? '')
        ];
        
        // Validation
        if (empty($data['title'])) {
            $error = 'Coupon title is required';
        } elseif (empty($data['coupon_code'])) {
            $error = 'Coupon code is required';
        } elseif (empty($data['start_date']) || empty($data['expiry_date'])) {
            $error = 'Start date and expiry date are required';
        } elseif (!validateCouponCode($data['coupon_code'])) {
            $error = 'Coupon code must be 3-20 characters long and contain only letters and numbers';
        } elseif ($data['discount_value'] <= 0) {
            $error = 'Discount value must be greater than 0';
        } elseif ($data['discount_type'] === 'percentage' && $data['discount_value'] > 100) {
            $error = 'Percentage discount cannot exceed 100%';
        } else {
            try {
                $couponModel->update($couponId, $data);
                showSuccess('Coupon updated successfully!');
                redirect('view-coupon.php?id=' . $couponId);
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    }
} else {
    // Pre-fill form with existing data
    $_POST = $coupon;
}

$pageTitle = 'Edit Coupon';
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
                <h1>Edit Coupon</h1>
                <div class="page-actions">
                    <a href="view-coupon.php?id=<?php echo $couponId; ?>" class="btn btn-outline">← Back to View</a>
                    <a href="coupons.php" class="btn btn-text">All Coupons</a>
                </div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="" class="coupon-form">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-section">
                        <h3>Basic Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="title">Coupon Title *</label>
                                <input type="text" id="title" name="title" 
                                       value="<?php echo e($_POST['title'] ?? ''); ?>" 
                                       required maxlength="255">
                                <small>A descriptive title for your coupon</small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="3" maxlength="500"><?php echo e($_POST['description'] ?? ''); ?></textarea>
                                <small>Optional description to explain the offer</small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="coupon_code">Coupon Code *</label>
                                <input type="text" id="coupon_code" name="coupon_code" 
                                       value="<?php echo e($_POST['coupon_code'] ?? ''); ?>" 
                                       required maxlength="20" style="text-transform: uppercase;">
                                <small>3-20 characters, letters and numbers only.</small>
                                <?php if ($coupon['used_count'] > 0): ?>
                                    <div class="alert alert-warning">
                                        ⚠️ This coupon has been used <?php echo $coupon['used_count']; ?> time<?php echo $coupon['used_count'] !== 1 ? 's' : ''; ?>. Changing the code may affect tracking.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Discount Details</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="discount_type">Discount Type *</label>
                                <select id="discount_type" name="discount_type" required>
                                    <option value="">Select discount type</option>
                                    <option value="percentage" <?php echo ($_POST['discount_type'] ?? '') === 'percentage' ? 'selected' : ''; ?>>Percentage (%)</option>
                                    <option value="fixed" <?php echo ($_POST['discount_type'] ?? '') === 'fixed' ? 'selected' : ''; ?>>Fixed Amount ($)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="discount_value">Discount Value *</label>
                                <input type="number" id="discount_value" name="discount_value" 
                                       value="<?php echo e($_POST['discount_value'] ?? ''); ?>" 
                                       step="0.01" min="0.01" required>
                                <small id="discountHelp">Enter the discount amount</small>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="minimum_amount">Minimum Order Amount</label>
                                <input type="number" id="minimum_amount" name="minimum_amount" 
                                       value="<?php echo e($_POST['minimum_amount'] ?? '0'); ?>" 
                                       step="0.01" min="0">
                                <small>Minimum order value required to use this coupon (0 for no minimum)</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="usage_limit">Usage Limit</label>
                                <input type="number" id="usage_limit" name="usage_limit" 
                                       value="<?php echo e($_POST['usage_limit'] ?? ''); ?>" 
                                       min="<?php echo $coupon['used_count']; ?>">
                                <small>Maximum number of times this coupon can be used (leave empty for unlimited)</small>
                                <?php if ($coupon['used_count'] > 0): ?>
                                    <small class="text-warning">Current usage: <?php echo $coupon['used_count']; ?> (cannot set limit below this)</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Validity Period</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="start_date">Start Date *</label>
                                <input type="date" id="start_date" name="start_date" 
                                       value="<?php echo e($_POST['start_date'] ?? ''); ?>" 
                                       required>
                                <small>When the coupon becomes active</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date *</label>
                                <input type="date" id="expiry_date" name="expiry_date" 
                                       value="<?php echo e($_POST['expiry_date'] ?? ''); ?>" 
                                       required>
                                <small>When the coupon expires</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Coupon</button>
                        <a href="view-coupon.php?id=<?php echo $couponId; ?>" class="btn btn-outline">Cancel</a>
                        <a href="coupons.php" class="btn btn-text">Back to List</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
    <script>
        // Update discount help text based on type
        document.getElementById('discount_type').addEventListener('change', function() {
            const helpText = document.getElementById('discountHelp');
            const valueInput = document.getElementById('discount_value');
            
            if (this.value === 'percentage') {
                helpText.textContent = 'Enter percentage (e.g., 20 for 20% off)';
                valueInput.max = '100';
            } else if (this.value === 'fixed') {
                helpText.textContent = 'Enter fixed amount (e.g., 15.00 for $15 off)';
                valueInput.removeAttribute('max');
            } else {
                helpText.textContent = 'Enter the discount amount';
                valueInput.removeAttribute('max');
            }
        });
        
        // Trigger change event on page load
        document.getElementById('discount_type').dispatchEvent(new Event('change'));
        
        // Auto-uppercase coupon code
        document.getElementById('coupon_code').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
        
        // Validate dates
        document.getElementById('expiry_date').addEventListener('change', function() {
            const startDate = document.getElementById('start_date').value;
            const expiryDate = this.value;
            
            if (startDate && expiryDate && new Date(expiryDate) <= new Date(startDate)) {
                alert('Expiry date must be after start date');
                this.value = '';
            }
        });
        
        // Validate usage limit
        document.getElementById('usage_limit').addEventListener('input', function() {
            const currentUsage = <?php echo $coupon['used_count']; ?>;
            const newLimit = parseInt(this.value);
            
            if (newLimit && newLimit < currentUsage) {
                alert(`Usage limit cannot be less than current usage (${currentUsage})`);
                this.value = currentUsage;
            }
        });
    </script>
</body>
</html>

