<?php
$host = 'db';
$db_name = 'database';
$db_user = 'user';
$db_password = 'password';

// try 正常な処理
try{
  $pdo = new PDO("mysql:host=db;dbname=database;charset=utf8mb4", "user", "password");
  echo "接続に成功";
}
// catch もしエラーが出た場合の処理
catch(PDOException $e){
  echo "接続に失敗しました。" . $e->getMessage();
  exit ();
}
?>