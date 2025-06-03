@CREATE DATABASE IF NOT EXISTS `database`;

USE `database`;

CREATE TABLE IF NOT EXISTS `contact_info` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` int(1) NOT NULL COMMENT '1:20歳未満, 2:20~29歳,3:30~39歳,4:40~49歳,5:50~59歳,6:60~69歳,7:70歳以上',
  `gender` int(1) NOT NULL COMMENT '1:男性, 2:女性',
  `question` TEXT NOT NULL,
  `display_flg` boolean NOT NULL,
  `request` TEXT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
