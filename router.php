<?php
// router.php - PHP built-in web server router script
// Emulates Apache (.htaccess) rewrite rules for local development

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 1. Emulate rewrite for assets: /assets/... -> /public/assets/...
if (preg_match('#^/assets/(.*)$#', $uri, $matches)) {
    $filePath = __DIR__ . '/public/assets/' . $matches[1];
    if (file_exists($filePath) && is_file($filePath)) {
        return serveStaticFile($filePath);
    }
}

// 2. Emulate rewrite for uploads: /uploads/... -> /public/uploads/...
if (preg_match('#^/uploads/(.*)$#', $uri, $matches)) {
    $filePath = __DIR__ . '/public/uploads/' . $matches[1];
    if (file_exists($filePath) && is_file($filePath)) {
        return serveStaticFile($filePath);
    }
}

// 3. Serve physical files/directories directly
if (file_exists(__DIR__ . $uri) && is_file(__DIR__ . $uri)) {
    return false; // let the built-in server handle it directly
}

// 4. Default: Rewrite all other virtual paths to index.php
require_once __DIR__ . '/index.php';

/**
 * Serve static files with correct Content-Type header
 */
function serveStaticFile($file) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf',
        'otf'  => 'font/otf',
        'json' => 'application/json'
    ];

    $mime = $mimeTypes[$ext] ?? 'application/octet-stream';
    header("Content-Type: $mime");
    readfile($file);
    return true;
}
?>
