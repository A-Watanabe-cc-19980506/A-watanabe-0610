<?php
session_start();
require_once 'db.php';

$genderId = [
    1 => '男性',
    2 => '女性'
];

$kind = [];
$kind[1] = '20歳未満';
$kind[2] = '20~29歳';
$kind[3] = '30~39歳';
$kind[4] = '40~49歳';
$kind[5] = '50~59歳';
$kind[6] = '60~69歳';
$kind[7] = '70歳以上';

$spl="SELECT id, age, gender, contact_body
        FROM contact_info
        WHERE public_ok = 1
        ORDER BY id DESC";

$stmt = $pdo->prepare($spl);
$stmt->execute();
$list = $stmt->fetchAll();



?>
<!DOCTYPE html>
<html>
    <head>
        <title>お問い合わせ 一覧画面</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <?php foreach($list as $row): ?>
        <p>
            No.<?= $row['id'] ?><br>
        <div style="display: flex; width: 100%;">
            <!--年齢-->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content samll_form_content">
                <?=  $kind[$row['age']] ?? '' ?>
                </div>
            </div>
            <!--性別-->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content samll_form_content">
                <?= $genderId[$row['gender']] ?? '' ?>
                </div>
            </div>
            <!--質問-->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 80%; box-sizing: border-box;">
                <div class="form_item" style="width: 2.4%;">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content" style="width: 100%;">
                    <p class="long_text">
                        <?= nl2br(htmlspecialchars($row['contact_body'])) ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <div style="width: 150px; margin: 50px auto;">
            <a href="work.php">メインページに戻る</a>
        </div>
    </body>
</html>
