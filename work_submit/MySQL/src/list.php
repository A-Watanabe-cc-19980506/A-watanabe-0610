<?php
session_start();
$ages = [
    1 => '20歳未満',
    2 => '20~29歳',
    3 => '30~39歳',
    4 => '40~49歳',
    5 => '50~59歳',
    6 => '60~69歳',
    7 => '70歳以上'
];

$genders = [
    1 => '男性',
    2 => '女性'
];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['contact_info'])) {
    // DB登録処理
    ($_SESSION['contact_info']);

    // セッション破棄して二重送信防止
    unset($_SESSION['contact_info']);

    // 完了画面へリダイレクト
    header('Location: complete.php?status=success');
    exit;
}
// 接続ファイルを読み込む
require_once __DIR__ . '/db.php';
$stmt = $pdo->query("
    SELECT id, name, age, gender, question
    FROM contact_info
    WHERE display_flg = 1
    ORDER BY id DESC
");

// 結果を取得
$users = $stmt->fetchAll();
session_destroy();
?>
<html>

<head>
    <title>お問い合せ一覧</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <?php if ($users): ?>
        <?php foreach ($users as $row): ?>
            <strong>No.</strong> <?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?><br>
            <div class="list_item">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <?= htmlspecialchars($ages[$row['age']] ?? '') ?><br>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <?= htmlspecialchars($genders[$row['gender']] ?? '') ?><br>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">質問</strong>
                    </div>
                    <div class="form_content">
                        <?= nl2br(htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8')) ?><br>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>公開されている問い合わせはありません。</p>
    <?php endif; ?>
    <div class="list_text">
        <a href="./work.php">メインページに戻る</a>
    </div>
</body>

</html>