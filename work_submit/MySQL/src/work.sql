-- contact_infoのテーブル作成
CREATE TABLE contact_info(
  id int auto_increment NOT NULL,
  name char(30) NOT NULL,
  age int(1) NOT NULL,
  gender INT(1) NOT NULL,
  question text NOT NULL,
  display_flg boolean NOT NULL,
  request text,
  PRIMARY KEY(id)
);