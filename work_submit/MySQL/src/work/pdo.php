

<?php
$dsn = 'mysql:host=db;dbname=database;charset=utf8mb4';
$user = 'user';
$password = 'password';

try{
  $dbh = new PDO($dsn,
  $user,
  $password,
  [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);

} catch (PDOException $e){
   $e->getMessage();
}
?>