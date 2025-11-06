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
    "1" => "20歳未満",
    "2" => "20〜29歳",
    "3" => "30〜39歳",
    "4" => "40〜49歳",
    "5" => "50〜59歳",
    "6" => "60〜69歳",
    "7" => "70〜79歳",
    "8" => "80歳以上",
];

// バリデーション
$errors = [];
if ($name === "")
    $errors['name'] = "この項目は必須です。";
elseif (mb_strlen($name) > 30)
    $errors['name'] = "30文字以内で入力してください。";

if ($age === "")
    $errors['age'] = "この項目は必須です。";
elseif (!array_key_exists($age, $ageList))
    $errors['age'] = "この項目に不正な入力です。";

if ($gender === "")
    $errors['gender'] = "この項目は必須です。";

if ($content === "")
    $errors['content'] = "この項目は必須です。";
elseif (mb_strlen($content) > 1000)
    $errors['content'] = "1000文字以内で入力してください。";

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
        </form>
    </div>
</body>

</html>