<?php
session_start();

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' &&
    ($_GET['success'] ?? '') !== '1' &&
    empty($_SESSION['contact_completed'])
) {
    header('Location: index.php');
    exit;
}

require_once 'db.php';

// POSTがある時だけDB保存処理を実行
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['old']);

    $name        = $_POST['name'] ?? '';
    $age         = $_POST['age'] ?? '';
    $gender      = $_POST['gender'] ?? '';
    $question    = $_POST['content'] ?? ''; 
    $request     = $_POST['request'] ?? '';
    $display_flg = $_POST['display_flg'] ?? 0;

    try {
        $stmt = $pdo->prepare("
            INSERT INTO contact_info 
            (name, age, gender, question, display_flg, request) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $name,
            $age,
            $gender,
            $question,
            $display_flg,
            $request
        ]);

        // セッションを削除
        unset($_SESSION['contact_completed']);

        // DBへの保存後にリダイレクト
        header("Location: complete.php?success=1");
        exit;

    } catch (PDOException $e) {
        exit('DBエラー: ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>送信完了</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <main>
        <section class="section-block">
            <?php if (isset($_GET['success'])): ?>
                <p class="confirm-message">お問い合わせいただき、誠にありがとうございました。</p>
            <?php endif; ?>

            <div class="contact-wrapper">
                <a href="index.php">トップへ戻る</a>
            </div>
        </section>
    </main>
</body>
</html>