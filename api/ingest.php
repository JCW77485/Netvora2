<?php
/**
 * ingest.php - Trigger ingestion (mock for UI trigger)
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

require_auth();

header('Content-Type: application/json');

$user_id = get_current_user_id();

// In a real system, this might push to a queue.
// For this demo, we'll just acknowledge the request.
echo json_encode([
    'success' => true,
    'message' => 'Ingestion triggered for user ' . $user_id
]);
