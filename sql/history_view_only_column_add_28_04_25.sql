ALTER TABLE `site_history` ADD `view_only` ENUM('1','2') NOT NULL DEFAULT '1' COMMENT '1=>Inactive, 2 =>Active' AFTER `status`;
ALTER TABLE `site_history` ADD `view_only_message` VARCHAR(100) NULL DEFAULT NULL AFTER `view_only`;
ALTER TABLE `site_history` CHANGE `view_only_message` `view_only_message` LONGTEXT CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL;
ALTER TABLE `site_history` ADD `view_only_msg_sws` LONGTEXT NULL AFTER `view_only_message`;



