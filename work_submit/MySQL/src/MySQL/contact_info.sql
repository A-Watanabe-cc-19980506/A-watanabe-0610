CREATE TABLE IF NOT EXISTS `contact_info` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,         
  `age` int NOT NULL,                  
  `gender` int NOT NULL,               
  `content` text NOT NULL,             
  `request` text NULL,                 
  `display_flg` tinyint(1) NOT NULL DEFAULT 0,  
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
