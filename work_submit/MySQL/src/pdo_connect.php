<?php
$host = 'db'; 
$dbname = 'database'; 
$user = 'user';      
$password = 'password'; 

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo '✅ PDO接続に成功しました！';
} catch (PDOException $e) {
    echo '❌ 接続失敗: ' . $e->getMessage();
}
?>

<?php
try {
    $pdo = new PDO(
        'mysql:host=db;dbname=database;charset=utf8mb4',
        'user',
        'password',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    echo 'DB接続エラー: ' . $e->getMessage();
    exit;
}