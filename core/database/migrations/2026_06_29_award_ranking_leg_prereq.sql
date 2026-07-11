-- ============================================================
-- Nutry — Award & Ranking Leg-Prerequisite System (2026-06-29)
-- Run these 4 blocks in order via cPanel > phpMyAdmin.
-- Each block is independent — run them one at a time.
-- Run Block 4 LAST to register the migrations so artisan
-- does not attempt to re-run them.
-- ============================================================


-- ============================================================
-- BLOCK 1 of 4
-- Add requires_downline_award_id to awards table.
-- A user must have at least one downliner on their LEFT leg
-- AND one on their RIGHT leg who holds this award before they
-- can qualify for the award being created/edited.
-- Null = no downline prerequisite (awards 1 & 2).
-- ============================================================

ALTER TABLE `awards`
    ADD COLUMN `requires_downline_award_id` BIGINT UNSIGNED NULL DEFAULT NULL
    AFTER `sort_order`;

ALTER TABLE `awards`
    ADD CONSTRAINT `awards_requires_downline_award_id_foreign`
    FOREIGN KEY (`requires_downline_award_id`) REFERENCES `awards` (`id`)
    ON DELETE SET NULL;


-- ============================================================
-- BLOCK 2 of 4
-- Add requires_downline_ranking_id to rankings table.
-- Same leg-prerequisite logic for rankings.
-- ============================================================

ALTER TABLE `rankings`
    ADD COLUMN `requires_downline_ranking_id` BIGINT UNSIGNED NULL DEFAULT NULL
    AFTER `sort_order`;

ALTER TABLE `rankings`
    ADD CONSTRAINT `rankings_requires_downline_ranking_id_foreign`
    FOREIGN KEY (`requires_downline_ranking_id`) REFERENCES `rankings` (`id`)
    ON DELETE SET NULL;


-- ============================================================
-- BLOCK 3 of 4
-- Create user_rankings pivot table.
-- Stores which rankings each user has explicitly achieved.
-- Mirrors the existing user_awards table pattern.
-- ============================================================

CREATE TABLE `user_rankings` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`       BIGINT UNSIGNED NOT NULL,
    `ranking_id`    BIGINT UNSIGNED NOT NULL,
    `achieved_date` TIMESTAMP NULL DEFAULT NULL,
    `created_at`    TIMESTAMP NULL DEFAULT NULL,
    `updated_at`    TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `user_rankings_user_id_ranking_id_unique` (`user_id`, `ranking_id`),
    KEY `user_rankings_ranking_id_foreign` (`ranking_id`),
    CONSTRAINT `user_rankings_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `user_rankings_ranking_id_foreign`
        FOREIGN KEY (`ranking_id`) REFERENCES `rankings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- BLOCK 4 of 4
-- Register the 3 migrations in Laravel's migrations table so
-- `php artisan migrate` does NOT attempt to run them again.
-- ============================================================

SET @next_batch = (SELECT IFNULL(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('2026_06_29_100001_add_prerequisite_to_awards_table',   @next_batch),
    ('2026_06_29_100002_add_prerequisite_to_rankings_table', @next_batch),
    ('2026_06_29_100003_create_user_rankings_table',         @next_batch);
