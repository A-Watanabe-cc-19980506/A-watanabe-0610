<?php

require_once 'db.php';

try {
    $stmt = $pdo->prepare('SELECT id, name, age, gender, question, request FROM contact_info WHERE display_flg = 1 ORDER BY id DESC');
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('データ取得エラー: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES));
}

$ages = [
    '1' => '20歳未満',
    '2' => '20~29歳',
    '3' => '30~39歳',
    '4' => '40~49歳',
    '5' => '50~59歳',
    '6' => '60~69歳',
    '7' => '70歳以上'
];

$genders = [
    1 => '男性',
    2 => '女性'
];

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問合せ一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <div class="contact_row">
        <?php $no = count($contacts); ?>
        <?php foreach ($contacts as $contact): ?>
            <div class="contact_number sans_serif">
                <p>No.<?= $no ?></p>
            </div>
            <div class="contact_data">
                <!-- 年齢 -->
                <div class="contact_item age_area">
                    <div class="item_title">
                        <span>年齢</span>
                    </div>
                    <div class="item_content sans_serif">
                        <p><?= htmlspecialchars($ages[$contact['age']], ENT_QUOTES) ?></p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="contact_item gender_area">
                    <div class="item_title">
                        <span>性別</span>
                    </div>
                    <div class="item_content sans_serif">
                        <p><?= htmlspecialchars($genders[$contact['gender']], ENT_QUOTES) ?></p>
                    </div>
                </div>
                <!-- 質問 -->
                <div class="contact_item question_area">
                    <div class="item_title question_title">
                        <span>質問</span>
                    </div>
                    <div class="item_content question_content sans_serif">
                        <p class="long_text"><?= nl2br(htmlspecialchars($contact['question'], ENT_QUOTES)) ?></p>
                    </div>
                </div>
            </div>
            <?php $no--; ?>
        <?php endforeach; ?>
    </div>
    <div class="main_back sans_serif">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>

</html>