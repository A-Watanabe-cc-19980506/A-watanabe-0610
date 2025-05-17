CREATE DATABASE IF NOT EXISTS `database` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `database`;

CREATE TABLE 'contact_info' (
        id int AUTO_INCREMENT NOT NULL PRIMARY KEY,
        name char(30) NOT NULL,
        age int(1) NOT NULL,
        gender int(1) NOT NULL,
        question text NOT NULL,
        display_flg boolean NOT NULL,
        request text
    );