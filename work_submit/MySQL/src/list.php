<?php
require_once 'db.php';

try {
    $stmt = $pdo->prepare("SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC");
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    exit('DBエラー: ' . $e->getMessage());
}

function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$ages = [
    1 => "20歳未満",
    2 => "20~29歳",
    3 => "30~39歳",
    4 => "40~49歳",
    5 => "50~59歳",
    6 => "60~69歳",
    7 => "70歳以上"
];

$genders = [
    1 => '男性',
    2 => '女性'
];

$no = count($contacts);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせ一覧</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
</head>

<body>
<main>
<section>

<?php if (empty($contacts)): ?>
    <p class="no-data">表示できるお問い合わせはありません。</p>
<?php else: ?>

    <?php foreach ($contacts as $row): ?>
        <div class="list-wrap">

          <p class="list-no">No.<?= $no-- ?></p>
            <div class="list-card">
                <div class="list-row">

                    <span class="label">年齢</span>
                    <span class="value"><?= $ages[$row['age']] ?? '不明' ?></span>

                    <span class="label">性別</span>
                    <span class="value"><?= $genders[$row['gender']] ?? '不明' ?></span>

                    <span class="label">質問</span>
                    <span class="value"><?= nl2br(h($row['request'])) ?></span>

                </div>

            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="back-link">
    <a href="index.php">メインページに戻る</a>
</div>

</section>
</main>
</body>
</html>