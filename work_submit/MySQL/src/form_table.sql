-- データベース使用
USE database;

CREATE TABLE contact_info(
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT 'ユーザーID',
    name VARCHAR(30) NOT NULL COMMENT '名前',
    age INT(1) NOT NULL COMMENT '年齢',
    gender INT(1) NOT NULL COMMENT '性別',
    content TEXT NOT NULL COMMENT '質問',
    display_flg BOOLEAN NOT NULL COMMENT '公開フラグ',
    request TEXT NULL COMMENT '要望'
) COMMENT = 'お問い合わせ情報' ;

-- Dockerコンテナ内でMySQLコマンドを実行、ローカルのSQLファイルの読み込ませコマンド
-- docker exec -i db mysql -u user -p database < form_table.sql