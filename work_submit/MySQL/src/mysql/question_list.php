<?php
require_once('pdo.php');

$sql = "SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
$stmt = $pdo->query($sql);

$ageSelect = [
             "1" => '20歳未満',
             "2" => '20~29歳',
             "3" => '30~39歳',
             "4" => '40~49歳',
             "5" => '50~59歳',
             "6" => '60~69歳',
             "7" => '70歳以上',
];
$gender_array = [
    "1" => '男性',
    "2" => '女性'
];
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="question_list.css" />
    <title>お問い合わせ 一覧画面</title>
</head>

<body>

    <?php foreach ($stmt as $row): ?>
    <p>No.
        <?= htmlspecialchars($row["id"]) ?>
    </p>
    <!--年齢-->
    <div style="display: flex; width: 100%;">
        <div class="form_row style=" border-bottom: solid silver 1px; width: 10%;">
            <div class="form_item">
                <strong class="form_item_text">年齢</strong>
            </div>
            <div class="form_content samll_form_content">
                <?= $ageSelect[$row["age"]] ?>
            </div>
        </div>
        <!--性別-->
        <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
            <div class="form_item">
                <strong class="form_item_text">性別</strong>
            </div>
            <div class="form_content samll_form_content">
                <?= $gender_array[$row["gender"]] ?>
            </div>
        </div>
        <!--質問-->
        <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
            <div class="form_item" style="width:2.4%;">
                <strong class="form_item_text">質問</strong>
            </div>
            <div class="form_content" style="width:100%;">
                <?= nl2br(htmlspecialchars($row["question"])) ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <div style="width: 150px; margin: 50px auto;">
        <a href="work.php" class="back_link">メインページに戻る</a>
    </div>
</body>

</html>