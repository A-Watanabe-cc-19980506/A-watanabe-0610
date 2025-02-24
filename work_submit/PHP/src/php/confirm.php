<?php
session_start(); //セッションスタート

//お問い合わせ内容入力画面にリダイレクト：URLにPOST以外でアクセスした時
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $_SESSION = [];
    session_unset(); 
    header('Location: work.php');
    exit();
}

// ここからお問い合わせ内容チェック //
//お名前入力欄チェック
if (empty($_POST["name"])) {
    $_SESSION["flash"]["name_error_session"] = "この項目は必須です。";
} else {
    $_SESSION["flash"]["name_error_session"] = "";
    $_SESSION["original"]["name"] = $_POST["name"];
}

//ご年齢欄チェック
$numForPostValueAge = $_POST["age"]; //POST値（String）取得
$numForCheck = [1, 2, 3, 4, 5, 6, 7]; //POST値チェック用数字配列
if (in_array($numForPostValueAge, $numForCheck)) {
    $_SESSION["flash"]["age_error_session"] = "";
    $_SESSION["original"]["age"] = $_POST["age"];
} else if (empty($_POST["age"])) {
    $_SESSION["flash"]["age_error_session"] = "この項目は必須です。"; //セレクトボックスのoption内value値空欄時
} else {
    $_SESSION["flash"]["age_error_session"] = "値が不正です。"; //規定の数字（1~7）外や数字以外入力時
}

//性別欄チェック
$numForPostValueGender = $_POST["gender"]; //POST値（String値）取得
$numForCheckGender = [1, 2]; //POST値チェック用数字配列
if (in_array($numForPostValueGender, $numForCheckGender)) {
    $_SESSION["flash"]["gender_error_session"] = "";
    $_SESSION["original"]["gender"] = $_POST["gender"];
} else if (empty($_POST["gender"])) {
    $_SESSION["flash"]["gender_error_session"] = "この項目は必須です。"; //ラジオボタンのvalue値空欄時
} else {
    $_SESSION["flash"]["gender_error_session"] = "値が不正です。"; //規定の数字（1,2）外や数字以外入力時
}

//お問い合わせ内容欄チェック
if (empty($_POST["content"])) {
    $_SESSION["flash"]["content_error_session"] = "この項目は必須です。";
} else {
    $_SESSION["flash"]["content_error_session"] = "";
    $_SESSION["original"]["content"] = $_POST["content"];
}

//お問い合わせ内容入力画面にリダイレクト：POST値のうち一つでもempty（エラーメッセージ:「この項目は必須です。」）またはエラーメッセージに「値が不正です。」がある場合
if (empty($_POST["name"]) || empty($_POST["age"]) || empty($_POST["gender"]) || empty($_POST["content"]) || $_SESSION["flash"]["age_error_session"] == "値が不正です。" || $_SESSION["flash"]["gender_error_session"] == "値が不正です。") {
    $_SESSION["original"] = [];
    header('Location: /php/work.php#inquiry_link');
    exit();
} else {
    $_SESSION["flash"] = [];
}
// ここまでお問い合わせ内容確認 //
?>

<html>

<head>
    <meta charset="utf-8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="../CSS/confirm.css">
</head>

<body>
    <!-- complete画面に遷移するためのform画面 -->
    <form id="main_form" action="complete.php" method="POST">
        <!-- 確認画面お名前横一列 -->
        <div class="form_row">
            <!-- お名前項目 -->
            <div class="form_item">
                <div class="form_item_text bold_text">お名前</div>
            </div>
            <!-- 入力内容記載項目 -->
            <div class="form_content">
                <p><?php 
                echo htmlspecialchars($_POST["name"]); ?>
                </p>
            </div>
        </div>

        <!-- 確認画面年齢横一列 -->
        <div class="form_row">
            <!-- ご年齢項目 -->
            <div class="form_item">
                <div class="form_item_text bold_text">ご年齢</div>
            </div>
            <!-- 入力内容記載項目 -->
            <div class="form_content">
                <p><?php
                    $ages = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上"];
                    echo $ages[$_POST["age"] - 1]; ?>
                </p>

            </div>
        </div>

        <!-- 性別 -->
        <div class="form_row">
            <!-- 性別項目 -->
            <div class="form_item">
                <div class="form_item_text bold_text">性別</div>
            </div>
            <!-- 入力内容記載項目 -->
            <div class="form_content">
                <p><?php
                    $gender = ["男性", "女性"];
                    echo $gender[$_POST["gender"] - 1];
                    ?>
                </p>
            </div>
        </div>

        <!-- 問い合わせ -->
        <div class="form_row">
            <!-- お問い合わせ内容項目 -->
            <div class="form_item form_item_last_element">
                <div class="form_item_text bold_text">お問い合わせ内容</div>
            </div>
            <!-- 入力内容記載項目 -->
            <div class="form_content form_item_last_element">
                <p class="form_input_content">
                    <?php echo htmlspecialchars($_POST["content"]); ?>
                </p>
            </div>
        </div>

        <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" value="戻る" onclick="location.replace('work.php#inquiry_link');">
        </div>

    </form>

</body>

</html>
