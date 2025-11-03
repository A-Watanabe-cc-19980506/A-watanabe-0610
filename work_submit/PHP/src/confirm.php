<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // セッション削除して初期化
    unset($_SESSION['form']);
    unset($_SESSION['errors']);
    unset($_SESSION['old']);

    header("Location: index.php");
    exit;
}
// POST受信
$name = trim($_POST['name'] ?? '');
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = trim($_POST['content'] ?? '');
if ($_SESSION['token'] !== $_POST['token']) {
    unset($_SESSION['form']);
    unset($_SESSION['errors']);
    unset($_SESSION['old']);
    exit;
}
// 年齢配列
$ageList = [
    "under20" => "20歳未満",
    "20-29" => "20〜29歳",
    "30-39" => "30〜39歳",
    "40-49" => "40〜49歳",
    "50-59" => "50〜59歳",
    "60-69" => "60〜69歳",
    "70-79" => "70〜79歳",
    "80over" => "80歳以上",
];

// バリデーション
$errors = [];
if ($name === "")
    $errors['name'] = "<p class='error_msg'>この項目は必須です。</p>";
elseif (mb_strlen($name) > 30)
    $errors['name'] = "<p class='error_msg'>30文字以内で入力してください。</p>";

if ($age === "")
    $errors['age'] = "<p class='error_msg'>この項目は必須です。</p>";
elseif (!array_key_exists($age, $ageList))
    $errors['age'] = "<p class='error_msg'>この項目に不正な入力です。</p>";

if ($gender === "")
    $errors['gender'] = "<p class='error_msg'>この項目は必須です。</p>";

if ($content === "")
    $errors['content'] = "<p class='error_msg'>この項目は必須です。</p>";
elseif (mb_strlen($content) > 1000)
    $errors['content'] = "<p class='error_msg'>1000文字以内で入力してください。</p>";

// エラー時
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['name' => $name, 'age' => $age, 'gender' => $gender, 'content' => $content];
    header("Location: index.php");
    exit;
}

// 正常 → 入力データをセッションに保存
$_SESSION['form'] = ['name' => $name, 'age' => $age, 'gender' => $gender, 'content' => $content];

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="work.css">
    <title>お問い合わせ-確認</title>
</head>

<body>
    <!--確認画面-->
    <div class="inquiry">
        <form action="complete.php" method="POST">
            <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">
            <div class="form_contents">
                <!--名前-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <p class="long_text"><?php echo htmlspecialchars($name); ?></p>
                    </div>
                </div>
                <!--年齢-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <?php echo $ageList[$age]; ?>
                    </div>
                </div>
                <!--性別-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <?php echo ($gender === "male") ? "男性" : "女性"; ?>
                    </div>
                </div>
                <!--お問い合わせ-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <p class="long_text"><?php echo nl2br(htmlspecialchars($content)); ?></p>
                    </div>
                </div>
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" value="送信">
                <input class="form_button" type="button" value="戻る" onclick="history.back()">
            </div>
            <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <input type="hidden" name="age" value="<?php echo htmlspecialchars($age); ?>">
            <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>">
            <input type="hidden" name="content" value="<?php echo htmlspecialchars($content); ?>">
        </form>
    </div>
</body>

</html>