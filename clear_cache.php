<?php
// clear_cache.php - Helper script to reset OPcache on Hostinger
header('Content-Type: text/plain');
if (function_exists('opcache_reset')) {
    if (opcache_reset()) {
        echo "Success: PHP OPcache has been cleared/reset successfully!\n";
    } else {
        echo "Error: Failed to reset PHP OPcache.\n";
    }
} else {
    echo "OPcache is not enabled or opcache_reset function is disabled on this server.\n";
}
?>
