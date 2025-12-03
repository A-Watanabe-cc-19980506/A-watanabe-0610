CREATE TABLE contact_info(
   id INT AUTO_INCREMENT NOT NULL,
   name CHAR(30) NOT NULL,
   age INT(1) NOT NULL,
   gender INT NOT NULL,
   question TEXT NOT NULL,
   display_flg BOOLEAN NOT NULL,
   request TEXT,
   PRIMARY KEY(id)
);
