<?php
/**
 * dashboard.php - Dashboard Data API
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

require_auth();

header('Content-Type: application/json');

$user_id = get_current_user_id();

try {
    $pdo = get_db_connection();

    // 1. Stats Widgets
    // Total Targets
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM monitored_targets WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_targets = $stmt->fetch()['total'];

    // Total Engagement (Sum of likes + comments + shares + saves)
    $stmt = $pdo->prepare("SELECT SUM(likes + comments + shares + saves) as total FROM video_analytics WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_engagement = $stmt->fetch()['total'] ?? 0;

    // Top Performing Post
    $stmt = $pdo->prepare("SELECT * FROM video_analytics WHERE user_id = ? ORDER BY quality_score DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $top_post = $stmt->fetch();

    // Revenue (Mocked based on plan)
    $stmt = $pdo->prepare("SELECT plan FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user_plan = $stmt->fetch()['plan'];
    $revenue = ($user_plan === 'pro') ? 29.99 : (($user_plan === 'business') ? 99.99 : 0.00);

    // 2. Latest 20 Videos Table
    $stmt = $pdo->prepare("SELECT v.*, t.platform, t.target_value
                          FROM video_analytics v
                          JOIN monitored_targets t ON v.target_id = t.id
                          WHERE v.user_id = ? AND t.user_id = ?
                          ORDER BY v.quality_score DESC
                          LIMIT 20");
    $stmt->execute([$user_id, $user_id]);
    $latest_videos = $stmt->fetchAll();

    echo json_encode([
        'stats' => [
            'total_targets' => $total_targets,
            'total_engagement' => $total_engagement,
            'top_post' => $top_post,
            'revenue' => $revenue
        ],
        'latest_videos' => $latest_videos
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
