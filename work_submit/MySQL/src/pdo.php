<?php
$dsn = 'mysql:host=db;port=3306;dbname=database;charset=utf8';
$user = 'user';
$password = 'password';

try {
  $pdo = new PDO($dsn, $user, $password);

  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
  catch (PDOException $e) {
    error_log("DB接続エラー: " . $e->getMessage());
    echo '現在、システムに一時的な不具合が発生しています。時間をおいて再度お試しください。';
  exit;
}