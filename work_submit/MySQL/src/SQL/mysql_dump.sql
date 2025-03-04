-- テーブルダンプsql文を記載 --

-- データベースの使用を宣言
USE database;

-- テーブルを作成
CREATE TABLE contact_info (
id int auto_increment primary key not null,
name char(30) not null, 
age int(1) not null,
gender int(1) not null,
question text not null,
display_flg boolean not null,
request text
);
