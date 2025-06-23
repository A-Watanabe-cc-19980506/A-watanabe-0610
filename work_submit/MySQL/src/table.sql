CREATE TABLE contact_info 
(id int AUTO_INCREMENT PRIMARY KEY NOT NULL, 
name CHAR(30) NOT NULL, 
age INT NOT NULL, 
gender INT,
question TEXT NOT NULL, 
display_flg BOOLEAN NOT null, 
request TEXT);