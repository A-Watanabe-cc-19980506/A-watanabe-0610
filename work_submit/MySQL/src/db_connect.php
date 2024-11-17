<?php
$host = 'db';  // データベースサーバーのホスト名
$dbname = 'database';   // 使用するデータベース名
$username = 'user';    // データベースのユーザー名
$password = 'password';        // データベースのパスワード

try {
    // PDOオブジェクトの作成と接続
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // 接続エラーの発生を例外として処理
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // エラーメッセージを表示
    echo 'データベース接続エラー: ' . $e->getMessage();
}
?>
