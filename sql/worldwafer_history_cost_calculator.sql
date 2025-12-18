

CREATE TABLE `cost_calculator_detail_history` (
  `id` int(11) NOT NULL,
  `cost_calculator_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `cost_calculator_lot_details_id` int(11) DEFAULT NULL,
  `recipe_id` int(11) DEFAULT NULL,
  `tool_cost` float DEFAULT NULL,
  `s1` tinyint(4) DEFAULT NULL,
  `s2` tinyint(4) DEFAULT NULL,
  `s3` tinyint(4) DEFAULT NULL,
  `s4` tinyint(4) DEFAULT NULL,
  `s5` tinyint(4) DEFAULT NULL,
  `s6` tinyint(4) DEFAULT NULL,
  `s7` tinyint(4) DEFAULT NULL,
  `s8` tinyint(4) DEFAULT NULL,
  `s9` tinyint(4) DEFAULT NULL,
  `s10` tinyint(4) DEFAULT NULL,
  `s11` tinyint(4) DEFAULT NULL,
  `s12` tinyint(4) DEFAULT NULL,
  `s13` tinyint(4) DEFAULT NULL,
  `s14` tinyint(4) DEFAULT NULL,
  `s15` tinyint(4) DEFAULT NULL,
  `s16` tinyint(4) DEFAULT NULL,
  `s17` tinyint(4) DEFAULT NULL,
  `s18` tinyint(4) DEFAULT NULL,
  `s19` tinyint(4) DEFAULT NULL,
  `s20` tinyint(4) DEFAULT NULL,
  `s21` tinyint(4) DEFAULT NULL,
  `s22` tinyint(4) DEFAULT NULL,
  `s23` tinyint(4) DEFAULT NULL,
  `s24` tinyint(4) DEFAULT NULL,
  `s25` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;



CREATE TABLE `cost_calculator_history` (
  `id` int(11) NOT NULL,
  `cost_calculator_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `site_id` int(11) NOT NULL,
  `wafer_provided_by` int(11) DEFAULT NULL,
  `wafer_id` int(11) DEFAULT NULL,
  `wafer_cost` float DEFAULT NULL,
  `wafer_count` int(11) NOT NULL,
  `recipe_file` varchar(255) DEFAULT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '0' COMMENT '"0" => ''active, "1" => "Inactive"',
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int(11) NOT NULL,
  `modified` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP,
  `modified_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


CREATE TABLE `cost_calculator_lot_detail_history` (
  `id` int(11) NOT NULL,
  `cost_calculator_id` varchar(100) NOT NULL,
  `lot_id` varchar(100) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `es1` int(11) DEFAULT NULL,
  `es2` int(11) DEFAULT NULL,
  `es3` int(11) DEFAULT NULL,
  `es4` int(11) DEFAULT NULL,
  `es5` int(11) DEFAULT NULL,
  `es6` int(11) DEFAULT NULL,
  `es7` int(11) DEFAULT NULL,
  `es8` int(11) DEFAULT NULL,
  `es9` int(11) DEFAULT NULL,
  `es10` int(11) DEFAULT NULL,
  `es11` int(11) DEFAULT NULL,
  `es12` int(11) DEFAULT NULL,
  `es13` int(11) DEFAULT NULL,
  `es14` int(11) DEFAULT NULL,
  `es15` int(11) DEFAULT NULL,
  `es16` int(11) DEFAULT NULL,
  `es17` int(11) DEFAULT NULL,
  `es18` int(11) DEFAULT NULL,
  `es19` int(11) DEFAULT NULL,
  `es20` int(11) DEFAULT NULL,
  `es21` int(11) DEFAULT NULL,
  `es22` int(11) DEFAULT NULL,
  `es23` int(11) DEFAULT NULL,
  `es24` int(11) DEFAULT NULL,
  `es25` int(11) DEFAULT NULL,
  `updated` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `cost_calculator_detail_history`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `cost_calculator_history`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `cost_calculator_lot_detail_history`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `cost_calculator_detail_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `cost_calculator_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `cost_calculator_lot_detail_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

