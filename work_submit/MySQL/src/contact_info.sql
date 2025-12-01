CREATE TABLE
    contact_info (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name CHAR(30) NOT NULL,
        age INT NOT NULL,
        gender INT NOT NULL,
        question TEXT NOT NULL,
        display_flg BOOLEAN NOT NULL,
        request TEXT NOT NULL
    );