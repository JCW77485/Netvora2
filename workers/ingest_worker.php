<?php
/**
 * ingest_worker.php - Background worker to fetch and process social media data
 */

if (PHP_SAPI !== 'cli') {
    die("This script must be run from the command line.\n");
}

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/upsert.php';

echo "Starting ingestion worker...\n";

try {
    $pdo = get_db_connection();

    // Get all active targets
    $stmt = $pdo->prepare("SELECT * FROM monitored_targets WHERE is_active = 1");
    $stmt->execute();
    $targets = $stmt->fetchAll();

    foreach ($targets as $target) {
        echo "Processing target: {$target['platform']} - {$target['target_value']} (User ID: {$target['user_id']})\n";

        // MOCK Apify JSON response
        $mockData = [
            [
                'post_id' => $target['platform'] . '_' . md5($target['target_value'] . time()),
                'publish_time' => date('Y-m-d H:i:s'),
                'likes' => rand(100, 5000),
                'comments' => rand(10, 500),
                'shares' => rand(5, 200),
                'saves' => rand(5, 300),
                'views' => rand(1000, 50000)
            ]
        ];

        foreach ($mockData as $post) {
            $post['user_id'] = $target['user_id'];
            $post['target_id'] = $target['id'];

            if (upsert_video_analytics($pdo, $post)) {
                echo "  Successfully upserted post: {$post['post_id']}\n";
            } else {
                echo "  Failed to upsert post: {$post['post_id']}\n";
            }
        }

        // Update last_scraped_at
        $updateStmt = $pdo->prepare("UPDATE monitored_targets SET last_scraped_at = NOW() WHERE id = ?");
        $updateStmt->execute([$target['id']]);
    }

    echo "Ingestion completed.\n";

} catch (Exception $e) {
    echo "Worker error: " . $e->getMessage() . "\n";
    exit(1);
}
