<?php
// views/layouts/header.php
require_once __DIR__ . '/../../models/SettingModel.php';
$settingModel = new SettingModel();

// Auto-ensure the site logo matches the newly uploaded logo path and has a clean white background
try {
    $db = Database::getInstance();
    
    $cleanPath = __DIR__ . '/../../public/uploads/logo/logo_clean.png';
    $sourcePath = __DIR__ . '/../../public/uploads/logo/logo.jpg';
    $settingsLogoPath = __DIR__ . '/../../public/uploads/settings/logo.png';

    if (file_exists($cleanPath)) {
        // If clean logo exists (uploaded directly or generated), use it
        $db->exec("UPDATE settings SET setting_value = 'uploads/logo/logo_clean.png' WHERE setting_key = 'site_logo'");
    } elseif (file_exists($sourcePath)) {
        // If source logo.jpg exists, try to clean it
        if (function_exists('imagecreatefromjpeg') && function_exists('imagepng')) {
            $img = @imagecreatefromjpeg($sourcePath);
            if ($img) {
                $width = imagesx($img);
                $height = imagesy($img);

                // Create a new truecolor image
                $newImg = imagecreatetruecolor($width, $height);
                $whiteColor = imagecolorallocate($newImg, 255, 255, 255);
                imagefill($newImg, 0, 0, $whiteColor);

                for ($x = 0; $x < $width; $x++) {
                    for ($y = 0; $y < $height; $y++) {
                        $rgb = imagecolorat($img, $x, $y);
                        $r = ($rgb >> 16) & 0xFF;
                        $g = ($rgb >> 8) & 0xFF;
                        $b = $rgb & 0xFF;

                        // Check if the pixel is black/dark (threshold R < 45, G < 45, B < 45)
                        if ($r < 45 && $g < 45 && $b < 45) {
                            // Replace with white background
                            imagesetpixel($newImg, $x, $y, $whiteColor);
                        } else {
                            // Keep original pixel
                            $color = imagecolorallocate($newImg, $r, $g, $b);
                            imagesetpixel($newImg, $x, $y, $color);
                        }
                    }
                }

                // Save as PNG
                @imagepng($newImg, $cleanPath);
                @imagedestroy($img);
                @imagedestroy($newImg);
            }
            $db->exec("UPDATE settings SET setting_value = 'uploads/logo/logo_clean.png' WHERE setting_key = 'site_logo'");
        } else {
            // Fallback if GD is not installed but logo.jpg exists
            $db->exec("UPDATE settings SET setting_value = 'uploads/logo/logo.jpg' WHERE setting_key = 'site_logo'");
        }
    } elseif (file_exists($settingsLogoPath)) {
        // Fallback to settings/logo.png
        $db->exec("UPDATE settings SET setting_value = 'uploads/settings/logo.png' WHERE setting_key = 'site_logo'");
    } else {
        // Fallback to default assets logo
        $db->exec("UPDATE settings SET setting_value = 'assets/images/logo.png' WHERE setting_key = 'site_logo'");
    }
} catch (Exception $e) {
    // silent fail
}

// Get settings
$siteName = $settingModel->get('site_name') ?: 'Nav Jagran Foundation';
$siteLogo = $settingModel->get('site_logo') ?: 'assets/images/logo.png';
$sitePhone = $settingModel->get('site_phone') ?: '9939716915';
$siteEmail = $settingModel->get('site_email') ?: 'navjagranfoundationsoical@gmail.com';
$socialFb = $settingModel->get('social_facebook') ?: 'https://www.facebook.com/profile.php?id=61587472048448';
$socialTw = $settingModel->get('social_twitter') ?: '#';
$socialInsta = $settingModel->get('social_instagram') ?: 'https://www.instagram.com/navjagranfoundation/';
$socialYt = $settingModel->get('social_youtube') ?: '#';

// Fetch active services for the dropdown
require_once __DIR__ . '/../../models/ServiceModel.php';
$headerServiceModel = new ServiceModel();
$headerServices = $headerServiceModel->getAllActiveServices();

// Determine active page
$currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = parse_url(BASE_URL, PHP_URL_PATH);
if ($basePath && $basePath !== '/') {
    if (strpos($currentUri, $basePath) === 0) {
        $currentUri = substr($currentUri, strlen($basePath));
    }
}
$currentUri = '/' . ltrim($currentUri, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-WR7RVS3H');</script>
    <!-- End Google Tag Manager -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title><?= htmlspecialchars($meta['title'] ?? $siteName) ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta['description'] ?? 'Nav Jagran Foundation NGO') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($meta['keywords'] ?? 'NGO, Nav Jagran Foundation, social welfare, India') ?>">
    <link rel="canonical" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]" ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($meta['title'] ?? $siteName) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($meta['description'] ?? 'Nav Jagran Foundation NGO') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($meta['og_image'] ?? BASE_URL . $siteLogo) ?>">
    <meta property="og:url" content="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]" ?>">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styling CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=1.6">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css?v=1.5">
    
    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>favicon.ico?v=2.0">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= BASE_URL ?>favicon-16x16.png?v=2.0">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_URL ?>favicon-32x32.png?v=2.0">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= BASE_URL ?>favicon-48x48.png?v=2.0">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= BASE_URL ?>favicon-96x96.png?v=2.0">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= BASE_URL ?>favicon-192x192.png?v=2.0">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= BASE_URL ?>apple-touch-icon.png?v=2.0">
    <link rel="shortcut icon" href="<?= BASE_URL ?>favicon.ico?v=2.0">

    <style>
    /* Classy and Modern Desktop Navbar Adjustments */
    @media (min-width: 992px) {
        .header-flex {
            max-width: 1380px !important; /* Allow wider layout for large screens */
            width: 95% !important;
            margin: 0 auto !important;
            padding: 10px 0 !important; /* Slightly more vertical padding for premium breathing room */
        }
    }

    /* Responsive spacing and font sizing based on viewport width to prevent wrapping */
    @media (min-width: 992px) and (max-width: 1199px) {
        .nav-menu ul li {
            margin-left: 12px !important;
        }
        .nav-menu ul li a {
            font-size: 0.92rem !important; /* Fits smaller laptops perfectly */
        }
    }

    @media (min-width: 1200px) and (max-width: 1399px) {
        .nav-menu ul li {
            margin-left: 18px !important;
        }
        .nav-menu ul li a {
            font-size: 0.98rem !important; /* Elegant medium size */
        }
    }

    @media (min-width: 1400px) {
        .nav-menu ul li {
            margin-left: 24px !important;
        }
        .nav-menu ul li a {
            font-size: 1.05rem !important; /* Classy large size on wide screens */
        }
    }

    @media (min-width: 992px) {
        .nav-menu ul li a {
            color: var(--dark) !important; /* Sophisticated deep slate-blue color */
            white-space: nowrap !important; /* Prevent text wrapping */
            font-weight: 600 !important; /* Semi-bold (refined & clean, not chunky) */
            letter-spacing: 0.2px !important;
            font-family: 'Outfit', sans-serif !important;
            transition: color 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
            padding: 8px 0 !important;
            display: inline-block;
        }

        /* Classy Center-Expanding Underline Micro-animation */
        .nav-menu ul li a::after {
            content: '' !important;
            position: absolute !important;
            bottom: -2px !important;
            left: 50% !important;
            width: 0 !important;
            height: 2px !important; /* Sleeker 2px bar */
            background-color: var(--primary) !important;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
            transform: translateX(-50%) !important;
        }

        .nav-menu ul li a:hover::after,
        .nav-menu ul li a.active::after {
            width: 100% !important;
        }

        .logo img {
            max-height: 68px !important; /* Slightly larger logo on desktop for balanced proportions */
            transition: transform 0.3s ease !important;
        }

        .logo img:hover {
            transform: scale(1.02); /* Elegant micro-interaction */
        }
    }

    /* Dropdown Navigation Menu Styling Override */
    .nav-menu ul li {
        position: relative;
    }

    .dropdown-icon {
        font-size: 0.7rem;
        margin-left: 4px;
        opacity: 0.8;
        transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Submenu container */
    .nav-menu ul li .submenu {
        position: absolute;
        top: 100%;
        left: 0;
        background-color: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08); /* Modern slate-tinted shadow */
        border-radius: 10px;
        min-width: 240px;
        padding: 8px 0;
        margin: 0;
        list-style: none;
        display: block;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        z-index: 1000;
        border-top: 3px solid var(--primary);
        border-left: 1px solid rgba(15, 23, 42, 0.03);
        border-right: 1px solid rgba(15, 23, 42, 0.03);
        border-bottom: 1px solid rgba(15, 23, 42, 0.03);
    }

    .nav-menu ul li .submenu li {
        margin: 0;
        width: 100%;
        display: block;
    }

    .nav-menu ul li .submenu li a {
        padding: 10px 20px;
        display: block;
        color: #475569;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.25s ease;
        font-family: 'Outfit', sans-serif; /* Consistent font-family for dropdowns */
    }

    .nav-menu ul li .submenu li a:hover {
        color: var(--primary);
        background-color: #f8fafc; /* Beautiful soft slate gray instead of warm beige */
        padding-left: 24px;
    }

    .nav-menu ul li .submenu li a::after {
        display: none !important; /* Hide hover underline for sub-menus */
    }

    /* Hover behaviors for Desktop */
    @media (min-width: 992px) {
        .nav-menu ul li.has-dropdown:hover .submenu {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(2px) !important; /* Smooth glide position */
        }
        
        .nav-menu ul li.has-dropdown:hover .dropdown-icon {
            transform: rotate(180deg) !important;
        }
    }

    /* Mobile styles override */
    @media (max-width: 991px) {
        .nav-menu ul li.has-dropdown {
            flex-direction: column;
            align-items: flex-start;
        }

        .nav-menu ul li.has-dropdown > a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .nav-menu ul li .submenu {
            position: static;
            box-shadow: none;
            border-radius: 0;
            min-width: 100%;
            padding: 0;
            margin: 5px 0 0 0;
            border-top: none;
            background-color: #f8fafc;
            opacity: 1;
            visibility: visible;
            transform: none;
            display: none; /* Controlled by JS class toggle */
            transition: none;
            width: 100%;
            border-left: 2px solid var(--primary);
        }
        
        .nav-menu ul li.has-dropdown.open .submenu {
            display: block;
        }
        
        .nav-menu ul li.has-dropdown.open > a .dropdown-icon {
            transform: rotate(180deg);
        }

        .nav-menu ul li .submenu li a {
            padding: 10px 20px;
            font-size: 0.9rem;
            color: #64748b;
        }
        
        .nav-menu ul li .submenu li a:hover {
            padding-left: 24px;
            background-color: #f1f5f9;
        }
    }

    /* Logo Brand styling */
    .logo-brand {
        display: flex !important;
        align-items: center !important;
        gap: 10px;
        text-decoration: none !important;
    }
    
    .logo img {
        max-height: 80px !important; /* Increased logo height for desktop */
        width: auto;
        height: auto;
    }
    
    .logo-text {
        display: flex !important;
        flex-direction: column !important;
        line-height: 1.05 !important;
        text-align: left !important;
    }
    
    .logo-title {
        font-family: 'Outfit', sans-serif !important;
        font-size: 1.35rem;
        font-weight: 800;
        color: #0b3c5d; /* Elegant dark blue */
        letter-spacing: 0.5px;
        text-transform: uppercase;
        display: inline-block;
    }
    
    .logo-title .brand-green {
        color: #27ae60 !important; /* Brand green */
    }
    
    .logo-subtitle {
        font-family: 'Inter', sans-serif !important;
        font-size: 0.85rem;
        font-weight: 700;
        color: #0b3c5d;
        letter-spacing: 3.5px;
        text-transform: uppercase;
        display: inline-block;
    }

    /* Hide mobile actions on desktop */
    .mobile-header-actions {
        display: none;
    }
    
    /* Mobile viewports styling */
    @media (max-width: 991px) {
        .logo-brand {
            gap: 8px;
        }
        
        .logo-title {
            font-size: 1.15rem;
        }
        
        .logo-subtitle {
            font-size: 0.72rem;
            letter-spacing: 2.5px;
        }
        
        .logo img {
            max-height: 65px !important; /* Increased logo height for clarity on tablets */
        }

        .mobile-header-actions {
            display: flex !important;
            align-items: center;
            gap: 12px;
            margin-left: auto;
            margin-right: 15px; /* Distinct gap before the toggle menu */
        }
        
        .mobile-action-btn {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            height: 40px; /* Fixed height for clean proportions */
            padding: 0 16px;
            border-radius: 30px;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: #ffffff !important;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            text-decoration: none;
            box-sizing: border-box;
            gap: 6px;
        }
        
        .mobile-action-btn i {
            font-size: 1.15rem;
        }
        
        .mobile-action-btn.whatsapp-btn {
            background-color: #25D366 !important;
        }
        
        .mobile-action-btn.whatsapp-btn:hover {
            background-color: #20ba5a !important;
            transform: translateY(-2px);
        }
        
        .mobile-action-btn.call-btn {
            background-color: #007bff !important;
            gap: 6px;
        }
        
        .mobile-action-btn.call-btn:hover {
            background-color: #0069d9 !important;
            transform: translateY(-2px);
        }
        
        /* Adjust layout to align logo, actions, and toggle in a row */
        .header-flex {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 12px 0 !important;
        }
        
        .logo {
            flex-shrink: 0;
        }
        
        .nav-toggle {
            margin-left: 0 !important;
            flex-shrink: 0;
            display: block !important; /* Force show toggle icon on mobile */
        }
    }
    
    @media (max-width: 576px) {
        .logo img {
            max-height: 55px !important; /* Increased logo height on small screens */
        }

        .logo-brand {
            gap: 6px;
        }
        
        .logo-title {
            font-size: 1.02rem;
        }
        
        .logo-subtitle {
            font-size: 0.65rem;
            letter-spacing: 2px;
        }

        .mobile-header-actions {
            gap: 8px;
            margin-right: 12px;
        }
        
        .mobile-action-btn {
            height: 36px;
            font-size: 0.8rem;
            padding: 0 12px;
        }
        
        /* WhatsApp button margin adjustment for icon */
        .mobile-action-btn.whatsapp-btn i {
            font-size: 0.95rem;
        }

        .mobile-action-btn.call-btn i {
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 375px) {
        .logo img {
            max-height: 48px !important; /* Increased logo height on extremely small screens */
        }

        .logo-brand {
            gap: 5px;
        }
        
        .logo-title {
            font-size: 0.9rem;
        }
        
        .logo-subtitle {
            font-size: 0.55rem;
            letter-spacing: 1.5px;
        }
        
        .mobile-header-actions {
            gap: 6px;
            margin-right: 8px;
        }
        
        .mobile-action-btn {
            height: 34px;
            font-size: 0.75rem;
            padding: 0 8px;
        }
        
        /* WhatsApp icon adjustment on extremely narrow screens */
        .mobile-action-btn.whatsapp-btn i {
            font-size: 0.85rem;
        }
    }
    </style>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WR7RVS3H"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

<!-- Top Utility Info Bar -->
<div class="topbar">
    <div class="container topbar-flex">
        <div class="topbar-contact">
            <a href="tel:<?= $sitePhone ?>"><i class="fas fa-phone"></i> <?= htmlspecialchars($sitePhone) ?></a>
            <a href="mailto:<?= $siteEmail ?>"><i class="fas fa-envelope"></i> <?= htmlspecialchars($siteEmail) ?></a>
        </div>
        <div class="topbar-social">
            <a href="<?= htmlspecialchars($socialFb) ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="<?= htmlspecialchars($socialTw) ?>" target="_blank"><i class="fab fa-twitter"></i></a>
            <a href="<?= htmlspecialchars($socialInsta) ?>" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="<?= htmlspecialchars($socialYt) ?>" target="_blank"><i class="fab fa-youtube"></i></a>
            <a href="<?= ADMIN_URL ?>login" class="admin-login-link"><i class="fas fa-user-shield"></i> Portal</a>
        </div>
    </div>
</div>

<!-- Header Navigation -->
<header class="main-header">
    <div class="container header-flex">
        <div class="logo">
            <a href="<?= BASE_URL ?>" class="logo-brand">
                <img src="<?= BASE_URL . $siteLogo ?>" alt="<?= htmlspecialchars($siteName) ?>">
            </a>
        </div>
        
        <!-- Mobile Action Buttons -->
        <div class="mobile-header-actions">
            <a href="https://wa.me/91<?= $sitePhone ?>" class="mobile-action-btn whatsapp-btn" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-whatsapp"></i>
                <span>WhatsApp</span>
            </a>
            <a href="tel:<?= $sitePhone ?>" class="mobile-action-btn call-btn">
                <i class="fas fa-phone-alt"></i>
                <span><?= htmlspecialchars(substr($sitePhone, 0, 5) . ' ' . substr($sitePhone, 5)) ?></span>
            </a>
        </div>
        
        <nav class="nav-menu">
            <ul>
                <li><a href="<?= BASE_URL ?>" class="<?= $currentUri === '/' ? 'active' : '' ?>">Home</a></li>
                
                <li class="has-dropdown">
                    <a href="<?= BASE_URL ?>about" class="<?= strpos($currentUri, '/about') === 0 ? 'active' : '' ?>">About Us <i class="fas fa-chevron-down dropdown-icon"></i></a>
                    <ul class="submenu">
                        <li><a href="<?= BASE_URL ?>about#who-we-are">Who we are</a></li>
                        <li><a href="<?= BASE_URL ?>about#founder-message">Founder’s Message</a></li>
                        <li><a href="<?= BASE_URL ?>about#mission-vision">Mission, vision & values</a></li>
                        <li><a href="<?= BASE_URL ?>about#team">Our Team</a></li>
                        <li><a href="<?= BASE_URL ?>success-stories">Success Stories</a></li>
                        <li><a href="<?= BASE_URL ?>terms">Terms & Conditions</a></li>
                        <li><a href="<?= BASE_URL ?>about#approach">Our Approach</a></li>
                        <li><a href="<?= BASE_URL ?>blog">Awareness & Education</a></li>
                    </ul>
                </li>
                
                <li><a href="<?= BASE_URL ?>admission-enquiry" class="<?= $currentUri === '/admission-enquiry' ? 'active' : '' ?>">Admission Enquiry</a></li>
                
                <li><a href="<?= BASE_URL ?>facilities" class="<?= $currentUri === '/facilities' ? 'active' : '' ?>">Our Facilities</a></li>
                
                <li class="has-dropdown">
                    <a href="<?= BASE_URL ?>services" class="<?= strpos($currentUri, '/services') === 0 ? 'active' : '' ?>">Our Services <i class="fas fa-chevron-down dropdown-icon"></i></a>
                    <ul class="submenu">
                        <li><a href="<?= BASE_URL ?>services">All Services</a></li>
                        <?php foreach ($headerServices as $hService): ?>
                            <li><a href="<?= BASE_URL ?>services/<?= htmlspecialchars($hService['slug']) ?>"><?= htmlspecialchars($hService['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                
                <li class="has-dropdown">
                    <a href="<?= BASE_URL ?>our-program" class="<?= strpos($currentUri, '/our-program') === 0 ? 'active' : '' ?>">Our Program <i class="fas fa-chevron-down dropdown-icon"></i></a>
                    <ul class="submenu">
                        <li><a href="<?= BASE_URL ?>our-program">All Programs</a></li>
                        <li><a href="<?= BASE_URL ?>our-program#birthday">Birthday Celebrations</a></li>
                        <li><a href="<?= BASE_URL ?>our-program#foundation-day">Foundation Day</a></li>
                        <li><a href="<?= BASE_URL ?>our-program#upcoming">Upcoming Events</a></li>
                    </ul>
                </li>
                
                <li><a href="<?= BASE_URL ?>gallery" class="<?= strpos($currentUri, '/gallery') === 0 ? 'active' : '' ?>">Gallery</a></li>
                
                <li><a href="<?= BASE_URL ?>blog" class="<?= strpos($currentUri, '/blog') === 0 ? 'active' : '' ?>">Blog</a></li>
                
                <li><a href="<?= BASE_URL ?>donate" class="<?= $currentUri === '/donate' ? 'active' : '' ?>">Donate Us</a></li>
                
                <li class="has-dropdown">
                    <a href="<?= BASE_URL ?>contact" class="<?= strpos($currentUri, '/contact') === 0 ? 'active' : '' ?>">Contact Us <i class="fas fa-chevron-down dropdown-icon"></i></a>
                    <ul class="submenu">
                        <li><a href="<?= BASE_URL ?>faqs">FAQs</a></li>
                        <li><a href="<?= BASE_URL ?>contact">Reach Us</a></li>
                        <li><a href="<?= BASE_URL ?>career">Career</a></li>
                        <li><a href="<?= BASE_URL ?>feedback">Suggestion & Feedback</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <div class="nav-toggle">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</header>
