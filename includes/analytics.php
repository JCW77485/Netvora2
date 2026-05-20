<?php
/**
 * analytics.php - Analytics computation layer
 */

/**
 * Compute Quality Score
 * Formula: ($likes + $comments*2 + $saves*5 + $shares*5) / ($views + 1)
 */
function compute_quality_score($likes, $comments, $shares, $saves, $views) {
    return ($likes + ($comments * 2) + ($saves * 5) + ($shares * 5)) / ($views + 1);
}

/**
 * Compute Engagement Rate
 * Formula: (likes+comments+shares+saves)/views
 */
function compute_engagement_rate($likes, $comments, $shares, $saves, $views) {
    if ($views <= 0) return 0;
    return ($likes + $comments + $shares + $saves) / $views;
}
