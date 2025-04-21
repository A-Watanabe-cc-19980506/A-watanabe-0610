<?php
session_start();

// バリデーションの初期宣言
$validation = [];

$_SESSION['name'] = $_POST['name'];
$_SESSION['age'] = $_POST['age'];
$_SESSION['gender'] = $_POST['gender'];
$_SESSION['content'] = $_POST['content'];
$_SESSION['display_flag'] = $_POST['display_flag'];
$_SESSION['request'] = $_POST['request'];


// 不正な入力を防ぐために、抽出したいVALUE値を配列に格納
$selection = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "70歳以上"];

// フォームの送信時の場合に限定する  
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $validation = 'post';
}
// 各項目が空であるのかチェックする。
if (empty($_POST['name']) || empty($_POST['age']) || empty($_POST['gender']) || empty($_POST['content'])) {
    $validation = 'empty';
}
// 不正な値が入力されているのかチェックする。
if (!(in_array($_POST['age'], $selection))) {
    $validation = 'text';
    $_SESSION['iniquity'] = '値が不正です。';
}
// 「お名前」の文字数の上限を超えていないかチェックする。
if (30 < mb_strlen($_POST['name'], 'UTF-8')) {
    $validation = 'nameCount';
    $_SESSION['nameWord'] = '30文字以内で入力してください。';
}
// 「お問い合わせ内容」の文字数の上限を超えていないかチェックする。
if (1000 < mb_strlen($_POST['content'], 'UTF-8')) {
    $validation = 'contentCount';
    $_SESSION['contentWord'] = '1000文字以内で入力してください。';
}

// 「ご要望」の文字数の上限を超えていないかチェックする。
if (1000 < mb_strlen($_POST['request'], 'UTF-8')) {
    $validation = 'requestCount';
    $_SESSION['requestWord'] = 'ご要望は1000文字以内で入力してください。';
}

// 取得したい値を配列で格納
$result = ['post', 'empty', 'text', 'nameCount', 'contentCount', 'requestCount'];

if (in_array($validation, $result)) {
    header('Location: index.php#inquiry_link');
    exit();
}

// 公開の可否
$confirm = [];

if ($_POST['display_flag'] == 0) {
    $confirm = '問い合わせ内容を公開しない';
} else {
    $confirm = '問い合わせ内容を公開する';
}

?>

<!DOCTYPE html>
<html lang="jp">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work_php.css">
    <title>お問い合わせ-確認</title>

</head>

<body>
    <div class="inquiry">
        <form id="main_form" action="completion.php" method="post">
            <div class="form_contents">
                <!-- お名前 -->
                <div class="form_low">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="name" value="<?php $_POST['name']; ?>">
                        <p class="long_text"><?php echo $_POST['name']; ?></p>
                    </div>
                </div>
                <!-- ご年齢 -->
                <div class="form_low">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="age" value="<?php $_POST['age']; ?>">
                        <p class="long_text"><?php echo $_POST['age'] ?></p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_low">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="gender" value="<?php $_POST['gender'] ?>">
                        <p class="long_text"><?php echo $_POST['gender'] ?></p>
                    </div>
                </div>
                <!-- お問い合わせ内容 -->
                <div class="form_low">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="content" value="<?php $_POST['content']; ?>">
                        <p class="long_text"><?php echo $_POST['content'] ?></p>
                    </div>
                </div>
                <!-- ご要望 -->
                <div class="form_low" style="border-bottom:1px solid silver;">
                    <div class="form_item">
                        <strong class="form_item_text">ご要望</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="request" value="<?php $_POST['request']; ?>">
                        <p class="long_text"><?php echo $_POST['request'] ?></p>
                    </div>
                </div>
                <!-- 公開 -->
                <p id="disclosure" class="disclosure_item"><?php echo $confirm; ?></p>
            </div>
            <!-- 送信ボタン -->
            <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input type="submit" class="form_button" value="送信">
                <input type="button" class="form_button" onclick="history.back()" value="戻る">
            </div>
        </form>
    </div>
    <!-- JSスクリプト -->
    <script src="MySQL_confirm.js"></script>
</body>
</html>
