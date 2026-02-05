CREATE TABLE IF NOT EXISTS contact_info (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    age INT NOT NULL,
    gender INT NOT NULL,
    question TEXT NOT NULL,
    request TEXT,
    display_flg TINYINT NOT NULL DEFAULT 1,
);