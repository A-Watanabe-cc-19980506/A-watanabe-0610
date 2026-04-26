<?php
require 'db_connect.php';
$dbh = db_connect();
$sql = "SELECT id, age, gender, question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
$stmt = $dbh->prepare($sql);
$stmt -> execute();
$ages = [
    0 => "選択してください",
    1 => "20歳未満",
    2 => "20～29歳",
    3 => "30～39歳",
    4 => "40～49歳",
    5 => "50～59歳",
    6 => "60～69歳",
    7 => "70歳以上",
];
echo $ages[$row['age']];
?>
<html>
    <head>
        <title>お問い合わせ一覧</title>
        <link rel="stylesheet" href="qlist.css">
    </head>
    <body>
        <?php
        while ($row = $stmt -> fetch(PDO::FETCH_ASSOC)):
        $id = $row['id'];
        $age = $ages[$row['age']];
        $gender = ($row['gender'] == 0) ? '男性':'女性';
        $question = $row['question'];
        ?>
        <!-- 番号 -->
        <p>No.<?= $id . "<br/>" ?></p>
        <!-- 年齢 -->
        <div class="list_area">
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content small_form_content">
                    <p><?= $age; ?></p>
                </div>
            </div>
            <!-- 性別 -->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content small_form_content">
                    <p><?= $gender ?></p>
                </div>
            </div>
            <!-- 質問 -->
            <div class="form_row" style="border-bottom: solid silver 1px;width: 80%;">
                <div class="form_item" style="width:2.4%;">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content" style="width: 100%;">
                    <p class="long_text"><?= $question ?></p>
                </div>
            </div>
        </div>
        <?php endwhile ?>
    </body>
</html>