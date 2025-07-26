/*CREATE TABLE 文*/

CREATE TABLE contact_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name CHAR(30) NOT NULL,
  age INT(1) NOT NULL,
  gender INT(1) NOT NULL,
  question TEXT NOT NULL,
  display_flg BOOLEAN NOT NULL,
  request TEXT
);