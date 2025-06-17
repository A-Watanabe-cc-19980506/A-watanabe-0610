CREATE TABLE `contact_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` char(30)  NOT NULL,
  `age` int NOT NULL,
  `gender` int NOT NULL,
  `question` text NOT NULL,
  `display_flg` tinyint(1) NOT NULL DEFAULT '0',
  `request` text NOT NULL,
  PRIMARY KEY (`id`))