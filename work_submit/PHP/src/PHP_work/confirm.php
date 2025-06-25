<?php
session_start();

if (!isset($_SESSION['form'])) {
    header('Location: work.php');
    exit();
}

$form = $_SESSION['form'];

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
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>確認画面</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <div class="inquiry">
            <h2 class="lwf_link_h2">入力内容をご確認ください</h2>
            <form action="complete.php" method="post">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content_right"><?= escapeHtml($form['name']) ?></div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content_right">
                        <?= escapeHtml($age_number[$form['age']] ?? '') ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content_right"><?= escapeHtml($gender_number[$form['gender']] ?? '') ?></div>
                </div>
                <div class="form_row form_bottom">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ</strong>
                    </div><div class="form_content_right"><?= nl2br(escapeHtml($form['content'])) ?></div>
                </div>
                
                <input type="hidden" name="name" value="<?= escapeHtml($form['name']) ?>">
                <input type="hidden" name="age" value="<?= escapeHtml($form['age']) ?>">
                <input type="hidden" name="gender" value="<?= escapeHtml($form['gender']) ?>">
                <input type="hidden" name="content" value="<?= escapeHtml($form['content']) ?>">
                
                <p class="confirm_text">上記の内容でよろしければ送信してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                </div>
            </form>

            <div class="button_div">
                <a class="form_button" href="work.php">戻る</a>
            </div>
        </div>
    </body>
</html>