<?php
// DB接続テスト用

require_once __DIR__ . '/ab.php';

try {
    $pdo = getPdo();
    echo 'データベース接続成功！';
} catch (PDOException $e) {
    echo '接続エラー：' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
