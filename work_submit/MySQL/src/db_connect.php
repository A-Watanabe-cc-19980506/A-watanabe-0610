<?php
$servername = "mysql-db-1";
$username = "user";
$password = "password";
$dbname = "database";

try {
  $pdo = new PDO('mysql:host=mysql-db-1;dbname=database;charset=utf8', 'user', 'password',[
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
}catch (PDOException $e) {
  echo "エラー: " . $e->getMessage();
  exit;
}
?>