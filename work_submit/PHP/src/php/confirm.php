<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['form_data'] = [
        'name' => $_POST['name'] ?? '',
        'age' => $_POST['age'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'message' => $_POST['message'] ?? '',
    ];
} elseif (!isset($_SESSION['form_data'])) {
    header('Location: error.php');
    exit;
}

function h($str){
    return htmlspecialchars($str,ENT_QUOTES,'UTF-8');
}
$name = $_SESSION['form_data']['name'] ?? '';
$age = $_SESSION['form_data']['age'] ?? '';
$gender = $_SESSION['form_data']['gender'] ?? '';
$message = $_SESSION['form_data']['message'] ?? '';

$gender_label = '';
if ($gender === 'male'){
    $gender_label = '男性';
}elseif($gender === 'female'){
    $gender_label = '女性';
}
?>

<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-確認</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="confirm.css">
    </head>
    <body>
    <div class="contact">
        <form action="submit.php" method="post">
            <table class="form">
                <tr>
                    <th class="form_left">お名前</th>
                    <td>
                        <p class="form_text"><?=h($name)?></p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">ご年齢</th>
                    <td>
                        <p class="form_text"><?=h($age)?></p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">性別</th>
                    <td>
                        <p class="form_text"><?=h($gender_label)?></p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">お問い合わせ内容</th>
                    <td>
                        <p class="form_text"><?=nl2br(h($message))?></p>
                    </td>
                </tr>
            </table>
            <input type="hidden" name="name" value="<?= h($name) ?>">
            <input type="hidden" name="age" value="<?= h($age) ?>">
            <input type="hidden" name="gender" value="<?= h($gender_label) ?>">
            <input type="hidden" name="message" value="<?= h($message) ?>">
           
            <div class="check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
            <div class="btn_box">
                <button type="submit" class="btn4">送信</button>
                <button type="button" class="btn4" onclick="history.back();">戻る</button>
            </div>
        </form>
    </body>
</html>