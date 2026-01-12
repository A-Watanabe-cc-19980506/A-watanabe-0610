<?php
session_start();
require_once __DIR__ . '/ab.php';

try {
    $pdo = getPdo();

    $sql = "
        SELECT
            id,
            name,
            age,
            gender,
            question AS contact,
            request
        FROM contact_info
        WHERE display_flg = 1
        ORDER BY id DESC
    ";

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    header('Location: index.php#select_3');
    exit;
}

$age_list = [
    1 => "20歳未満",
    2 => "20~29歳",
    3 => "30~39歳",
    4 => "40~49歳",
    5 => "50~59歳",
    6 => "60~69歳",
    7 => "70歳以上",
];

function h($s)
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>お問い合わせ一覧</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="inquiry">
        <div class="list_contents">
            <?php if (empty($rows)): ?>
                <p>現在、公開中のお問い合わせはありません。</p>
            <?php else: ?>
                <?php $no = count($rows); ?>
                <?php foreach ($rows as $row): ?>
                    <p class="list_no">No.<?= h($no) ?></p>
                    <div class="list_row">
                        <div class="list_pair">
                            <div class="list_item">年齢</div>
                            <div class="list_content">
                                <?= h($age_list[(int)$row['age']] ?? '') ?>
                            </div>
                        </div>
                        <div class="list_pair">
                            <div class="list_item">性別</div>
                            <div class="list_content">
                                <?= ((string)$row['gender'] === '1') ? '男性' : '女性' ?>
                            </div>
                        </div>
                        <div class="list_pair">
                            <div class="list_item">質問</div>
                            <div class="list_content">
                                <?= nl2br(h($row['contact'] ?? '')) ?>
                            </div>
                        </div>
                    </div>
                    <hr class="list_hr">
                    <?php $no--; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="to_top">
        <div style="width: 200px; margin: 50px auto; text-align:center;">
            <a href="index.php#global_nav">メインページに戻る</a>
        </div>
    </div>
</body>

</html>