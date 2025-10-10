<?php
try {
  $pdo = new PDO(
    'mysql:host=db;dbname=database;charset=utf8mb4',
    'user',
    'password'
  );
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  exit('接続失敗: ' . $e->getMessage());
}
