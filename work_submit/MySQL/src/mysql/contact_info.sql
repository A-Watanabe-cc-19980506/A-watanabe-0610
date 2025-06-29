CREATE TABLE contact_info (
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL, 
    name CHAR(30) NOT NULL, 
    age INT(1) NOT NULL, 
    gender INT(1) NOT NULL, 
    question TEXT NOT NULL, 
    display_flg TINYINT(1) NOT NULL DEFAULT 0, 
    request TEXT
);