<?php
require 'db_connect.php';

$age_list = [
    1 => '20歳未満',
    2 => '20歳~29歳',
    3 => '30歳~39歳',
    4 => '40歳~49歳',
    5 => '50歳~59歳',
    6 => '60歳~69歳',
    7 => '70歳以上',
];
$gender_list = [
    1 => '男性',
    2 => '女性',
];

try {
    $stmt = $pdo->prepare("SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC");
    $stmt->execute();
    $contacts = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "データ取得エラー: " . $e->getMessage();
    exit;
}

$total = count($contacts);
?>
<html>

<head>
    <title>お問い合わせ一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <?php $index = 1; ?>
    <?php foreach ($contacts as $i => $contact): ?>
        <p style="font-weight: bold;">No.<?= $total - $i ?></p>
        <!--年齢-->
        <div style="display: flex; width: 100%;">
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content small_form_content">
                    <p><?= htmlspecialchars($age_list[$contact["age"]], ENT_QUOTES) ?></p>
                </div>
            </div>
            <!--性別-->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content small_form_content">
                    <p class="long_text"><?= htmlspecialchars($gender_list[$contact["gender"]], ENT_QUOTES) ?></p>
                </div>
            </div>
            <!--質問-->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
                <div class="form_item" style="width:2.4%;">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content" style="width:100%;">
                    <p><?= nl2br(htmlspecialchars($contact['question'], ENT_QUOTES)) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <div style="width: 150px; margin: 50px auto;">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>

</html>