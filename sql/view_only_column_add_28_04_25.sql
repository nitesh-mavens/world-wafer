
ALTER TABLE `sites` CHANGE `view_only_message` `view_only_message` LONGTEXT CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL DEFAULT NULL;
UPDATE `sites` SET `view_only_message` = '新システムリリース準備に伴い、本システムは現在Read only modeとなっています。\n\nお手数をお掛けしますが、詳細（リリースTimeline、トレーニング等）は下記Linkの通知にてご確認ください。随時状況は更新/共有します。 </br>\nLink: <a target=\"_blank\" href=\"/webroot/System_down_read_only_notification.pdf\" >Click Here</a></br>\n</br>\nThis system is currently in read only mode due to preparations for the new system release.\n\nFor details (release timeline, training, etc.), please see above linked notice.\n' WHERE `sites`.`id` = 1;

UPDATE `sites` SET `view_only_msg_sws` = 'Starting May 06, 2025, SWS users will be re-directed to the new SWS system at<a target=\"_blank\" href=\"https://teloutappa01.asia.tel.com/TELGWS_Th/Login\">Click Here</a>. For any questions please reach out to Cheryl Alix at <a href=\"mailto:cheryl.alix@us.tel.com\">cheryl.alix@us.tel.com</a>, Mike Talone at <a href=\"mailto:michael.talone@us.tel.com\">michael.talone@us.tel.com</a>' WHERE `sites`.`id` = 1;

DROP TRIGGER IF EXISTS `SiteInsert`;
DELIMITER ;;
CREATE TRIGGER `SiteInsert` AFTER INSERT ON `sites` FOR EACH ROW BEGIN 
INSERT INTO worldwaferdb_history.site_history (sites_id,site_name,flag,currency,currency_symbol,country, is_outside_japan_shipping ,status,view_only,view_only_message,view_only_msg_sws,created_by,modified_by,created,modified) 
VALUES (NEW.id,NEW.site_name,NEW.flag,NEW.currency,NEW.currency_symbol,NEW.country,NEW.is_outside_japan_shipping, NEW.status,New.view_only,New.view_only_message,New.view_only_msg_sws,NEW.created_by,NEW.modified_by,now(),now()); 

END;;
DELIMITER ;


DROP TRIGGER IF EXISTS `SiteUpdate`;
DELIMITER ;;
CREATE TRIGGER `SiteUpdate` AFTER UPDATE ON `sites` FOR EACH ROW BEGIN INSERT INTO worldwaferdb_history.site_history (sites_id,site_name,flag,currency,currency_symbol,country,is_outside_japan_shipping, status,view_only, view_only_message,view_only_msg_sws,created_by,modified_by,created,modified)
VALUES (NEW.id,NEW.site_name,NEW.flag,NEW.currency,NEW.currency_symbol,NEW.country,NEW.is_outside_japan_shipping, NEW.status,New.view_only,New. view_only_message,New.view_only_msg_sws,NEW.created_by,NEW.modified_by,now(),now()); 

END;;
DELIMITER ;

