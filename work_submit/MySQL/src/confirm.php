<?php
session_start();

if (!isset($_SESSION['form']) || !isset($_SESSION['token'])) {
    header('Location: work.php');
    exit();
}

$form = $_SESSION['form'];
$token = $_SESSION['token'];

function escapeHtml($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$age_number = [
    "1" => "20歳未満", 
    "2" => "20~29歳", 
    "3" => "30~39歳", 
    "4" => "40~49歳", 
    "5" => "50~59歳", 
    "6" => "60~69歳", 
    "7" => "70歳以上", 
];

$gender_number = [
    "1" => "男性", 
    "2" => "女性"
];

$display_flg_text = isset($form['display_flg']) && $form['display_flg'] === '1' ? '公開する' : '公開しない';
$display_flg_color = $display_flg_text === '公開する' ? 'red' : 'black';
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>確認画面</title>
        <link rel="stylesheet" href="work.css?dummy=20240628">
    </head>
    <body>
        <div class="inquiry">
            <form class="main_form" action="complete.php" method="post">

                <input type="hidden" name="form_token" value="<?= escapeHtml($token) ?>">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content_right"><p class="long_text"><?= escapeHtml($form['name']) ?></p></div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content_right">
                        <p class="long_text"><?= escapeHtml($age_number[$form['age']] ?? '') ?></p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content_right"><p class="long_text"><?= escapeHtml($gender_number[$form['gender']] ?? '') ?></p></div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content_right"><p class="long_text"><?= nl2br(escapeHtml($form['content'])) ?></p></div>
                </div>
                <div class="form_row form_bottom">
                    <div class="form_item">
                        <strong class="form_item_text">ご要望</strong>
                    </div>
                    <div class="form_content_right"><p class="long_text"><?= nl2br(escapeHtml($form['request'])) ?></p></div>
                </div>
                <p class="open_context" style="color: <?= $display_flg_color ?>;">
                    問い合わせを<?= escapeHtml($display_flg_text) ?></p>
                <input type="hidden" name="display_flg" value="1">
            
                <p class="confirm_php">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" onclick="history.back()" value="戻る">
                </div>
            </form>
        </div>
    </body>
</html>