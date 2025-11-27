<?php
/**
 * Root Index File - Multiple Redirect Methods
 * This ensures automatic redirection works in all scenarios
 */

// Load configuration to get BASE_URL
require_once __DIR__ . '/config/database.php';

// Get the project base URL (already configured in database.php)
// BASE_URL is set to http://localhost/project_name (no port)
$baseUrl = defined('BASE_URL') ? BASE_URL : 'http://localhost';

// Build redirect URL to public folder
// Remove any trailing slashes and ensure proper format
$baseUrl = rtrim($baseUrl, '/');
$redirectUrl = $baseUrl . '/public/';

// Ensure no double slashes (except after http://)
$redirectUrl = preg_replace('#([^:])//+#', '$1/', $redirectUrl);

// Debug: Show the redirect URL
if (isset($_GET['debug'])) {
    echo "<h2>Debug Info:</h2>";
    echo "<p>Current REQUEST_URI: " . htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'N/A') . "</p>";
    echo "<p>Base URL: " . htmlspecialchars($baseUrl) . "</p>";
    echo "<p>Redirect URL: " . htmlspecialchars($redirectUrl) . "</p>";
    echo "<p>BASE_URL constant: " . (defined('BASE_URL') ? htmlspecialchars(BASE_URL) : 'Not defined') . "</p>";
    echo "<hr>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Coupon Manager</title>
    
    <!-- Meta refresh redirect (works even without JavaScript) -->
    <meta http-equiv="refresh" content="0;url=<?php echo htmlspecialchars($redirectUrl); ?>">
    
    <style>
        body { 
            font-family: Arial, sans-serif; 
            text-align: center; 
            padding: 50px; 
            background: #f5f5f5;
        }
        .redirect-box { 
            max-width: 500px; 
            margin: 0 auto; 
            padding: 30px; 
            background: white;
            border: 1px solid #ddd; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn { 
            display: inline-block; 
            padding: 12px 24px; 
            background: #007cba; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            margin: 10px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #005a87;
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #007cba;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .countdown {
            font-size: 18px;
            color: #666;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="redirect-box">
        <h1>Coupon Manager</h1>
        <p>Redirecting to the public page...</p>
        
        <div class="spinner"></div>
        
        <div class="countdown" id="countdown">Redirecting in 3 seconds...</div>
        
        <p><a href="<?php echo htmlspecialchars($redirectUrl); ?>" class="btn">Click here if not redirected automatically</a></p>
        
        <p><small>If you continue to see this page, there may be a server configuration issue.</small></p>
    </div>
    
    <script>
        // Multiple redirect methods to ensure it works
        
        // Method 1: Immediate redirect
        try {
            window.location.href = '<?php echo addslashes($redirectUrl); ?>';
        } catch (e) {
            console.log('Immediate redirect failed:', e);
        }
        
        // Method 2: Delayed redirect as backup
        setTimeout(function() {
            try {
                window.location.replace('<?php echo addslashes($redirectUrl); ?>');
            } catch (e) {
                console.log('Delayed redirect failed:', e);
                // Method 3: Fallback to href change
                window.location.href = '<?php echo addslashes($redirectUrl); ?>';
            }
        }, 100);
        
        // Method 4: Countdown and final redirect
        let countdown = 3;
        const countdownElement = document.getElementById('countdown');
        
        const countdownTimer = setInterval(function() {
            countdown--;
            if (countdown > 0) {
                countdownElement.textContent = `Redirecting in ${countdown} seconds...`;
            } else {
                countdownElement.textContent = 'Redirecting now...';
                clearInterval(countdownTimer);
                
                // Final attempt
                setTimeout(function() {
                    window.location.href = '<?php echo addslashes($redirectUrl); ?>';
                }, 500);
            }
        }, 1000);
        
        // Method 5: Force redirect on any user interaction
        document.addEventListener('click', function() {
            window.location.href = '<?php echo addslashes($redirectUrl); ?>';
        });
        
        document.addEventListener('keydown', function() {
            window.location.href = '<?php echo addslashes($redirectUrl); ?>';
        });
    </script>
</body>
</html>
