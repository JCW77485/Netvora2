<?php
/**
 * index.php - Main entry point / Router
 */

require_once __DIR__ . '/includes/auth_middleware.php';

$request = $_SERVER['REQUEST_URI'];
$request = parse_url($request, PHP_URL_PATH);

// Basic Router
switch ($request) {
    case '/':
    case '/dashboard':
        require_auth();
        include __DIR__ . '/views/dashboard.php';
        break;

    case '/login':
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }
        include __DIR__ . '/views/login.php';
        break;

    case '/billing':
        require_auth();
        include __DIR__ . '/views/billing.php';
        break;

    case '/logout':
        session_destroy();
        header('Location: /login');
        break;

    default:
        // Check if it's an API request
        if (strpos($request, '/api/') === 0) {
            $apiFile = __DIR__ . $request;
            if (file_exists($apiFile) && is_file($apiFile)) {
                include $apiFile;
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'API endpoint not found']);
            }
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
        break;
}
