<?php
session_start();

// 接続ファイルを読み込む
require_once __DIR__ . '/db.php';

// 例: データ取得
try {
    $stmt = $pdo->query("
    SELECT id, age, gender, question, display_flg FROM contact_info");
    $user = $stmt->fetchAll();

    foreach ($user as $user) {
        echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') . "<br>";
    }
} catch (PDOException $e) {
    echo "クエリ実行エラー: " . $e->getMessage();
}
// クエリ実行
$stmt = $pdo->query("SELECT id, age, gender, question, display_flg FROM contact_info ORDER BY id DESC");

// 結果を取得
$users = $stmt->fetchAll();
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
$display_flgs = [
  0 => '問い合わせを公開しない',
  1 => '問い合わせを公開する'
];
session_destroy();
?>
<html>
    <head>
        <title>お問い合せ一覧</title>
        <link rel="stylesheet" href="work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
            <h1>公開されている問い合わせ一覧</h1>
    <?php if ($stmt): ?>
        <?php foreach ($stmt as $row): ?>
            <div>
                <strong>ID:</strong> <?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>性別:</strong> <?= htmlspecialchars($row['age'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>年齢:</strong> <?= htmlspecialchars($row['gender'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>質問:</strong> <?= nl2br(htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8')) ?><br>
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