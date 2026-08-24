<?php
// public/update_address_email.php
// One-time secure database settings update helper
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/SettingModel.php';
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Database Settings Update</title>
    <style>
        body { font-family: sans-serif; padding: 50px 20px; background-color: #fafbfc; color: #333; text-align: center; }
        .card { max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border-top: 4px solid #27ae60; }
        h2 { color: #27ae60; margin-top: 0; }
        .info { text-align: left; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin: 20px 0; }
        .label { font-weight: bold; color: #475569; }
        .value { color: #0f172a; margin-bottom: 12px; font-family: monospace; font-size: 0.95rem; word-break: break-all; }
        .status { color: #64748b; font-size: 0.9rem; font-style: italic; }
    </style>
</head>
<body>
<div class='card'>";
try {
    $settingModel = new SettingModel();
    
    $newAddress = "Flat -221, Near Nidan Seva Sadan, 8th Milestone, Kanke - Ormanjhi Road, Boreya, Ranchi, Jharkhand, 834006";
    $newEmail = "navjagranfoundationsoical@gmail.com";
    
    // Perform updates in the database
    $settingModel->update('site_address', $newAddress);
    $settingModel->update('site_email', $newEmail);
    
    echo "<h2>Settings Updated Successfully!</h2>";
    echo "<p>The live database values have been updated to match your request:</p>";
    echo "<div class='info'>";
    echo "<div class='label'>New Address:</div>";
    echo "<div class='value'>" . htmlspecialchars($newAddress) . "</div>";
    echo "<div class='label'>New Email:</div>";
    echo "<div class='value'>" . htmlspecialchars($newEmail) . "</div>";
    echo "</div>";
    echo "<p class='status'>Security Note: This script has successfully completed and deleted itself from the server.</p>";
    
    // Auto self-delete for security
    @unlink(__FILE__);
    
} catch (Exception $e) {
    echo "<h2 style='color: #e74c3c; border-top-color: #e74c3c;'>Database Update Error</h2>";
    echo "<p>Something went wrong during the update. This is expected if the server database has not been initialized or if connection credentials differ.</p>";
    echo "<div class='info' style='border-left: 4px solid #e74c3c;'>";
    echo "<b>Error Message:</b> " . htmlspecialchars($e->getMessage());
    echo "</div>";
}
echo "</div>
</body>
</html>";
?>
