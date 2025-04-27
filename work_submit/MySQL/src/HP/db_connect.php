<?php
function dbConnect() {
    $host = 'db'; // DockerComposeのサービス名をホスト名として使う
    $db = 'database';
    $charset = 'utf8mb4';
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $user = 'user';
    $pass = 'password';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try { //例外
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {  //tryでエラーが発生した場合、catchを実行
        die("データベース接続エラー: " . $e->getMessage());
    }
}
?>