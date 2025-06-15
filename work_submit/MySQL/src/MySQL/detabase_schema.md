CREATE TABLE `inquiries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `age` varchar(20) NOT NULL,
  `gender` tinyint(1) NOT NULL,
  `message` text NOT NULL,
  `request` text NOT NULL,
  `publish` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`))
  