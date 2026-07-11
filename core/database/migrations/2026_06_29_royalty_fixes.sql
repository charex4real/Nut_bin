-- ============================================================
-- Nutry — Royalty System Fixes (2026-06-29)
-- Run these 4 blocks in order via cPanel > phpMyAdmin.
-- Each block is independent — you can run them one at a time.
-- After all blocks are done run Block 4 to register them in
-- Laravel's migrations table so artisan never re-runs them.
-- ============================================================


-- ============================================================
-- BLOCK 1 of 4
-- Fix #1 — Make royalty_transactions.order_id nullable.
-- The column was NOT NULL which crashed when a redemption's
-- parent invoice/order had been deleted.
-- ============================================================

ALTER TABLE `royalty_transactions`
    DROP FOREIGN KEY `royalty_transactions_order_id_foreign`;

ALTER TABLE `royalty_transactions`
    MODIFY COLUMN `order_id` BIGINT UNSIGNED NULL DEFAULT NULL;

ALTER TABLE `royalty_transactions`
    ADD CONSTRAINT `royalty_transactions_order_id_foreign`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;


-- ============================================================
-- BLOCK 2 of 4
-- Fix #4 — Drop the now-unused royalty_processed_at column
-- from invoice_redemptions.
--
-- SAFETY CHECK: before running, verify the column exists:
--   SHOW COLUMNS FROM `invoice_redemptions` LIKE 'royalty_processed_at';
-- If it returns a row, run the ALTER below.
-- If it returns nothing, skip this block entirely.
-- ============================================================

ALTER TABLE `invoice_redemptions`
    DROP COLUMN `royalty_processed_at`;


-- ============================================================
-- BLOCK 3 of 4
-- Fix #6 — Add an index on invoice_redemptions.redeemed_at.
-- The royalty cron filters WHERE DATE(redeemed_at) = CURDATE()
-- on every run. Without this index it is a full table scan.
--
-- SAFETY CHECK: verify the index does not already exist:
--   SHOW INDEX FROM `invoice_redemptions` WHERE Key_name = 'idx_invoice_redemptions_redeemed_at';
-- If it returns nothing, safe to run. If it already exists, skip.
-- ============================================================

CREATE INDEX `idx_invoice_redemptions_redeemed_at`
    ON `invoice_redemptions` (`redeemed_at`);


-- ============================================================
-- BLOCK 4 of 4
-- Register the 3 migrations in Laravel's migrations table so
-- `php artisan migrate` does NOT attempt to run them again.
-- ============================================================

SET @next_batch = (SELECT IFNULL(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('2026_06_29_000001_make_order_id_nullable_in_royalty_transactions',       @next_batch),
    ('2026_06_29_000002_drop_royalty_processed_at_from_invoice_redemptions',   @next_batch),
    ('2026_06_29_000003_add_redeemed_at_index_to_invoice_redemptions',         @next_batch);
