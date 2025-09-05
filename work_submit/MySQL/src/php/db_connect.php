<?php
// データベース接続情報
// docker-compose.ymlで定義したサービス名、データベース名、ユーザー名、パスワードを使用
$host = 'db';
$dbname = 'database';     
$user = 'user';           
$password = 'password';   

try {
    // PDO接続を確立
    $pdo = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8mb4", $user, $password);

    // エラーモードを例外に設定
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // 接続失敗時の処理
    echo "データベース接続エラー: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit();
}
?>