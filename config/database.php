<?php
// config/database.php
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            // Write connection failure details to secure logs/error.log
            error_log("Database connection failed: " . $e->getMessage());

            // Output clean, user-facing HTML response
            http_response_code(500);
            die("<!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Temporary Maintenance – Nav Jagran Foundation</title>
                <style>
                    body { font-family: sans-serif; text-align: center; padding: 100px 20px; background: #faf9f6; color: #333; }
                    .container { max-width: 550px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.04); border-top: 5px solid #e74c3c; }
                    h1 { color: #e74c3c; font-size: 2rem; margin-bottom: 20px; }
                    p { color: #7f8c8d; font-size: 1.1rem; line-height: 1.6; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <h1>Site Under Maintenance</h1>
                    <p>Our website is temporarily undergoing maintenance or experiencing high traffic. We will be back online shortly. Thank you for your patience.</p>
                </div>
            </body>
            </html>");
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }
}
?>