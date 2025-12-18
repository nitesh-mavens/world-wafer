

CREATE TABLE `synonym_values` (
  `id` int(11) NOT NULL,
  `synonym_id` int(11) NOT NULL,
  `process_type_id` int(11) NOT NULL,
  `parameter_id` int(11) NOT NULL,
  `parameter_values_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;



INSERT INTO `synonym_values` (`id`, `synonym_id`, `process_type_id`, `parameter_id`, `parameter_values_id`) VALUES
(1, 1, 3, 9, 4),
(2, 2, 3, 9, 988),
(3, 2, 3, 9, 992),
(4, 2, 3, 9, 4),
(5, 3, 3, 9, 4),
(6, 4, 3, 9, 981),
(7, 4, 3, 9, 984),
(8, 5, 3, 9, 982);


ALTER TABLE `synonym_values`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `synonym_values`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

