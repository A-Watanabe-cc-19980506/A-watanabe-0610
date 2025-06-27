--HeidiSQLテーブル--
CREATE TABLE contact_info (
    id int AUTO_INCREMENT NOT NULL PRIMARY KEY,
    name char(30) NOT NULL,
    age int NOT NULL,
    gender int(1) NOT NULL,
    question text NOT NULL,
    display_flg boolean NOT NULL,
    request text
)