<?php
session_start();
require_once __DIR__ . '/ab.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#select_3');
    exit;
}

$data = $_SESSION['contact_data'] ?? null;
if (!$data) {
    header('Location: index.php#select_3');
    exit;
}

try {
    $pdo = getPdo();

    $sql = 'INSERT INTO contact_info
                (name, age, gender, question, display_flg, request)
            VALUES
                (:name, :age, :gender, :question, :display_flg, :request)';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'        => $data['name'],
        ':age'         => (int)$data['age'],
        ':gender'      => (int)$data['gender'],
        ':question'    => $data['contact'],
        ':display_flg' => (int)$data['display_flg'],
        ':request'     => $data['request'],
    ]);
} catch (PDOException $e) {

    header('Location: index.php#select_3');
    exit;
}

unset(
    $_SESSION['csrf_token'],
    $_SESSION['flash'],
    $_SESSION['original'],
    $_SESSION['contact_data']
);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>お問い合わせ完了</title>
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <h2 class="heading" style="margin-top: 50px;">
        お問い合わせいただき、誠にありがとうございました。
    </h2>

    <a href="index.php#global_nav">トップへ戻る</a>
</body>

</html>