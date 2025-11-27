<?php
/**
 * Admin Header Include
 */
?>
<header class="admin-header">
    <div class="header-content">
        <div class="header-left">
            <button class="sidebar-toggle" id="sidebarToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <h1 class="header-title">
                <a href="dashboard.php"><?php echo APP_NAME; ?></a>
            </h1>
        </div>
        
        <div class="header-right">
            <div class="user-menu">
                <button class="user-menu-toggle" id="userMenuToggle">
                    <span class="user-avatar">👤</span>
                    <span class="user-name"><?php echo e($_SESSION['username']); ?></span>
                    <span class="dropdown-arrow">▼</span>
                </button>
                
                <div class="user-dropdown" id="userDropdown">
                    <div class="user-info">
                        <strong><?php echo e($_SESSION['username']); ?></strong>
                        <small><?php echo e($_SESSION['email']); ?></small>
                    </div>
                    <hr>
                    <a href="profile.php" class="dropdown-item">
                        <span class="icon">👤</span>
                        Profile Settings
                    </a>
                    <a href="../public/" class="dropdown-item" target="_blank">
                        <span class="icon">👁️</span>
                        View Public Site
                    </a>
                    <hr>
                    <a href="logout.php" class="dropdown-item text-danger">
                        <span class="icon">🚪</span>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

