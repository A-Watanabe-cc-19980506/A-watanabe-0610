CREATE TABLE `contact_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` char(30) NOT NULL,
  `age` int NOT NULL,
  `gender` int NOT NULL,
  `question` text NOT NULL,
  `display_flg` BOOLEAN NOT NULL,
  `request` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT DEFAULT CHARSET=utf8mb4