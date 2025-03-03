<?php
session_start(); //セッションスタート

//トークン生成
$token = uniqid('', true);

//トークンをセッション変数にセット
$_SESSION['token'] = $token;


//お問い合わせ内容入力画面にリダイレクト：URLにPOST以外でアクセスした時
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $_SESSION = [];
    session_unset();
    header('Location: work.php');
    exit();
}

// ここからお問い合わせ内容確認 //
//お名前入力欄チェック
if (empty($_POST["name"]) || strlen(trim($_POST['name'])) == 0) {
    $_SESSION["flash"]["name_error_session"] = "お名前は必ず入力してください。";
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
    $_SESSION["flash"]["age_error_session"] = "ご年齢は必ず入力してください。"; //セレクトボックスのoption内value値空欄時
} else {
    $_SESSION["flash"]["age_error_session"] = "不正な値です。"; //規定の数字（1~7）外や数字以外入力時
}

//性別欄チェック
$numForPostValueGender = $_POST["gender"]; //POST値（String値）取得
$numForCheckGender = [1, 2]; //POST値チェック用数字配列
if (in_array($numForPostValueGender, $numForCheckGender)) {
    $_SESSION["flash"]["gender_error_session"] = "";
    $_SESSION["original"]["gender"] = $_POST["gender"];
} else if (empty($_POST["gender"])) {
    $_SESSION["flash"]["gender_error_session"] = "性別は必ず入力してください。"; //ラジオボタンのvalue値空欄時
} else {
    $_SESSION["flash"]["gender_error_session"] = "不正な値です。"; //規定の数字（1,2）外や数字以外入力時
}

if (empty($_POST["content"]) || strlen(trim($_POST['content'])) == 0) {
    $_SESSION["flash"]["content_error_session"] = "お問い合わせ内容は必ず入力してください。";
} else {
    $_SESSION["flash"]["content_error_session"] = "";
    $_SESSION["original"]["content"] = $_POST["content"];
}

//お問い合わせ内容入力画面にリダイレクト
if ($_SESSION["flash"]["name_error_session"] == "お名前は必ず入力してください。" ||
    $_SESSION["flash"]["age_error_session"] == "ご年齢は必ず入力してください。" ||
    $_SESSION["flash"]["age_error_session"] == "不正な値です。" ||
    $_SESSION["flash"]["gender_error_session"] == "性別は必ず入力してください。" ||
    $_SESSION["flash"]["gender_error_session"] == "不正な値です。" ||
    $_SESSION["flash"]["content_error_session"] == "お問い合わせ内容は必ず入力してください。"
) {$_SESSION["original"] = [];
   header('Location: /php/work.php#inquiry_link');
   exit();
} else {
   $_SESSION["flash"] = [];
}
// ここまでお問い合わせ内容確認 //

//ご要望内容欄保持（必須項目ではないため、内容確認はしていない）
if (empty($_POST["request"])) {
} else {
    $_SESSION["original"]["request"] = $_POST["request"];
}

//お問い合わせ内容公開・非公開チェックボタン保持（必須項目ではないため、内容確認はしていない）
if (empty($_POST["display_flg"])) {
} else {
    $_SESSION["original"]["display_flg"] = $_POST["display_flg"];
}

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
                <input type="hidden" name="name" value="<?php
                    echo htmlspecialchars($_POST["name"]); 
                    ?>">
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
                <input type="hidden" name="age" value="<?php
                    echo htmlspecialchars($_POST["age"]); 
                    ?>">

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
                <input type="hidden" name="gender" value="<?php
                    echo htmlspecialchars($_POST["gender"]); 
                    ?>">
            </div>
        </div>

        <!-- お問い合わせ -->
        <div class="form_row">
            <!-- お問い合わせ項目 -->
            <div class="form_item">
                <div class="form_item_text bold_text">お問い合わせ内容</div>
            </div>
            <!-- 入力内容記載項目 -->
            <div class="form_content">
                <p class="form_input_content">
                    <?php
                    //確認画面の入力内容表示の際に受け取る"content"は完了画面で送信する際には"question"になる
                    echo htmlspecialchars($_POST["content"]); 
                    ?>
                </p>
                <input type="hidden" name="question" value="<?php
                    echo htmlspecialchars($_POST["content"]); 
                    ?>">
            </div>
        </div>

        <!-- ご要望 -->
        <div class="form_row">
            <!-- ご要望項目 -->
            <div class="form_item form_item_last_element">
                <div class="form_item_text bold_text">ご要望</div>
            </div>
            <!-- 入力内容記載項目 -->
            <div class="form_content form_item_last_element">
                <p class="form_input_content">
                    <?php
                    echo htmlspecialchars($_POST["request"]);
                    ?>
                </p>
                <input type="hidden" name="request" value="<?php
                    echo htmlspecialchars($_POST["request"]); 
                    ?>">
            </div>
        </div>

        <div class="form_checkbox_div">
            <p class="form_checkbox_label"><?php
            echo isset($_POST["display_flg"]) ? '<span style="color:red;">問い合わせ内容を公開する</span>' : "問い合わせ内容を公開しない";
            ?></p>
            <input type="hidden" name="display_flg" value="<?php
                    //$_POST["display_flg"]の値を操作。チェックボックスにチェックが入っていない場合は
                    //NULLになるが、ここでそれを2に変更する。（データベースでNULLが禁止されているため。）
                    if($_POST["display_flg"] == null){
                        echo "2";
                    } else {
                        //以下は1の値。
                        echo htmlspecialchars($_POST["display_flg"]); 
                    }
                    ?>">
        </div>

        <!-- セッションを利用した2重登録防止 -->
        <input type="hidden" name="token" value="<?php echo $token;?>">


        <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" value="戻る" onclick="location.replace('work.php#inquiry_link');">
        </div>

    </form>

</body>

</html>
