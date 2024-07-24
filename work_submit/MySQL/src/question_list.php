<?php
require_once 'pdo.php';
$sql = "
SELECT 
    ROW_NUMBER() OVER (ORDER BY id ASC) AS number,
    id,
    CASE 
        WHEN age = 1 THEN '20歳未満'
        WHEN age = 2 THEN '20~29歳'
        WHEN age = 3 THEN '30~39歳'
        WHEN age = 4 THEN '40~49歳'
        WHEN age = 5 THEN '50~59歳'
        WHEN age = 6 THEN '60~69歳'
        WHEN age = 7 THEN '70歳以上' 
    END AS age,
    CASE 
        WHEN gender = 1 THEN '男性'
        WHEN gender = 2 THEN '女性' 
    END AS gender,
    question
FROM contact_info
WHERE display_flg = 1
ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<html>
    <head>
        <link rel="stylesheet" href="question_list.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>お問い合わせ 一覧画面</title>
    </head>
    <body>
    <?php 
    foreach ($rows as $row): ?>
        <p>No.<?php echo $row["number"]; ?></p>
        <div class="form">
            <div class="form_row form_age">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content form_content_age">
                    <p><?php echo ($row["age"]);?></p>
                </div>
            </div>
            <div class="form_row form_gender">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content form_content_gender">
                    <p><?php echo $row["gender"]; ?></p>
                </div>
            </div>
            <div class="form_row form_question">
                <div class="form_item" style="width:2.4%">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content form_content_question">
                    <p><?php echo $row["question"]; ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
        <div class="main_page_link">
            <a href="index.php">メインページに戻る</a>
        </div>
    </body>
</html>
