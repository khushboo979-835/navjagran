<?php
// core/Auth.php
require_once __DIR__ . '/../config/database.php';

class Auth {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    /**
     * Attempt login with email and password
     */
    public function login($email, $password, $remember = false) {
        $stmt = $this->pdo->prepare("SELECT * FROM admins WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $admin = $stmt->fetch();

        if ($admin && verifyPassword($password, $admin['password_hash'])) {
            // Regenerate session ID to prevent fixation
            session_regenerate_id(true);

            // Set session variables
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];

            // Update last login
            $update = $this->pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = :id");
            $update->execute(['id' => $admin['id']]);

            // Handle Remember Me
            if ($remember) {
                $this->setRememberMe($admin['id']);
            }

            return true;
        }
        return false;
    }

    /**
     * Set Remember Me cookie and token
     */
    private function setRememberMe($adminId) {
        $token = generateToken();
        $hashedToken = hash('sha256', $token);
        $expiry = time() + (REMEMBER_ME_EXPIRY_DAYS * 86400);

        // Store token in database (hashed)
        $stmt = $this->pdo->prepare("UPDATE admins SET remember_token = :token WHERE id = :id");
        $stmt->execute(['token' => $hashedToken, 'id' => $adminId]);

        // Set cookie (plain token, not hashed)
        setcookie(
            REMEMBER_ME_COOKIE_NAME,
            $adminId . ':' . $token,
            $expiry,
            '/',
            '',
            isset($_SERVER['HTTPS']),
            true
        );
    }

    /**
     * Check for Remember Me cookie and auto-login
     */
    public function checkRememberMe() {
        if (isset($_COOKIE[REMEMBER_ME_COOKIE_NAME])) {
            list($adminId, $token) = explode(':', $_COOKIE[REMEMBER_ME_COOKIE_NAME], 2);
            if ($adminId && $token) {
                $stmt = $this->pdo->prepare("SELECT * FROM admins WHERE id = :id");
                $stmt->execute(['id' => $adminId]);
                $admin = $stmt->fetch();
                if ($admin) {
                    $hashedToken = hash('sha256', $token);
                    if (hash_equals($admin['remember_token'], $hashedToken)) {
                        // Log in the user
                        session_regenerate_id(true);
                        $_SESSION['admin_id'] = $admin['id'];
                        $_SESSION['admin_name'] = $admin['full_name'];
                        $_SESSION['admin_email'] = $admin['email'];
                        $_SESSION['admin_role'] = $admin['role'];
                        return true;
                    }
                }
            }
            // Invalid cookie, delete it
            $this->clearRememberMe();
        }
        return false;
    }

    /**
     * Clear Remember Me cookie and token
     */
    private function clearRememberMe() {
        setcookie(REMEMBER_ME_COOKIE_NAME, '', time() - 3600, '/');
        if (isset($_SESSION['admin_id'])) {
            $stmt = $this->pdo->prepare("UPDATE admins SET remember_token = NULL WHERE id = :id");
            $stmt->execute(['id' => $_SESSION['admin_id']]);
        }
    }

    /**
     * Logout current user
     */
    public function logout() {
        $this->clearRememberMe();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['admin_id']);
    }

    /**
     * Generate password reset token
     */
    public function generatePasswordReset($email) {
        $token = generateToken();
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Delete any existing token for this email
        $stmt = $this->pdo->prepare("DELETE FROM password_resets WHERE email = :email");
        $stmt->execute(['email' => $email]);

        // Insert new token
        $stmt = $this->pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, :expires)");
        $stmt->execute(['email' => $email, 'token' => hash('sha256', $token), 'expires' => $expires]);

        return $token; // return plain token for email link
    }

    /**
     * Verify reset token
     */
    public function verifyResetToken($email, $token) {
        $hashed = hash('sha256', $token);
        $stmt = $this->pdo->prepare("SELECT * FROM password_resets WHERE email = :email AND token = :token AND expires_at > NOW()");
        $stmt->execute(['email' => $email, 'token' => $hashed]);
        return $stmt->fetch() ? true : false;
    }

    /**
     * Reset password using valid token
     */
    public function resetPassword($email, $token, $newPassword) {
        if (!$this->verifyResetToken($email, $token)) {
            return false;
        }

        $hash = hashPassword($newPassword);
        $stmt = $this->pdo->prepare("UPDATE admins SET password_hash = :hash WHERE email = :email");
        $stmt->execute(['hash' => $hash, 'email' => $email]);

        // Delete used token
        $stmt = $this->pdo->prepare("DELETE FROM password_resets WHERE email = :email");
        $stmt->execute(['email' => $email]);

        return true;
    }

    /**
     * Check if email exists in admins table
     */
    public function emailExists($email) {
        $stmt = $this->pdo->prepare("SELECT id FROM admins WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ? true : false;
    }
}