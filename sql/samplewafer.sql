
ALTER TABLE `user_roles` CHANGE `role` `role` ENUM('super_admin','admin','wafer_service_engineer','internal_registrant','accountant','sales','shipping','purchasing','sample_admin','sample_engineer','production_admin','production_engineer','sample_internal_registrant','production_internal_registrant') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL;



INSERT INTO `user_roles` (`id`, `role`, `status`, `role_type`, `created_by`, `created`, `modified`) VALUES (NULL, 'production_admin', 'active', '2', '222', CURRENT_TIMESTAMP, NULL);

INSERT INTO `user_roles` (`id`, `role`, `status`, `role_type`, `created_by`, `created`, `modified`) VALUES (NULL, 'production_engineer', 'active', '2', '222', CURRENT_TIMESTAMP, NULL);

INSERT INTO `user_roles` (`id`, `role`, `status`, `role_type`, `created_by`, `created`, `modified`) VALUES (NULL, 'sample_admin', 'active', '3', '222', CURRENT_TIMESTAMP, NULL);

INSERT INTO `user_roles` (`id`, `role`, `status`, `role_type`, `created_by`, `created`, `modified`) VALUES (NULL, 'sample_engineer', 'active', '3', '222', CURRENT_TIMESTAMP, NULL);

INSERT INTO `user_roles` (`id`, `role`, `status`, `role_type`, `created_by`, `created`, `modified`) VALUES (NULL, 'sample_internal_registrant', 'active', '3', '222', current_timestamp(), NULL);

INSERT INTO `user_roles` (`id`, `role`, `status`, `role_type`, `created_by`, `created`, `modified`) VALUES (NULL, 'production_internal_registrant', 'active', '2', '222', current_timestamp(), NULL);

UPDATE `user_roles` SET `role_type` = '1' WHERE `user_roles`.`id` = 1;
UPDATE `user_roles` SET `role_type` = '1' WHERE `user_roles`.`id` = 2;
UPDATE `user_roles` SET `role_type` = '1' WHERE `user_roles`.`id` = 3;
UPDATE `user_roles` SET `role_type` = '1' WHERE `user_roles`.`id` = 4;
UPDATE `user_roles` SET `role_type` = '1' WHERE `user_roles`.`id` = 6;
UPDATE `user_roles` SET `role_type` = '1' WHERE `user_roles`.`id` = 7;
UPDATE `user_roles` SET `role_type` = '1' WHERE `user_roles`.`id` = 8;


CREATE TABLE `sw_documents` (
  `id` int(11) NOT NULL,
  `sample_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `uploaded_document` varchar(100) DEFAULT NULL,
  `note` mediumtext DEFAULT NULL,
  `status` enum('pending','received','rejected','approved') NOT NULL DEFAULT 'pending',
  `tracking_number` varchar(200) DEFAULT NULL,
  `lot_history` varchar(100) DEFAULT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `modified` timestamp NULL DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL,
  `active_status` tinyint(1) DEFAULT 0 COMMENT '0=''active'', 2= ''deleted'''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
ALTER TABLE `sw_documents`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `sw_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;


CREATE TABLE `sw_document_types` (
  `id` int(11) NOT NULL,
  `document_name` varchar(200) NOT NULL,
  `user_role` varchar(200) NOT NULL,
  `status` int(1) NOT NULL DEFAULT 0 COMMENT '''0'' => ''active'',''2'' => ''deleted''',
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL,
  `modified` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `sw_document_types`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `sw_document_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;


INSERT INTO `sw_document_types` (`id`, `document_name`, `user_role`, `status`, `created`, `created_by`, `modified`, `modified_by`) VALUES
(1, 'Sample Shipment Information', '1,2,4,5', 0, NULL, 0, '0000-00-00 00:00:00', 0),
(2, 'Requestor Feedback', '1,2,4,5', 0, NULL, 0, '0000-00-00 00:00:00', 0),
(3, 'TTCA Update', '1,2,4,5', 0, NULL, 0, '0000-00-00 00:00:00', 0),
(4, 'Final Route release to GWS', '1,2,4,5', 0, NULL, 0, '0000-00-00 00:00:00', 0);

CREATE TABLE `sw_messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` longtext NOT NULL,
  `is_read` tinyint(4) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `sample_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



ALTER TABLE `sw_messages`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `sw_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

CREATE TABLE `sw_message_read_status` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `read_by` int(11) NOT NULL,
  `created_on` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `sw_message_read_status`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `sw_message_read_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

CREATE TABLE `sw_sample_requests` (
  `id` int(11) NOT NULL,
  `sample_requestid` varchar(100) NOT NULL,
  `group_no` int(11) DEFAULT NULL,
  `version_no` int(11) DEFAULT NULL,
  `project_name` varchar(100) NOT NULL,
  `schematic` varchar(100) DEFAULT NULL,
  `engineer_in_charge` int(11) DEFAULT NULL,
  `sample_for` int(11) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `business_unit` int(11) NOT NULL,
  `confidential_level` varchar(100) NOT NULL,
  `expedite_flag` varchar(100) NOT NULL,
  `wafer_type` int(11) DEFAULT NULL,
  `specifications` varchar(255) DEFAULT NULL,
  `desired_delivery_date` date DEFAULT NULL,
  `estimated_delivery_date` date DEFAULT NULL,
  `wafer_count` int(11) DEFAULT NULL,
  `shipped_wafer_count` int(11) DEFAULT NULL,
  `shipping_address` varchar(255) DEFAULT NULL,
  `stakeholders` varchar(255) DEFAULT NULL,
  `sorting_order` int(11) DEFAULT NULL,
  `order_flag` int(11) NOT NULL DEFAULT 0,
  `status` varchar(100) NOT NULL,
  `comments` varchar(100) DEFAULT NULL,
  `is_deleted` tinyint(2) NOT NULL DEFAULT 0,
  `created` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `modified` timestamp NULL DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `sw_sample_requests` ADD `flag` INT(11) NOT NULL DEFAULT '0' AFTER `is_deleted`;

ALTER TABLE `sw_sample_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sample_for` (`sample_for`);

ALTER TABLE `sw_sample_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `sw_sample_requests`
  ADD CONSTRAINT `sw_sample_requests_ibfk_1` FOREIGN KEY (`sample_for`) REFERENCES `users` (`id`);
COMMIT;

CREATE TABLE `pr_notifications` (
  `id` int(11) NOT NULL,
  `plugin_name` enum('tel','production','sample_wafer') NOT NULL,
  `module_name` varchar(100) NOT NULL,
  `record_id` int(11) NOT NULL,
  `notification_text` varchar(255) NOT NULL,
  `notification_link_text` varchar(50) NOT NULL,
  `notification_link_url` varchar(255) NOT NULL,
  `user_role_id` int(11) NOT NULL,
  `status` enum('active','inactive','deleted') NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  `modified_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `pr_notifications`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `pr_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;


CREATE TABLE `pr_notification_status` (
  `id` int(11) NOT NULL,
  `pr_notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_read` tinyint(4) DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `pr_notification_status`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pr_notification_id` (`pr_notification_id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `pr_notification_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `pr_notification_status`
  ADD CONSTRAINT `pr_notification_status_ibfk_1` FOREIGN KEY (`pr_notification_id`) REFERENCES `pr_notifications` (`id`),
  ADD CONSTRAINT `pr_notification_status_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_GROUP', '0', 'Group', 'グループ', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_VERSION', '0', 'Version', 'バージョン', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_CHECK_SAMPLE_REQUEST_STATUS', '0', 'Check Sample Request Status', 'サンプルリクエストのステータスを確認する', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_EDIT_TITLE', '0', 'Edit Sample Request', 'サンプルリクエストの編集', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_UPLOADED_DATE', '0', 'Uploaded Date', 'アップロード日', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_NEW_VERSION_MINOR', '0', 'New Version Minor', '新しいバージョンマイナー', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_NEW_VERSION_MAJOR', '0', 'New Version Major', '新バージョンメジャー', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_LOT_HISTORY', '0', 'Lot History', 'たくさんの歴史', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_VIEW_HEADING_SAMPLE_REQUEST', '0', 'Sample Request', 'サンプルリクエスト', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_VERSIONS', '0', 'Versions', 'バージョン', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_ALL_VERSION', '0', 'All Version', 'すべてのバージョン', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_NEW_VERSION', '0', 'New Version', '新しいバージョン', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_VERSION_REQUESTS', '0', 'Version Requests', 'バージョンリクエスト', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_REVIEW_PENDING', '0', 'Review Pending', 'レビュー保留中', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_APPROVE', '0', 'Approve', '承認', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_SEND_FOR_REQUESTER_REVIEW', '0', 'Approve', 'リクエスターレビューのために送信', '', '');

INSERT INTO `language_settings` (`language_variable`, `status`, `lang_eng`, `lang_jap`, `help_eng`, `help_japp`) VALUES
('SW_MOVE_TO_REQUEST', '0', 'Move to Request', 'リクエストに移動', '', '');

UPDATE `language_settings` SET  `lang_eng` = 'Version (Major)' , `lang_jap` = 'バージョン（メジャー）' WHERE language_variable = 'SW_GROUP';

UPDATE `language_settings` SET  `lang_eng` = 'Version (Minor)' , `lang_jap` = 'バージョン（マイナー）' WHERE language_variable = 'SW_VERSION';
