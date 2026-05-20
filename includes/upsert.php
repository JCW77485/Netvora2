<?php
/**
 * upsert.php - Database upsert logic for analytics
 */

require_once __DIR__ . '/analytics.php';

/**
 * Upsert video analytics data
 * MUST include user_id for multi-tenant isolation
 */
function upsert_video_analytics(PDO $pdo, array $data) {
    $er = compute_engagement_rate($data['likes'], $data['comments'], $data['shares'], $data['saves'], $data['views']);
    $qs = compute_quality_score($data['likes'], $data['comments'], $data['shares'], $data['saves'], $data['views']);

    $sql = "INSERT INTO video_analytics
            (user_id, target_id, post_id, publish_time, likes, comments, shares, saves, views, engagement_rate, quality_score)
            VALUES (:user_id, :target_id, :post_id, :publish_time, :likes, :comments, :shares, :saves, :views, :er, :qs)
            ON DUPLICATE KEY UPDATE
            likes = VALUES(likes),
            comments = VALUES(comments),
            shares = VALUES(shares),
            saves = VALUES(saves),
            views = VALUES(views),
            engagement_rate = VALUES(engagement_rate),
            quality_score = VALUES(quality_score)";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':user_id'      => $data['user_id'],
        ':target_id'    => $data['target_id'],
        ':post_id'      => $data['post_id'],
        ':publish_time' => $data['publish_time'],
        ':likes'        => $data['likes'],
        ':comments'     => $data['comments'],
        ':shares'       => $data['shares'],
        ':saves'        => $data['saves'],
        ':views'        => $data['views'],
        ':er'           => $er,
        ':qs'           => $qs
    ]);
}
