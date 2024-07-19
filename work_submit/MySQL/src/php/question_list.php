<?php
require_once 'pdo.php';
$sql = "SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$display_flg = $stmt->fetchAll();
$age_ranges = array(
    "1" => "20歳未満",
    "2" => "20歳〜29歳",
    "3" => "30歳〜39歳",
    "4" => "40歳〜49歳",
    "5" => "50歳〜59歳",
    "6" => "60歳〜69歳",
    "7" => "70歳以上"
);
?>
<html>
    <head>
        <link rel="stylesheet" href="question_list.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>お問い合わせ 一覧画面</title>
    </head>
    <body>
    <?php foreach ($display_flg as $row): ?>
        <p>NO.<?php echo $row["id"]; ?></P>
        <div class="form">
            <div class="form_row form_age">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content form_content_age">
                    <p><?php echo $age_ranges[$row["age"]];?></p>
                </div>
            </div>
            <div class="form_row form_gender">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content form_content_gender">
                    <p><?php echo $row["gender"] == 1 ? '男性' : '女性'; ?></p>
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
        