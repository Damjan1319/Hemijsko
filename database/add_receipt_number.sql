-- Migration: Add receipt_number to sales table
USE ratarnik;

ALTER TABLE sales ADD COLUMN receipt_number VARCHAR(50) NULL AFTER id;
ALTER TABLE sales ADD INDEX idx_receipt_number (receipt_number);

-- Add is_paid field to mark when items are picked up and paid
ALTER TABLE sales ADD COLUMN is_paid TINYINT(1) NOT NULL DEFAULT 0 AFTER status;
ALTER TABLE sales ADD COLUMN paid_at DATETIME NULL AFTER is_paid;
