<?php
/**
 * auth_middleware.php - Session and Auth Guard
 */

session_start();

/**
 * Middleware to require authentication
 */
function require_auth() {
    if (!isset($_SESSION['user_id'])) {
        if (is_api_request()) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        header('Location: /login');
        exit;
    }

    // Regenerate session ID periodically for security
    if (!isset($_SESSION['last_regeneration']) || time() - $_SESSION['last_regeneration'] > 300) {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

/**
 * Get current user ID
 */
function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Check if request is an API request
 */
function is_api_request() {
    return strpos($_SERVER['REQUEST_URI'], '/api/') !== false;
}
