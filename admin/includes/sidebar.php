<?php
/**
 * Admin Sidebar Include
 */

// Get current page for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar" id="adminSidebar">
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="coupons.php" class="nav-link <?php echo in_array($currentPage, ['coupons.php', 'add-coupon.php', 'edit-coupon.php', 'view-coupon.php']) ? 'active' : ''; ?>">
                    <span class="nav-icon">🎫</span>
                    <span class="nav-text">Manage Coupons</span>
                </a>
                <ul class="nav-submenu">
                    <li><a href="coupons.php" class="nav-sublink <?php echo $currentPage === 'coupons.php' ? 'active' : ''; ?>">All Coupons</a></li>
                    <li><a href="add-coupon.php" class="nav-sublink <?php echo $currentPage === 'add-coupon.php' ? 'active' : ''; ?>">Add New</a></li>
                </ul>
            </li>
            
            <li class="nav-item">
                <a href="analytics.php" class="nav-link <?php echo $currentPage === 'analytics.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📈</span>
                    <span class="nav-text">Analytics</span>
                </a>
            </li>
            
            <li class="nav-divider"></li>
            
            <li class="nav-item">
                <a href="profile.php" class="nav-link <?php echo $currentPage === 'profile.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">👤</span>
                    <span class="nav-text">Profile</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="../public/" class="nav-link" target="_blank">
                    <span class="nav-icon">👁️</span>
                    <span class="nav-text">View Public Site</span>
                    <span class="nav-external">↗</span>
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <div class="app-info">
                <small><?php echo APP_NAME; ?> v<?php echo APP_VERSION; ?></small>
            </div>
            <a href="logout.php" class="logout-btn">
                <span class="nav-icon">🚪</span>
                <span class="nav-text">Logout</span>
            </a>
        </div>
    </nav>
</aside>

