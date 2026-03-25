CREATE TABLE contact_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name CHAR(30) NOT NULL,
    age INT NOT NULL,
    gender INT NOT NULL,
    question TEXT NOT NULL,
    display_flg BOOLEAN NOT NULL,
    request TEXT
)DEFAULT CHARSET=utf8mb4;
ALTER TABLE contact_info CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;