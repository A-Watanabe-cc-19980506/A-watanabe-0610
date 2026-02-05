<?php
session_start();

$errors = [];
$old = $_POST;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: MySQL_work.php');
    exit;
}

// 未入力
if (empty($_POST['name'])) {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($_POST['name']) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

if (empty($_POST['age'])) {
    $errors['age'] = 'この項目は必須です。';
}

if (empty($_POST['gender'])) {
    $errors['gender'] = 'この項目は必須です。';
}

if (empty($_POST['content'])) {
    $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($_POST['content']) > 1000){
    $errors['content'] = '1000文字以内で入力してください。';
}

if (!empty($_POST['requests']) && mb_strlen($_POST['requests']) > 1000) {
    $errors['requests'] = '1000文字以内で入力してください。';
}

// エラーがあれば元のフォームへ戻す
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: MySQL_work.php#main_form'); 
    exit;
}

$name =$_POST["name"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$content = $_POST["content"];
$requests = $_POST["requests"] ?? '';
$public = $_POST["public"] ?? 0;

$_SESSION['contact'] = [
    'name'     => $name,
    'age'      => $age,
    'gender'   => $gender,
    'content'  => $content,
    'requests' => $requests,
    'public'   => $public,
];

?>

<html>
    <head>
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="phpwork.css">
    </head>
    <body>
        <form method="post" action="complete.php">
            <div class="inquiry">
                <div class="form_contents">
                    <!--名前-->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お名前</strong>
                        </div>
                        <div class="form_content long_text">
                            <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    </div>
                    <!--年齢-->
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
                    <!--性別-->
                    <div class="form_row">
                        <?php    
                            $form_radio = [
                                1 => '男性',
                                2 => '女性'
                            ];
                        ?>
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class="form_content">
                            <div>
                                <?php echo $form_radio[$gender]; ?>
                            </div>
                        </div>
                    </div>
                    <!---文字入力--->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お問い合わせ内容</strong>
                        </div>
                        <div class="form_content long_text">
                            <?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    </div>
                    <!--ご要望-->
                    <div class="form_row" style="border-bottom: 1px solid silver;">
                        <div class="form_item">
                            <strong class="form_item_text">ご要望</strong>
                        </div>
                        <div class="form_content long_text">
                            <?php echo htmlspecialchars($requests, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    </div>
                    <!--公開非公開-->
                    <div>
                        <?php if ($public == 1): ?>
                            <p style="color:red; text-align:center; font-family: Serif;">問い合わせを公開する</p>
                        <?php else: ?>
                            <p style="text-align:center; font-family: Serif;">問い合わせを公開しない</p>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <button class="form_button" type="button" onclick="history.back()">戻る</button>
                </div>
            </div>
        </form>
    </body>
</html>