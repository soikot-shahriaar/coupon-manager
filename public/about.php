<?php
/**
 * About Page
 */

// Determine the correct base path
$basePath = dirname(__DIR__);
require_once $basePath . '/config/database.php';
require_once $basePath . '/includes/functions.php';

$pageTitle = 'About Us';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/public.css">
    <meta name="description" content="Learn more about our coupon and deals platform. We help you save money with the best discount codes and special offers.">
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
                    <a href="index.php" class="nav-link">All Deals</a>
                    <a href="about.php" class="nav-link active">About</a>
                    <a href="../admin/login.php" class="nav-link admin-link">Admin</a>
                </nav>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>About <?php echo APP_NAME; ?></h1>
                <p class="page-subtitle">Your trusted source for the best deals and coupons</p>
            </div>
            
            <div class="content-sections">
                <section class="content-section">
                    <h2>Our Mission</h2>
                    <p>
                        At <?php echo APP_NAME; ?>, we believe everyone deserves to save money on their purchases. 
                        Our mission is to provide you with the most current and valuable coupons and deals 
                        from your favorite brands and retailers.
                    </p>
                </section>
                
                <section class="content-section">
                    <h2>What We Offer</h2>
                    <div class="features-grid">
                        <div class="feature-item">
                            <div class="feature-icon">🎫</div>
                            <h3>Verified Coupons</h3>
                            <p>All our coupons are verified and tested to ensure they work when you need them.</p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">⏰</div>
                            <h3>Real-time Updates</h3>
                            <p>Our deals are updated in real-time, so you never miss out on a great offer.</p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">🔍</div>
                            <h3>Easy Search</h3>
                            <p>Find exactly what you're looking for with our powerful search and filter options.</p>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">📱</div>
                            <h3>Mobile Friendly</h3>
                            <p>Access deals on any device - desktop, tablet, or mobile phone.</p>
                        </div>
                    </div>
                </section>
                
                <section class="content-section">
                    <h2>How It Works</h2>
                    <div class="steps-container">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <h3>Browse Deals</h3>
                            <p>Explore our collection of active coupons and special offers.</p>
                        </div>
                        <div class="step-item">
                            <div class="step-number">2</div>
                            <h3>Copy Code</h3>
                            <p>Click to copy the coupon code to your clipboard.</p>
                        </div>
                        <div class="step-item">
                            <div class="step-number">3</div>
                            <h3>Save Money</h3>
                            <p>Apply the code at checkout and enjoy your savings!</p>
                        </div>
                    </div>
                </section>
                
                <section class="content-section">
                    <h2>Why Choose Us?</h2>
                    <ul class="benefits-list">
                        <li>✅ <strong>Always Free:</strong> Our service is completely free to use</li>
                        <li>✅ <strong>No Registration Required:</strong> Start saving immediately without signing up</li>
                        <li>✅ <strong>Regularly Updated:</strong> Fresh deals added and expired ones removed daily</li>
                        <li>✅ <strong>User-Friendly:</strong> Simple, clean interface that's easy to navigate</li>
                        <li>✅ <strong>Reliable:</strong> Trusted by thousands of savvy shoppers</li>
                    </ul>
                </section>
                
                <section class="content-section">
                    <h2>Get Started</h2>
                    <p>
                        Ready to start saving? Browse our current deals and find the perfect coupon for your next purchase. 
                        With new offers added regularly, there's always a great deal waiting for you!
                    </p>
                    <div class="cta-buttons">
                        <a href="index.php" class="btn btn-primary">View All Deals</a>
                        <a href="index.php?discount_type=percentage" class="btn btn-outline">Percentage Deals</a>
                        <a href="index.php?discount_type=fixed" class="btn btn-outline">Fixed Amount Deals</a>
                    </div>
                </section>
            </div>
        </div>
    </main>
    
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
                        <li><a href="../admin/login.php">Admin Login</a>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="index.php?discount_type=percentage">Percentage Deals</a></li>
                        <li><a href="index.php?discount_type=fixed">Fixed Amount Deals</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Developed by <a href="https://rivertheme.com" target="_blank" rel="noopener">Rivertheme</a></p>
            </div>
        </div>
    </footer>
    
    <script src="../assets/js/public.js"></script>
</body>
</html>

