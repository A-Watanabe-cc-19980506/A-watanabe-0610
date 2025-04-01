CREATE TABLE contact_info(
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    name CHAR(30) NOT NULL,
    age INT(1) NOT null,
    gender INT(1) NOT null,
    question TEXT NOT null,
    display_flg BOOLEAN NOT null,
    request TEXT NOT NULL
    );