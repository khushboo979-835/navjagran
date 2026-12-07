<?php
// router.php - PHP built-in web server router script
// Emulates Apache (.htaccess) rewrite rules for local development

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 1. Direct physical file check
if ($uri !== '/' && file_exists(__DIR__ . $uri) && is_file(__DIR__ . $uri)) {
    return serveStaticFile(__DIR__ . $uri);
}

// 2. Assets routing: /assets/... -> check assets/ then public/assets/
if (preg_match('#(?:^|/)assets/(.*)$#', $uri, $matches)) {
    $relPath = $matches[1];
    if (file_exists(__DIR__ . '/assets/' . $relPath) && is_file(__DIR__ . '/assets/' . $relPath)) {
        return serveStaticFile(__DIR__ . '/assets/' . $relPath);
    }
    if (file_exists(__DIR__ . '/public/assets/' . $relPath) && is_file(__DIR__ . '/public/assets/' . $relPath)) {
        return serveStaticFile(__DIR__ . '/public/assets/' . $relPath);
    }
}

// 3. Uploads routing: /uploads/... -> check public/uploads/
if (preg_match('#(?:^|/)uploads/(.*)$#', $uri, $matches)) {
    $relPath = $matches[1];
    if (file_exists(__DIR__ . '/public/uploads/' . $relPath) && is_file(__DIR__ . '/public/uploads/' . $relPath)) {
        return serveStaticFile(__DIR__ . '/public/uploads/' . $relPath);
    }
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
        'webp' => 'image/webp',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf',
        'otf'  => 'font/otf',
        'json' => 'application/json',
        'xml'  => 'application/xml',
        'txt'  => 'text/plain'
    ];

    $mime = $mimeTypes[$ext] ?? 'application/octet-stream';
    header("Content-Type: $mime");
    header("Content-Length: " . filesize($file));
    readfile($file);
    return true;
}
?>
