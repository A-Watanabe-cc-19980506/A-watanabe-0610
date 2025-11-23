<?php
$host = 'db';
$dbname = 'database';
$user = 'user';
$pass = 'password';

try {
    //PDOインスタンスを作成してデータベースに接続
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    // エラーモードを例外に設定し、エラー発生時にPDOExceptionをスローさせる
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // プリペアドステートメントのエミュレーションを無効にする（セキュリティ向上）
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    // 接続失敗時の処理
    echo "データベース接続エラー: " . $e->getMessage();
    exit();
}
?>