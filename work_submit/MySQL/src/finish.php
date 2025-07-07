<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

if (!isset($_POST['token'], $_SESSION['token']) || $_POST['token'] !== $_SESSION['token']) {
    exit('不正なリクエストです(CSRFトークンが一致しません)');
}

if (!isset($_SESSION['db_connected']) || $_SESSION['db_connected'] !== true) {
    $_SESSION['errors'] = ['db' => 'データベース接続に失敗しました。'];
    $_SESSION['old'] = $_SESSION['confirm_data'] ?? [];
    header('Location: work.php#inquiry_link');
    exit;
}

try {
    require_once 'db_connect.php';
    
    if (!isset($pdo)) {
        throw new Exception('データベース接続オブジェクトが初期化されていません');
    }
    
    $pdo->query('SELECT 1');
    
} catch (Exception $e) {
    error_log('データベース接続エラー: ' . $e->getMessage());
    $_SESSION['errors'] = ['db' => 'データベース接続に失敗しました。'];
    $_SESSION['old'] = $_SESSION['confirm_data'] ?? [];
    header('Location: work.php#inquiry_link');
    exit;
}

$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';
$display_flg = isset($_POST['display_flg']) && $_POST['display_flg'] === '1' ? 1 : 0;

try {
    $stmt = $pdo->prepare(
        'INSERT INTO contact_info (name, age, gender, question, display_flg, request)
         VALUES (:name, :age, :gender, :question, :display_flg, :request)'
    );
    $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    $stmt->bindValue(':age', $age, PDO::PARAM_INT);
    $stmt->bindValue(':gender', $gender !== '' ? $gender : null, $gender !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL);
    $stmt->bindValue(':question', $content, PDO::PARAM_STR);
    $stmt->bindValue(':display_flg', $display_flg, PDO::PARAM_INT);
    $stmt->bindValue(':request', $request !== '' ? $request : null, $request !== '' ? PDO::PARAM_STR : PDO::PARAM_NULL);
    $stmt->execute();
    
    unset($_SESSION['token']);
    unset($_SESSION['confirm_data']);
    unset($_SESSION['db_connected']);
    unset($_SESSION['db_error']);
    
} catch (PDOException $e) {
    error_log('データベースへの登録に失敗しました: ' . $e->getMessage());
    $_SESSION['errors'] = ['db' => 'データベースへの登録に失敗しました。'];
    $_SESSION['old'] = $_SESSION['confirm_data'] ?? [];
    header('Location: work.php#inquiry_link');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>お問い合わせ完了</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <h2 class="subtitle">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
  </body>
</html>