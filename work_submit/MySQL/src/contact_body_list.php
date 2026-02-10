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

$spl="SELECT id, age, gender, question
        FROM contact_info
        WHERE display_flg = 1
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
        <?php $no = count($list); ?>
        <?php foreach($list as $row): ?>
        No.<?= $no ?>
        <div class="list_top">
            <!--年齢-->
            <div class="form_row samll_form_row">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content samll_form_content">
                <?=  $kind[$row['age']] ?? '' ?>
                </div>
            </div>
            <!--性別-->
            <div class="form_row samll_form_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content samll_form_content">
                <?= $genderId[$row['gender']] ?? '' ?>
                </div>
            </div>
            <!--質問-->
            <div class="form_row samll_form_row_last">
                <div class="form_item samll_form_item">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content form_content_last">
                    <p class="long_text">
                        <?= nl2br(htmlspecialchars($row['question'])) ?>
                    </p>
                </div>
            </div>
        </div>
        <?php $no--; ?>
        <?php endforeach; ?>
        <div class="return">
            <a href="work.php">メインページに戻る</a>
        </div>
    </body>
</html>
