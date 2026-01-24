<?php

  $dsn = 'mysql:host=db;dbname=database;charset=utf8mb4';
  $user = 'user';
  $pass = 'password';

try {
  $pdo = new PDO($dsn, $user, $pass);

  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
  echo '接続失敗しました。';
  echo $e->getMessage();
}
?>