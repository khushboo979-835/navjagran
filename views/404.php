<?php
// views/404.php
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found – Nav Jagran Foundation</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>favicon.ico?v=2.0">
    <link rel="shortcut icon" href="<?= BASE_URL ?>favicon.ico?v=2.0">
    <style>
        .error-section {
            padding: 100px 20px;
            text-align: center;
            background: #faf9f6;
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            max-width: 600px;
            background: #ffffff;
            padding: 50px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .error-code {
            font-size: 6rem;
            font-weight: 800;
            color: #e74c3c;
            line-height: 1;
            margin-bottom: 20px;
            letter-spacing: -2px;
        }
        .error-message h2 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #2c3e50;
        }
        .error-message p {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }
        .error-btn {
            display: inline-block;
            background: #e74c3c;
            color: #ffffff;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .error-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231,76,60,0.3);
        }
    </style>
</head>
<body>
    <section class="error-section">
        <div class="error-container">
            <div class="error-code">404</div>
            <div class="error-message">
                <h2>Oops! Page Not Found</h2>
                <p>The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
                <a href="<?= BASE_URL ?>" class="error-btn"><i class="fas fa-home"></i> Back to Homepage</a>
            </div>
        </div>
    </section>
</body>
</html>
