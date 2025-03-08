CREATE TABLE contact_info (
	id int auto_increment NOT NULL PRIMARY KEY,
	name char(30) NOT NULL,
	age int(1) NOT NULL,
	gender int(1) NOT NULL,
	question TEXT NOT NULL,
	display_flg BOOLEAN NOT NULL,
	request TEXT
);