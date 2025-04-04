CREATE TABLE contact_info (
id int auto_increment primary key,
NAME char(30),
age TEXT NOT NULL,
gender TEXT NOT NULL,
inquery TEXT NOT NULL,
display_flg  TINYINT(1) NOT NULL DEFAULT 0,
request TEXT
);