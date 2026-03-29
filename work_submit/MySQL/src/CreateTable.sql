CREATE TABLE `contact_info` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(30) NOT NULL,
  `age` INT NOT NULL,
  `gender` INT NOT NULL,
  `question` TEXT NOT NULL,
  `display_flg` TINYINT(1) NOT NULL,
  `request` TEXT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci