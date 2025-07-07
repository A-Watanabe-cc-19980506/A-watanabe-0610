CREATE TABLE contact_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    age INT(1) NOT NULL,
    gender INT(1), 
    question TEXT NOT NULL,
    display_flg BOOLEAN NOT NULL,
    request TEXT, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
