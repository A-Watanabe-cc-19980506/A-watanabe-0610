<?php
session_start();
require_once 'db.php'; // getPdo() を読み込む

// confirm.php 経由の POST 以外はフォームに戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php#inquiry_link');
    exit;
}
// CSRFトークンチェック
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
) {
    // 不正な送信
    header('Location: form.php#inquiry_link');
    exit;
}
unset($_SESSION['from_confirm']);
// confirm で保存したデータを取得
$data = $_SESSION['contact_data'] ?? null;
if (!$data) {
    // セッションがなければフォームに戻す
    header('Location: form.php#inquiry_link');
    exit;
}

try {
    $pdo = getPdo();

    // contact_info への INSERT
    $sql = 'INSERT INTO contact_info
                (name, age, gender, question, display_flg, request)
            VALUES
                (:name, :age, :gender, :question, :display_flg, :request)';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'        => $data['name'],
        ':age'         => (int)$data['age'],
        ':gender'      => (int)$data['gender'],
        ':question'    => $data['contact'],      // ← contact が question カラムに入る
        ':display_flg' => (int)$data['display_flg'],
        ':request'     => $data['request'],
    ]);
} catch (PDOException $e) {
    // 本番ならログだけ出して、画面には詳しいエラーは出さない
    // とりあえずフォームに戻す
    header('Location: form.php#inquiry_link');
    exit;
}

// 使い終わったセッションは掃除
unset($_SESSION['csrf_token'], $_SESSION['flash'], $_SESSION['original'], $_SESSION['contact_data']);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <h2 class="sub_title" style="margin-top: 50px;">
        お問い合わせいただき、誠にありがとうございました。
    </h2>
    <a href="form.php">トップへ戻る</a>
</body>

</html>