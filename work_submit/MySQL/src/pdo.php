<?php
try {
    $dbh = new PDO("mysql:host=db;dbname=database", "user", "password");
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // エラーモードを例外に設定
    // 存在しないテーブルにアクセスしてみる（例：SELECT）
    $stmt = $dbh->query("SELECT * FROM contact_info");

} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Base table or view not found') !== false) {
        $create_table_query = "CREATE TABLE contact_info (
        id int AUTO_INCREMENT NOT NULL PRIMARY KEY,
        name char(30) NOT NULL,
        age int(1) NOT NULL,
        gender int(1) NOT NULL,
        question text NOT NULL,
        display_flg boolean NOT NULL,
        request text
    )";
    $dbh->exec($create_table_query);
    }
} ?>