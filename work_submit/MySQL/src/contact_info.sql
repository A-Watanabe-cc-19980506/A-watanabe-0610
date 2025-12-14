--contact_infoテーブル作成
CREATE TABLE contact_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name CHAR(30) NOT NULL,
  age INT NOT NULL,
  gender INT NOT NULL,
  question TEXT NOT NULL,
  display_flg TINYINT(1) NOT NULL,
  request TEXT  NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);