<?php
require_once 'db_connect.php';
$pdo = db_connect();

$sql = "SELECT id, name, age, gender, question
        FROM contact_info
        WHERE display_flg = 1
        ORDER BY id DESC";

$stmt = $pdo->query($sql);

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ages = [
    1 => "20歳未満",
    2 => "20〜29歳",
    3 => "30〜39歳",
    4 => "40〜49歳",
    5 => "50〜59歳",
    6 => "60〜69歳",
    7 => "70歳以上"
];

$genders = [
    1 => "男性",
    2 => "女性"
];

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>お問い合わせ一覧</title>
    <link rel="stylesheet" href="question_list.css">
</head>

<body>
    <?php foreach ($records as $index => $row): ?>
        <p>No. <?= count($records) - $index ?></p>
        <div class="contact-item">
        </div>
        <div class="container">
            <div class="contact-item">
                <!-- 年齢 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>年齢</strong>
                    </div>
                    <div class="form_content samll_form_content">
                        <p><?= htmlspecialchars($ages[$row['age']] ?? "未設定") ?></p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>性別</strong>
                    </div>
                    <div class="form_content samll_form_content">
                        <p><?= htmlspecialchars($genders[$row['gender']] ?? "未設定") ?></p>
                    </div>
                </div>
                <!-- 質問 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>質問</strong>
                    </div>
                    <div class="form_message samll_form_content">
                        <p class="long_text"><?= nl2br(htmlspecialchars($row['question'])) ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
    <div class="back-button">
        <a href="work.php">メインページに戻る</a>
</body>

</html>