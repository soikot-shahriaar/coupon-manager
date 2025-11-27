<?php
/**
 * Public Coupon Display Page
 */

// Determine the correct base path
$basePath = dirname(__DIR__);
require_once $basePath . '/config/database.php';
require_once $basePath . '/includes/functions.php';
require_once $basePath . '/includes/Coupon.php';

$couponModel = new Coupon();

// Update coupon statuses
$couponModel->updateStatuses();

// Get search parameters
$search = sanitize($_GET['search'] ?? '');
$discountType = sanitize($_GET['discount_type'] ?? '');

// Get active coupons
$coupons = $couponModel->getActiveCoupons($search);

// Filter by discount type if specified
if ($discountType && !empty($coupons)) {
    $coupons = array_filter($coupons, function($coupon) use ($discountType) {
        return $coupon['discount_type'] === $discountType;
    });
}

$pageTitle = 'Available Coupons & Deals';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/public.css">
    <meta name="description" content="Find the best coupons and deals. Save money with our exclusive discount codes and special offers.">
    <meta name="keywords" content="coupons, deals, discounts, promo codes, savings">
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <h1 class="site-title">
                    <a href="index.php"><?php echo APP_NAME; ?></a>
                </h1>
                <nav class="site-nav">
                    <a href="index.php" class="nav-link active">All Deals</a>
                    <a href="about.php" class="nav-link">About</a>
                    <a href="../admin/login.php" class="nav-link admin-link">Admin</a>
                </nav>
            </div>
        </div>
    </header>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Save Money with Exclusive Deals</h2>
                <p>Discover amazing coupons and special offers. Start saving today!</p>
                
                <!-- Search Form -->
                <form method="GET" action="" class="search-form">
                    <div class="search-container">
                        <input type="text" name="search" placeholder="Search for deals..." 
                               value="<?php echo e($search); ?>" class="search-input">
                        <select name="discount_type" class="search-select">
                            <option value="">All Types</option>
                            <option value="percentage" <?php echo $discountType === 'percentage' ? 'selected' : ''; ?>>Percentage Off</option>
                            <option value="fixed" <?php echo $discountType === 'fixed' ? 'selected' : ''; ?>>Fixed Amount Off</option>
                        </select>
                        <button type="submit" class="search-btn">Search</button>
                    </div>
                    <?php if ($search || $discountType): ?>
                        <a href="index.php" class="clear-search">Clear filters</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </section>
    
    <!-- Coupons Section -->
    <section class="coupons-section">
        <div class="container">
            <?php if ($search || $discountType): ?>
                <div class="search-results-header">
                    <h3>Search Results</h3>
                    <p>
                        <?php echo count($coupons); ?> deal<?php echo count($coupons) !== 1 ? 's' : ''; ?> found
                        <?php if ($search): ?>
                            for "<?php echo e($search); ?>"
                        <?php endif; ?>
                        <?php if ($discountType): ?>
                            in <?php echo ucfirst($discountType); ?> category
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
            
            <?php if (empty($coupons)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🎫</div>
                    <h3>No deals available</h3>
                    <?php if ($search || $discountType): ?>
                        <p>No deals match your search criteria. Try different keywords or clear the filters.</p>
                        <a href="index.php" class="btn btn-primary">View All Deals</a>
                    <?php else: ?>
                        <p>Check back soon for new deals and special offers!</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="coupons-grid">
                    <?php foreach ($coupons as $coupon): ?>
                        <?php 
                        $discount = getDiscountDisplay($coupon['discount_type'], $coupon['discount_value']);
                        $daysLeft = daysUntilExpiry($coupon['expiry_date']);
                        ?>
                        <div class="coupon-card" data-expiry="<?php echo $coupon['expiry_date']; ?>">
                            <div class="coupon-header">
                                <div class="discount-badge">
                                    <?php echo $discount; ?>
                                </div>
                                <?php if ($daysLeft <= 3): ?>
                                    <div class="urgency-badge">
                                        <?php if ($daysLeft === 0): ?>
                                            Expires Today!
                                        <?php elseif ($daysLeft === 1): ?>
                                            Expires Tomorrow!
                                        <?php else: ?>
                                            <?php echo $daysLeft; ?> Days Left!
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="coupon-body">
                                <h3 class="coupon-title"><?php echo e($coupon['title']); ?></h3>
                                
                                <?php if ($coupon['description']): ?>
                                    <p class="coupon-description"><?php echo e($coupon['description']); ?></p>
                                <?php endif; ?>
                                
                                <div class="coupon-details">
                                    <?php if ($coupon['minimum_amount'] > 0): ?>
                                        <div class="detail-item">
                                            <span class="detail-label">Minimum Order:</span>
                                            <span class="detail-value"><?php echo formatCurrency($coupon['minimum_amount']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($coupon['usage_limit']): ?>
                                        <div class="detail-item">
                                            <span class="detail-label">Remaining Uses:</span>
                                            <span class="detail-value"><?php echo $coupon['usage_limit'] - $coupon['used_count']; ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="coupon-footer">
                                <div class="coupon-code-section">
                                    <label class="code-label">Coupon Code:</label>
                                    <div class="code-container">
                                        <code class="coupon-code"><?php echo e($coupon['coupon_code']); ?></code>
                                        <button class="copy-btn" onclick="copyCouponCode('<?php echo e($coupon['coupon_code']); ?>', this)" title="Copy code">
                                            📋
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="expiry-info">
                                    <span class="expiry-label">Expires:</span>
                                    <span class="expiry-date"><?php echo formatDate($coupon['expiry_date']); ?></span>
                                    <div class="countdown" data-expiry="<?php echo $coupon['expiry_date']; ?>">
                                        <span class="countdown-text"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Stats -->
                <div class="deals-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo count($coupons); ?></span>
                        <span class="stat-label">Active Deal<?php echo count($coupons) !== 1 ? 's' : ''; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo array_sum(array_column($coupons, 'used_count')); ?></span>
                        <span class="stat-label">Total Savings</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><?php echo APP_NAME; ?></h4>
                    <p>Your trusted source for the best deals and coupons.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">All Deals</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="../admin/login.php">Admin Login</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="?discount_type=percentage">Percentage Deals</a></li>
                        <li><a href="?discount_type=fixed">Fixed Amount Deals</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Developed by <a href="https://rivertheme.com" target="_blank" rel="noopener">Rivertheme</a></p>
            </div>
        </div>
    </footer>
    
    <script src="../assets/js/public.js"></script>
    <script>
        // Copy coupon code to clipboard
        function copyCouponCode(code, button) {
            navigator.clipboard.writeText(code).then(function() {
                // Show success feedback
                const originalText = button.textContent;
                button.textContent = '✓';
                button.style.color = '#28a745';
                
                // Show toast notification
                showToast(`Coupon code "${code}" copied to clipboard!`);
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.color = '';
                }, 2000);
            }).catch(function() {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = code;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                
                showToast(`Coupon code "${code}" copied to clipboard!`);
            });
        }
        
        // Show toast notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.add('show');
            }, 100);
            
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 3000);
        }
        
        // Initialize countdown timers
        function initCountdowns() {
            const countdowns = document.querySelectorAll('.countdown');
            
            countdowns.forEach(countdown => {
                const expiryDate = countdown.getAttribute('data-expiry');
                updateCountdown(countdown, expiryDate);
                
                // Update every minute
                setInterval(() => {
                    updateCountdown(countdown, expiryDate);
                }, 60000);
            });
        }
        
        // Update individual countdown
        function updateCountdown(element, expiryDate) {
            const now = new Date().getTime();
            const expiry = new Date(expiryDate + ' 23:59:59').getTime();
            const timeLeft = expiry - now;
            
            if (timeLeft > 0) {
                const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
                const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                
                let countdownText = '';
                if (days > 0) {
                    countdownText = `${days}d ${hours}h ${minutes}m`;
                } else if (hours > 0) {
                    countdownText = `${hours}h ${minutes}m`;
                } else {
                    countdownText = `${minutes}m`;
                }
                
                element.querySelector('.countdown-text').textContent = countdownText;
                element.style.display = 'block';
            } else {
                element.style.display = 'none';
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initCountdowns();
        });
    </script>
</body>
</html>

