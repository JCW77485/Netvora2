<?php
/**
 * seed.php - Demo data seeder
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/analytics.php';

try {
    $pdo = get_db_connection();

    // Clear existing data (in order of foreign key constraints)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE billing_events;");
    $pdo->exec("TRUNCATE TABLE subscriptions;");
    $pdo->exec("TRUNCATE TABLE video_analytics;");
    $pdo->exec("TRUNCATE TABLE monitored_targets;");
    $pdo->exec("TRUNCATE TABLE users;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // 1. Create Users
    $password = password_hash('password123', PASSWORD_BCRYPT);

    $users = [
        ['admin', 'Admin User', 'admin@example.com', 'business'],
        ['johndoe', 'John Doe', 'john@example.com', 'pro'],
        ['freeuser', 'Free User', 'free@example.com', 'free']
    ];

    $stmt = $pdo->prepare("INSERT INTO users (login_id, username, email, password_hash, plan) VALUES (?, ?, ?, ?, ?)");
    foreach ($users as $u) {
        $stmt->execute([$u[0], $u[1], $u[2], $password, $u[3]]);
    }

    $adminId = $pdo->lastInsertId() - 2; // Rough way to get IDs
    $johnId = $pdo->lastInsertId() - 1;
    $freeId = $pdo->lastInsertId();

    // 2. Create Monitored Targets
    $targets = [
        [$johnId, 'tiktok', 'account', '@tiktok_star'],
        [$johnId, 'instagram', 'hashtag', 'coding'],
        [$adminId, 'tiktok', 'hashtag', 'business'],
        [$freeId, 'instagram', 'account', '@minimalist']
    ];

    $stmt = $pdo->prepare("INSERT INTO monitored_targets (user_id, platform, target_type, target_value) VALUES (?, ?, ?, ?)");
    foreach ($targets as $t) {
        $stmt->execute($t);
    }

    // 3. Create Video Analytics
    $videoStmt = $pdo->prepare("INSERT INTO video_analytics
        (user_id, target_id, post_id, publish_time, likes, comments, shares, saves, views, engagement_rate, quality_score)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $targetIds = $pdo->query("SELECT id, user_id FROM monitored_targets")->fetchAll();
    foreach ($targetIds as $target) {
        for ($i = 1; $i <= 5; $i++) {
            $views = rand(1000, 100000);
            $likes = rand(100, (int)($views * 0.1));
            $comments = rand(10, (int)($likes * 0.1));
            $shares = rand(5, (int)($likes * 0.05));
            $saves = rand(5, (int)($likes * 0.05));

            $er = compute_engagement_rate($likes, $comments, $shares, $saves, $views);
            $qs = compute_quality_score($likes, $comments, $shares, $saves, $views);

            $videoStmt->execute([
                $target['user_id'],
                $target['id'],
                'post_' . $target['id'] . '_' . $i,
                date('Y-m-d H:i:s', strtotime("-$i days")),
                $likes, $comments, $shares, $saves, $views,
                $er, $qs
            ]);
        }
    }

    // 4. Subscriptions & Billing
    $subStmt = $pdo->prepare("INSERT INTO subscriptions (user_id, plan, status, started_at, expires_at) VALUES (?, ?, 'active', NOW(), DATE_ADD(NOW(), INTERVAL 1 MONTH))");
    $subStmt->execute([$johnId, 'pro']);
    $subStmt->execute([$adminId, 'business']);

    $billStmt = $pdo->prepare("INSERT INTO billing_events (user_id, event_type, amount) VALUES (?, 'subscription_renewal', ?)");
    $billStmt->execute([$johnId, 29.99]);
    $billStmt->execute([$adminId, 99.99]);

    echo "Database seeded successfully!\n";

} catch (PDOException $e) {
    die("Seeding failed: " . $e->getMessage() . "\n");
}
