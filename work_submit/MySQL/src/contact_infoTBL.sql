CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    age INT NOT NULL,
    gender INT NOT NULL,
    question TEXT NOT NULL,
    display_flg BOOLEAN NOT NULL,
    request TEXT
);