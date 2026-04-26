USE `database`;
CREATE TABLE contact_info(
    id INT AUTO_INCREMENT NOT NULL,
    name char(30) NOT NULL,
    age INT NOT NULL,
    gender INT NOT NULL,
    question TEXT NOT NULL,
    display_flg BOOLEAN NOT NULL,
    request TEXT,
    PRIMARY KEY(id)
)ENGINE=InnoDB CHARSET=utf8mb4;
