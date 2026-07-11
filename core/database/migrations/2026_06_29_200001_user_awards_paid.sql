-- ============================================================
-- Nutry — Award Payment Tracking (2026-06-29)
-- Run these 2 blocks in order via cPanel > phpMyAdmin.
-- ============================================================


-- ============================================================
-- BLOCK 1 of 2
-- Add paid_at and paid_by columns to user_awards.
-- paid_at: timestamp when admin marked the award as paid.
-- paid_by: the admin user who clicked "Mark Paid".
-- ============================================================

ALTER TABLE `user_awards`
    ADD COLUMN `paid_at` TIMESTAMP NULL DEFAULT NULL AFTER `achieved_date`;

ALTER TABLE `user_awards`
    ADD COLUMN `paid_by` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `paid_at`;

ALTER TABLE `user_awards`
    ADD CONSTRAINT `user_awards_paid_by_foreign`
    FOREIGN KEY (`paid_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;


-- ============================================================
-- BLOCK 2 of 2
-- Register the migration in Laravel's migrations table so
-- `php artisan migrate` does NOT attempt to run it again.
-- ============================================================

SET @next_batch = (SELECT IFNULL(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('2026_06_29_200001_add_paid_fields_to_user_awards', @next_batch);
