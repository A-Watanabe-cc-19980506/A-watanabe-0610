<?php
$dsn = 'mysql:host=db;port=3306;dbname=work;charset=utf8';
$user = 'root';
$password = 'password';

try {
  $pdo = new PDO($dsn, $user, $password);

  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  echo '接続失敗: ' . $e->getMessage();
  exit;
}