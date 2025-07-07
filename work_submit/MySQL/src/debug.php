<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>デバッグ情報</h1>";

echo "<h2>セッション情報</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>POST情報</h2>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

echo "<h2>データベース接続テスト</h2>";
try {
    require_once 'db_connect.php';
    
    if (isset($pdo)) {
        echo "✓ PDOオブジェクトが正常に作成されました<br>";
        
        // 接続テスト
        $stmt = $pdo->query('SELECT 1 as test');
        $result = $stmt->fetch();
        echo "✓ データベース接続テスト成功: " . $result['test'] . "<br>";
        
        // テーブル存在確認
        $stmt = $pdo->query("SHOW TABLES LIKE 'contact_info'");
        if ($stmt->rowCount() > 0) {
            echo "✓ contact_infoテーブルが存在します<br>";
        } else {
            echo "✗ contact_infoテーブルが存在しません<br>";
        }
        
    } else {
        echo "✗ PDOオブジェクトが作成されていません<br>";
    }
    
} catch (Exception $e) {
    echo "✗ データベース接続エラー: " . $e->getMessage() . "<br>";
}

echo "<h2>PHP設定情報</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? '有効' : '無効') . "<br>";

echo "<h2>エラーログ確認</h2>";
$error_log = ini_get('error_log');
echo "エラーログファイル: " . ($error_log ?: 'デフォルト') . "<br>";

if (file_exists($error_log)) {
    echo "エラーログの最後の10行:<br>";
    echo "<pre>";
    $lines = file($error_log);
    $last_lines = array_slice($lines, -10);
    foreach ($last_lines as $line) {
        echo htmlspecialchars($line);
    }
    echo "</pre>";
}
?> 