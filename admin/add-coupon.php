<?php
/**
 * Add New Coupon Page
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/Coupon.php';

// Require login
requireLogin();

$error = '';
$success = '';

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
            'expiry_date' => sanitize($_POST['expiry_date'] ?? ''),
            'created_by' => $_SESSION['user_id']
        ];
        
        // Generate coupon code if not provided
        if (empty($data['coupon_code'])) {
            $data['coupon_code'] = generateCouponCode();
        }
        
        // Validation
        if (empty($data['title'])) {
            $error = 'Coupon title is required';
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
                $couponModel = new Coupon();
                $couponId = $couponModel->create($data);
                
                if ($couponId) {
                    showSuccess('Coupon created successfully!');
                    redirect('view-coupon.php?id=' . $couponId);
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Add New Coupon';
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
                <h1>Add New Coupon</h1>
                <div class="page-actions">
                    <a href="coupons.php" class="btn btn-outline">← Back to Coupons</a>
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
                                <label for="coupon_code">Coupon Code</label>
                                <input type="text" id="coupon_code" name="coupon_code" 
                                       value="<?php echo e($_POST['coupon_code'] ?? ''); ?>" 
                                       maxlength="20" style="text-transform: uppercase;">
                                <small>Leave empty to auto-generate. 3-20 characters, letters and numbers only.</small>
                                <button type="button" id="generateCode" class="btn btn-sm btn-outline">Generate Code</button>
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
                                       min="1">
                                <small>Maximum number of times this coupon can be used (leave empty for unlimited)</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Validity Period</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="start_date">Start Date *</label>
                                <input type="date" id="start_date" name="start_date" 
                                       value="<?php echo e($_POST['start_date'] ?? date('Y-m-d')); ?>" 
                                       required>
                                <small>When the coupon becomes active</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date *</label>
                                <input type="date" id="expiry_date" name="expiry_date" 
                                       value="<?php echo e($_POST['expiry_date'] ?? date('Y-m-d', strtotime('+30 days'))); ?>" 
                                       required>
                                <small>When the coupon expires</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Create Coupon</button>
                        <a href="coupons.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
    <script>
        // Generate random coupon code
        document.getElementById('generateCode').addEventListener('click', function() {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let code = '';
            for (let i = 0; i < 8; i++) {
                code += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            document.getElementById('coupon_code').value = code;
        });
        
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
    </script>
</body>
</html>

