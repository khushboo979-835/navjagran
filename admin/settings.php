<?php
// admin/settings.php - Redirect direct access to clean MVC route
require_once __DIR__ . '/../config/config.php';
redirect(ADMIN_URL . 'settings');
?>
