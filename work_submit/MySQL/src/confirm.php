<?php
session_start();

// POSTでなければ戻す
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: work.php#toiawase");
    exit;
}

//バリデーションで使用する
$ageDisp = [
    0 => "20歳未満",
    1 => "20~29歳",
    2 => "30~39歳",
    3 => "40~49歳",
    4 => "50~59歳",
    5 => "60~69歳",
    6 => "70歳以上",
];

// 入力値を取得してSESSIONに保存
$name   = $_POST["name"]   ?? "";
$age    = $_POST["age"]    ?? "";
$gender = $_POST["gender"] ?? "";
$detail = $_POST["detail"] ?? "";
$request = $_POST["request"] ?? "";
$is_public = isset($_POST["is_public"]) ? "1" : "0";

$_SESSION["name"]   = $_POST["name"]   ?? "";
$_SESSION["age"]    = $_POST["age"]    ?? "";
$_SESSION["gender"] = $_POST["gender"] ?? "";
$_SESSION["detail"] = $_POST["detail"] ?? "";
$_SESSION["request"] = $_POST["request"] ?? "";
$_SESSION["is_public"] = $is_public;

// エラーを格納する配列
$errors = [];

// バリデーション
if (empty($name)) {
    $errors["name"] = "お名前を入力してください";
} elseif (mb_strlen($name) > 30) {
    $errors["name"] = "お名前は30文字以内で入力してください";
}
if ($age === "") {
    $errors["age"] = "年齢を選択してください";
} elseif (!array_key_exists((int)$age, $ageDisp)) {
    $errors["age"] = "年齢の値が不正です";
}
if (empty($gender)) {
    $errors["gender"] = "性別を選択してください";
} elseif (!in_array($gender, ["1", "2"], true)) {
    $errors["gender"] = "性別の値が不正です";
}
if (empty($detail)) {
    $errors["detail"] = "お問い合わせ内容を入力してください";
} elseif (mb_strlen($detail) > 1000) {
    $errors["detail"] = "お問い合わせ内容は1000文字以内で入力してください";
}
if (empty($request)) {
    $errors["request"] = "ご要望を入力してください";
} elseif (mb_strlen($request) > 1000) {
    $errors["request"] = "ご要望は1000文字以内で入力してください";
}

// エラーがあれば戻す
if (!empty($errors)) {
    $_SESSION["name"]             = $name;
    $_SESSION["age"]              = $age;
    $_SESSION["gender"]           = $gender;
    $_SESSION["detail"]           = $detail;
    $_SESSION["request"]           = $request;
    $_SESSION["input-name-err"]   = $errors["name"]   ?? "";
    $_SESSION["age-err"]          = $errors["age"]    ?? "";
    $_SESSION["gender-err"]       = $errors["gender"] ?? "";
    $_SESSION["input-detail-err"] = $errors["detail"] ?? "";
    $_SESSION["input-request-err"] = $errors["request"] ?? "";
    header("Location: work.php#toiawase");
    exit;
}

// 表示用に整形

$displayName   = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$displayAge = $ageDisp[(int)$age];
$displayGender = $gender === "1" ? "男性" : "女性";
$displayDetail = nl2br(htmlspecialchars($detail, ENT_QUOTES, 'UTF-8'));
$displayRequest = nl2br(htmlspecialchars($request, ENT_QUOTES, 'UTF-8'));
$publicColor = ($is_public === "1") ? "color:red;" : "color:black;";
$publicText  = ($is_public === "1") ? "問い合わせを公開する" : "問い合わせを公開しない";
?>

<!DOCTYPE html>
<html lang="ja">
<link rel="stylesheet" href="work.css">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./work.css">
    <title>問い合わせ-確認</title>
</head>

<body>
    <form class="submit-form" method="post" action="complete.php">
        <div class="inquiry">
            <form id="main_form" action="confirm.php" method="post"> <!-- actionとmethod追加 -->
                <div class="form">
                    <div class="form_block">
                        <div class="form_item">
                            <label class="form_item_text" for="name">お名前</label>
                        </div>
                        <div class="form_content">
                            <div class="form-field">
                                <?php
                                echo $displayName;
                                ?>
                            </div>
                            <p class="error-msg"><?php echo $nameErr; ?></p>
                        </div>
                    </div>
                    <div class="form_block">
                        <div class="form_item">
                            <label class="form_item_text" for="age">ご年齢</label>
                        </div>
                        <div class="form_content">
                            <div class="form-field">
                                <?php
                                echo $displayAge;
                                ?>
                            </div>
                            <p class="error-msg"><?php echo $ageErr; ?></p>
                        </div>
                    </div>
                    <div class="form_block">
                        <div class="form_item">
                            <label class="form_item_text">性別</label>
                        </div>
                        <div class="form_content">
                            <div class="form-field">
                                <?php
                                echo $displayGender;
                                ?>
                                <p class="error-msg"><?php echo $genderErr; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="form_block">
                        <div class="form_item">
                            <label class="form_item_text" for="toiawase_text">お問い合わせ内容</label>
                        </div>
                        <div class="form_content">
                            <div class="form-field">
                                <?php
                                echo $displayDetail;
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="form_block">
                        <div class="form_item">
                            <label class="form_item_text" for="request">ご要望</label>
                        </div>
                        <div class="form_content">
                            <div class="form-field">
                                <?php
                                echo $displayRequest;
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="confirm_php">
                        <p class="public_text" style="<?php echo $publicColor; ?>">
                            <?php echo $publicText; ?>
                        <p class="contact-describe">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                        <div class="index-button">
                            <button id="btn-send" type="submit" class="button">送信</button>
                            <button id="btn-back" type="button" class="button">戻る</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </form>
    <script src="confirm.js"></script>
</body>

</html>