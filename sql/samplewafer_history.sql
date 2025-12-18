

CREATE TABLE `sw_sample_request_history` (
  `id` int(11) NOT NULL,
  `sample_request_id` int(11) NOT NULL,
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
  `created` timestamp NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `modified` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `modified_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `sw_sample_request_history` ADD `flag` INT(11) NOT NULL DEFAULT '0' AFTER `is_deleted`;

ALTER TABLE `sw_sample_request_history`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `sw_sample_request_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;


CREATE TABLE `sw_document_history` (
  `id` int(11) NOT NULL,
  `sample_request_id` int(11) NOT NULL,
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


ALTER TABLE `sw_document_history`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `sw_document_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;
