<?php
/**
 * Security Helper Class
 * Handles CSRF token generation and validation.
 */
class Security
{

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Generate a new CSRF token.
     * @return string The generated token.
     */
    public function generateToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Get the current CSRF token.
     * @return string The current token.
     */
    public function getToken()
    {
        return $this->generateToken();
    }

    /**
     * Validate a token against the session token.
     * @param string $token The token to validate.
     * @return bool True if valid, False otherwise.
     */
    public function validateToken($token)
    {
        if (!empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
            return true;
        }
        return false;
    }
}
?>
