

CREATE TABLE `synonyms` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `process_type_id` int(11) NOT NULL,
  `parameter_id` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '0' COMMENT '"0" => ''active, "1" => "Inactive"',
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;



INSERT INTO `synonyms` (`id`, `name`, `process_type_id`, `parameter_id`, `status`, `created_by`, `modified_by`, `created`, `modified`) VALUES
(1, 'oxide', 3, 9, '0', 222, 0, '2021-06-08 14:09:12', '2021-06-08 14:09:12'),
(2, 'HARP', 3, 9, '0', 222, 0, '2021-06-08 14:10:32', '2021-06-08 14:10:32'),
(3, 'Low Density TEOS', 3, 9, '0', 222, 0, '2021-06-08 14:11:22', '2021-06-08 14:11:22'),
(4, 'HfO', 3, 9, '0', 222, 0, '2021-06-08 14:14:27', '2021-06-08 14:14:27'),
(5, 'ZrO', 3, 9, '0', 222, 0, '2021-06-08 14:16:28', '2021-06-08 14:16:28');


ALTER TABLE `synonyms`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `synonyms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

