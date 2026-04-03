USE `database`;

CREATE TABLE `contact_info` (
  `id` INT AUTO_INCREMENT PRIMARY KEY NOT NULL, 
  `name` CHAR(30) NOT NULL,                    
  `age` INT NOT NULL,                        
  `gender` INT NOT NULL,                     
  `question` TEXT NOT NULL,                     
  `display_flg` BOOLEAN NOT NULL,              
  `request` TEXT                                
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;