DROP TABLE IF EXISTS `home`;

CREATE TABLE `home` (
  `id` int(11) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `heading_text` text CHARACTER SET utf8 NOT NULL,
  `heading_text_japan` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `logo_image` varchar(100) DEFAULT NULL,
  `links` varchar(100) DEFAULT NULL,
  `is_inculded` enum('0','1') NOT NULL DEFAULT '0' COMMENT '"0" => YES, "1" => NO',
  `sort_order` int(11) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `home`
--

INSERT INTO `home` (`id`, `type`, `heading_text`, `heading_text_japan`, `logo_image`, `links`, `is_inculded`, `sort_order`, `created_by`, `modified_by`, `created`, `modified`) VALUES
(1, 'heading', 'Welcome to Global Web Service <br>ようこそ、Global Wafer Service', NULL, 'globe_logo.png', '1,2,3', '0', NULL, 0, 222, '2022-04-25 22:50:12', '2022-05-10 22:07:38'),
(2, 'list', 'backside_contamination_specs', '裏面汚染仕様', '', '', '0', 1, 222, 222, '2022-05-16 05:36:28', '2022-05-16 06:55:38'),
(3, 'list', 'news_announcements', 'ニュース/お知らせ', '', 'admin/news-announcements/', '0', 4, 222, 222, '2022-05-16 05:36:28', '2022-05-16 06:55:38'),
(4, 'list', 'sample_wafer', 'サンプルウェーハ', '', 'sample-wafer/sw-sample-requests', '0', 8, 222, 222, '2022-05-16 05:36:28', '2022-05-16 06:55:38'),
(5, 'list', 'place_order', '注文する', '', 'admin/orders/add/', '0', 5, 222, 222, '2022-05-16 05:36:28', '2022-05-16 06:55:38'),
(6, 'list', 'production_control', '生産管理', '', 'production/', '0', 7, 222, 222, '2022-05-16 05:36:28', '2022-05-16 06:55:38'),
(7, 'list', 'contacts', 'お問い合わせ', '', '', '0', 2, 222, 222, '2022-05-16 05:36:29', '2022-05-16 06:55:38'),
(8, 'list', 'process_capability', 'プロセス能力', '', '', '0', 6, 222, 222, '2022-05-16 05:36:29', '2022-05-16 06:55:38'),
(9, 'list', 'GWS_manual', 'GWSマニュアル', '', '', '0', 3, 222, 222, '2022-05-16 05:36:29', '2022-05-16 06:55:38');


ALTER TABLE `home`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `home`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;