<?php

//データソース名(ホスト名、DB名、文字コード)、ユーザー名、パスワードを定義
$dsn      = 'mysql:host=db;dbname=database;charset=utf8';
$user     = 'user';
$password = 'password';

//オプションを定義
$options = [
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    //上のデータを引数に入れて、PDOインスタンスを作成
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    echo '接続失敗' . $e->getMessage();
    exit();
}
?>
