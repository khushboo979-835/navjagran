<?php
// Auto-ensure the site logo matches the newly uploaded logo path and has a clean white background
try {
    $db = Database::getInstance();
    $sourcePath = __DIR__ . '/../../public/uploads/logo/logo.jpg';
    $targetPath = __DIR__ . '/../../public/uploads/logo/logo_clean.png';
    $targetUrl = 'uploads/logo/logo_clean.png';

    if (file_exists($sourcePath)) {
        if (function_exists('imagecreatefromjpeg') && function_exists('imagepng')) {
            if (!file_exists($targetPath) || filemtime($sourcePath) > filemtime($targetPath)) {
                $img = @imagecreatefromjpeg($sourcePath);
                if ($img) {
                    $width = imagesx($img);
                    $height = imagesy($img);

                    $newImg = imagecreatetruecolor($width, $height);
                    $whiteColor = imagecolorallocate($newImg, 255, 255, 255);
                    imagefill($newImg, 0, 0, $whiteColor);

                    for ($x = 0; $x < $width; $x++) {
                        for ($y = 0; $y < $height; $y++) {
                            $rgb = imagecolorat($img, $x, $y);
                            $r = ($rgb >> 16) & 0xFF;
                            $g = ($rgb >> 8) & 0xFF;
                            $b = $rgb & 0xFF;

                            if ($r < 45 && $g < 45 && $b < 45) {
                                imagesetpixel($newImg, $x, $y, $whiteColor);
                            } else {
                                $color = imagecolorallocate($newImg, $r, $g, $b);
                                imagesetpixel($newImg, $x, $y, $color);
                            }
                        }
                    }

                    @imagepng($newImg, $targetPath);
                    @imagedestroy($img);
                    @imagedestroy($newImg);
                }
            }
            $db->exec("UPDATE settings SET setting_value = 'uploads/logo/logo_clean.png' WHERE setting_key = 'site_logo'");
        }
    }
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Login' ?> - Nav Jagran Foundation</title>
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>favicon.ico?v=2.0">
    <link rel="shortcut icon" href="<?= BASE_URL ?>favicon.ico?v=2.0">
</head>
<body class="bg-light">
    <div class="login-container">
        <div class="login-box">
            <h2>Admin Login</h2>
            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $csrfToken ?>">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <div class="form-group" style="margin-top: 10px;">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Remember Me
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login to Portal</button>
            </form>
            <p><a href="<?= ADMIN_URL ?>forgot-password"><i class="fas fa-key"></i> Forgot Password?</a></p>
        </div>
    </div>
</body>
</html>