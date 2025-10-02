<?php
/**
 * Script to add authentication middleware to all page files
 */

// List of page files to update
$pageFiles = [
    '../pages/services.php',
    '../pages/contact.php',
    '../pages/appointment.php',
    '../pages/emergency.php',
    '../pages/essentials.php',
    '../pages/homecare.php'
];

$authCode = '<?php
// Include authentication middleware
require_once \'../auth/middleware.php\';

// Get user info if authenticated
$user = AuthMiddleware::getUserInfo();
?>
';

foreach ($pageFiles as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Check if auth code is already added
        if (strpos($content, 'require_once \'../auth/middleware.php\';') === false) {
            // Add auth code at the beginning
            $content = $authCode . $content;
            
            // Write back to file
            if (file_put_contents($file, $content)) {
                echo "Updated: $file<br>";
            } else {
                echo "Failed to update: $file<br>";
            }
        } else {
            echo "Already updated: $file<br>";
        }
    } else {
        echo "File not found: $file<br>";
    }
}

echo "<br>Authentication middleware addition completed!<br>";
echo "<a href='../database/setup.php'>Setup Database</a> | <a href='../auth/login.php'>Go to Login</a>";
?>