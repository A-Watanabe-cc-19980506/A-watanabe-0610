CREATE TABLE contact_info (
id int auto_increment primary key,
name char(30),
age int NOT NULL,
gender int NOT NULL,
inquery TEXT NOT NULL,
display_flg  TINYINT(1) NOT NULL DEFAULT 0,
request TEXT
);