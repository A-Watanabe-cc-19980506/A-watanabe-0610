--　contact_infoのsql文
CREATE TABLE contact_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  age INT NOT NULL,
  gender INT NOT NULL,
  question TEXT NOT NULL,
  request TEXT,
  display_flg TINYINT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);