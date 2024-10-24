<?php
try {
    $host = 'db';  // Dockerサービス名
    $db   = 'database';
    $user = 'user';
    $pass = 'password';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);

    echo "データベース接続成功！\n";

    // テーブル一覧を取得
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "テーブル一覧:\n";
    foreach ($tables as $table) {
        echo "- $table\n";
    }

} catch (\PDOException $e) {
    echo "接続エラー: " . $e->getMessage() . "\n";
}

try {
    // ... 既存の接続コード ...

    echo "データベース接続成功！\n";

    // テーブル一覧を取得
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "テーブル一覧:\n";
    foreach ($tables as $table) {
        echo "- $table\n";
    }

    // contact_infoテーブルの構造を確認
    $stmt = $pdo->query("DESCRIBE contact_info");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "\ncontact_infoテーブルの構造:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']} ({$column['Type']})\n";
    }

    // contact_infoテーブルのデータ数を確認
    $stmt = $pdo->query("SELECT COUNT(*) FROM contact_info");
    $count = $stmt->fetchColumn();

    echo "\ncontact_infoテーブルのデータ数: $count\n";

} catch (\PDOException $e) {
    echo "エラー: " . $e->getMessage() . "\n";
}