<?php
// config/helpers.php
// Global utility functions
/**
 * Sanitize input data
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}
/**
 * Generate CSRF token
 */
function csrfToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}
/**
 * Verify CSRF token
 */
function verifyCsrf($token) {
    if (!isset($_SESSION[CSRF_TOKEN_NAME]) || $token !== $_SESSION[CSRF_TOKEN_NAME]) {
        return false;
    }
    return true;
}
/**
 * Generate unique slug from string
 */
function createSlug($string, $table, $field = 'slug', $pdo = null) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    
    // Ensure uniqueness
    if ($pdo) {
        $original = $slug;
        $counter = 1;
        while (true) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $field = :slug");
            $stmt->execute(['slug' => $slug]);
            if ($stmt->fetchColumn() == 0) {
                break;
            }
            $slug = $original . '-' . $counter++;
        }
    }
    return $slug;
}
/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}
/**
 * Generate random token
 */
function generateToken($length = 64) {
    return bin2hex(random_bytes($length / 2));
}
/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}
/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
/**
 * Upload file helper
 * Saves file in public/uploads/{subFolder} and returns database relative path 'uploads/{subFolder}/{filename}'
 */
function uploadFile($file, $subFolder, $allowedTypes = ['image/jpeg','image/png','image/gif','image/webp'], $maxSize = 5*1024*1024) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    if (!in_array($file['type'], $allowedTypes)) {
        return false;
    }
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    $targetDir = __DIR__ . '/../public/uploads/' . trim($subFolder, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $target = rtrim($targetDir, '/') . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return 'uploads/' . trim($subFolder, '/') . '/' . $filename;
    }
    return false;
}
/**
 * Automatically formats plain-text blog content with paragraph breaks, 
 * subheadings, and bulleted lists to match Huly.io semantic styling.
 */
function formatBlogContent($content) {
    // If content already contains HTML elements, return as-is
    if (strip_tags($content) !== $content) {
        return $content;
    }
    $lines = explode("\n", $content);
    $html = '';
    $inList = false;
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            if ($inList) {
                $html .= "</ul>\n";
                $inList = false;
            }
            continue;
        }
        // Detect list items (bullet points like •, -, *, etc.)
        $isBullet = preg_match('/^(?:•|•|\*|-|\d+\.)\s*(.*)$/u', $line, $matches);
        if ($isBullet) {
            $itemContent = trim($matches[1]);
            if (!$inList) {
                $html .= "<ul class=\"content-list\" style=\"list-style-type: disc !important; padding-left: 20px !important; margin-bottom: 24px !important;\">\n";
                $inList = true;
            }
            $html .= "  <li style=\"margin-bottom: 8px; line-height: 1.7;\">" . htmlspecialchars($itemContent) . "</li>\n";
            continue;
        }
        // Close list if we are exiting it
        if ($inList) {
            $html .= "</ul>\n";
            $inList = false;
        }
        // Detect headings/subheadings (Heuristics: short, starts with caps, or ends with question/colon)
        $isHeading = false;
        $len = mb_strlen($line);
        if ($len < 90) {
            $lastChar = mb_substr($line, -1);
            if (in_array($lastChar, ['?', ':'])) {
                $isHeading = true;
            } elseif (!in_array($lastChar, ['.', ',', ';', '!']) && preg_match('/^[A-Z0-9]/', $line)) {
                $isHeading = true;
            }
        }
        if ($isHeading) {
            $headingText = rtrim($line, ':');
            $html .= "<h3>" . htmlspecialchars($headingText) . "</h3>\n";
        } else {
            $html .= "<p>" . htmlspecialchars($line) . "</p>\n";
        }
    }
    if ($inList) {
        $html .= "</ul>\n";
    }
    return $html;
}
?>