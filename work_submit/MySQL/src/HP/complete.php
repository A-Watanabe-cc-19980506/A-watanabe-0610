<?php
  if(!$_POST){
    header('Location: /HP/work.php');
  }
?>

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

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {
        die("データベース接続エラー: " . $e->getMessage());
    }
}

// 接続テスト
$pdo = dbConnect();
if ($pdo) {
    echo "Docker上のMySQLデータベースへの接続に成功しました。\n";
    $pdo = null; // 接続を閉じる
}
?>

<head>
        <link rel="stylesheet" href="work.css">
</head>
<html>
<h2 id="complete">お問い合わせいただき、誠にありがとうございました。</h2>
<a  id="return_top" href="/HP/work.php">トップへ戻る</a>
</html>