<?php
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $redirect_url = 'work_1.php';
  header('Location: $redirect_url');
  exit;
}


$name = $_POST['name']; 
$age = $_POST['age'];
$gender = $_POST['gender'];
$content = $_POST['content'];

$errors = [];
$before = $_POST;

if($name === '' || is_null($name)) {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

if($age === '' || is_null($age)) {
    $errors['age'] = 'この項目は必須です。';
}

if($gender === '' || is_null($gender)) {
    $errors['gender'] = 'この項目は必須です。';
}

if($content === '' || is_null($content)) {
    $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content) > 30) {
    $errors['content'] = '1000文字以内で入力してください。';
}
 
if(!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['before'] = $before;
    header('Location: work_1.php#main_form');
    exit;
 }
?>

<html>
    <head>
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="work.css">
    </head>

    <body>
        <form method="post" action="work_3.php">
            <div class="inquiry">
                <div class="form_contents">
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お名前</strong>
                        </div>
                        <div class="form_content">
                            <?php echo htmlspecialchars($name); ?>
                        </div>
                    </div>
                    <?php
                    $ages = [
                    1 => '20歳未満',
                    2 => '20~29歳',
                    3 => '30~39歳',
                    4 => '40~49歳',
                    5 => '50~59歳',
                    6 => '60~69歳',
                    7 => '70歳以上'
                ];
                ?>

                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <?php echo $ages[$age]; ?>
                    </div>
                </div>

                <div class="form_row">
                    <?php
                     $form_gender = [
                        1 => '男性',
                        2 => '女性'
                     ];
                    ?>
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content">
                    <div>
                        <?php echo $form_gender[$gender]; ?>
                    </div>
                </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <?php echo htmlspecialchars($content); ?>
                    </div>
                </div>
                </div>
                <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" value="戻る" onclick="history.back()">
            </div>
        </form>
    </body>
</html>