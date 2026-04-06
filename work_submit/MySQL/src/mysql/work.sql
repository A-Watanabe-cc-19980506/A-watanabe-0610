USE `database`;

CREATE TABLE contacts (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name CHAR(30) NOT NULL,
	age INT(1) NOT NULL,
	gender INT(1) NOT NULL,
	question TEXT NOT NULL,
	display_flg BOOLEAN NOT NULL,
	request TEXT,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

SELECT * FROM contacts;