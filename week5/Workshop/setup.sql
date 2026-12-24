-- Run this once in phpMyAdmin (SQL tab) on your own database.
-- It adds a column to the Resource table to store the uploaded image file name.
ALTER TABLE Resource ADD ResourceImage VARCHAR(255) NULL;
