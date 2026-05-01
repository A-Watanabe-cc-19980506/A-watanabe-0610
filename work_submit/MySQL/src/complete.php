<?php
session_start();
// confirm.php のバリデーション前に追加
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '')) {
    header('Location: work.php');
    exit;
}
 if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
    $_SESSION = [];
}
// 接続ファイルを読み込む
require_once __DIR__ . '/db.php';

// 例: データ取得
try {
    $stmt = $pdo->query("SELECT * FROM contact_info");
    $user = $stmt->fetchAll();

    foreach ($user as $user) {
        echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') . "<br>";
    }
} catch (PDOException $e) {
    echo "クエリ実行エラー: " . $e->getMessage();
}
// クエリ実行
$stmt = $pdo->query("SELECT name, age, gender, question, display_flg, request FROM contact_info ORDER BY id DESC");

// 結果を取得
$users = $stmt->fetchAll();

session_destroy();
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <h2 class="sub_title">
        お問い合わせいただき、誠にありがとうございました。
    </h2>
    <a href="work.php">トップへ戻る</a>
</body>

</html>

