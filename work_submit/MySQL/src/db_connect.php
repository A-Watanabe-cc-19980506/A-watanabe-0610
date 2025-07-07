<?php


$host = 'db';          
$db_name = 'database'; 
$user = 'user';        
$password = 'password';

$dsn = "mysql:host={$host};dbname={$db_name};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  
        PDO::ATTR_EMULATE_PREPARES => false,              
    ]);


} catch (PDOException $e) {
    error_log("データベース接続失敗: " . $e->getMessage() . " 接続情報: Host={$host}, DBName={$db_name}, User={$user}");

    throw $e;
}


?>