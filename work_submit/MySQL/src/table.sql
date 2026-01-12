CREATE TABLE `contact_info` (
    `id` int NOT NULL AUTO_INCREMENT,
    `name` varchar(30) NOT NULL,
    `age` tinyint NOT NULL,
    `gender` tinyint NOT NULL,
    `question` text NOT NULL,
    `display_flg` tinyint(1) NOT NULL DEFAULT 0,
    `request` text NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;