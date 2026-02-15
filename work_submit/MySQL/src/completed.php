<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#section03');
    exit;
}

if (empty($_SESSION['form'])) {
    header('Location: index.php#section03');
    exit;
}

// トークンチェック（リロードで二重登録防止：課題③）
$postedToken = $_POST['submit_token'] ?? '';
$savedToken  = $_SESSION['submit_token'] ?? '';

if ($postedToken === '' || $savedToken === '' || !hash_equals($savedToken, $postedToken)) {
    // 2回目以降のPOST（更新/戻る/再送信）や不正POST
    header('Location: index.php#section03');
    exit;
}

// ここまで来たら「このPOSTは1回だけ有効」
// トークンを先に無効化（超重要：これでリロードしても弾ける）
unset($_SESSION['submit_token']);

$form = $_SESSION['form'];

require_once __DIR__ . '/db_conect.php';

// sex(男性/女性) → gender(数値)変換（あなたのusers定義に合わせる）
$genderMap = [
    '男性' => 1,
    '女性' => 2,
];
$gender = $genderMap[$form['sex']] ?? 0;

// INSERT（課題①）
$sql = "INSERT INTO users (name, age, gender, question, display_flg, request)
        VALUES (:name, :age, :gender, :question, :display_flg, :request)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':name'        => $form['name'],
    ':age'         => (int)$form['age'],
    ':gender'      => $gender,
    ':question'    => $form['inquiry'],
    ':display_flg' => (int)($form['public_flg'] ?? 0),
    ':request'     => ($form['request'] === '') ? null : $form['request'],
]);

// フォーム内容を使い終わったので消す（戻る時は入力画面からやり直し）
unset($_SESSION['form'], $_SESSION['errors']);
session_destroy();
?>
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>送信完了</title>
    <link rel="stylesheet" href="completed.css">
    </head>
<body>
    <div class="contact_container">
        <p>お問い合わせいただき、誠にありがとうございました。</p>
        <a href="index.php#section03">入力画面へ戻る</a>
    </div>
</body>
</html>
