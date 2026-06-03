-- Run once: enables posting news to the public school website
ALTER TABLE `announcements`
  ADD COLUMN `publish_website` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`;
