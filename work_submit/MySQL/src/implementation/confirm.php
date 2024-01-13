<?php
// セッションの利用を開始
session_start();

// 確認画面、送信完了画面のURLにPOST以外の形式でアクセスするとトップ画面にリダイレクト
if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location:work.php");
    exit; 
}

// エラーメッセージの配列を初期化
$errors = array();

// POSTリクエストの場合のみ処理を実行
if(empty($_POST["name"])){
    $errors["name"] = "お名前は必須です。";
}
if(mb_strlen($_POST["name"]) >= 30){
    $errors["name_length"] = "お名前は30文字以内で入力してください。";
}
if(empty($_POST["age"])){
    $errors["age"] = "ご年齢は必須です。";
}
if(empty($_POST["gender"])){
    $errors["gender"] = "性別は必須です。";
}
if(empty($_POST["question"])){
    $errors["question"] = "お問い合わせ内容は必須です。";
}
if(mb_strlen($_POST["question"]) >= 1000){
    $errors["question_length"] = "お問い合わせ内容は1000文字以内で入力してください。";
}
if(empty($_POST["request"])){
    $errors["request"] = "ご要望は必須です。";
}
if(mb_strlen($_POST["request"]) >= 1000){
    $errors["request_length"] = "ご要望は1000文字以内で入力してください。";
}
// エラーがある場合、セッションにエラー情報を格納
if(!(count($errors) === 0)){
    $_SESSION["errors"] = $errors;
    header("Location:work.php#inquiry_link"); // エラーがある場合は元のフォームにリダイレクト
    exit;
}

// POSTデータをセッションに保存
$_SESSION["form_data"] = $_POST;

// セッションからデータを取得
$name = $_SESSION["form_data"]["name"];
$age = $_SESSION["form_data"]["age"];
$gender = $_SESSION["form_data"]["gender"];
$question = $_SESSION["form_data"]["question"];
$request = $_SESSION["form_data"]["request"];
$display_flg = $_SESSION["form_data"]["display_flg"];

$_SESSION["name"] = $name;
$_SESSION["age"] = $age;
$_SESSION["gender"] = $gender;
$_SESSION["question"] = $question;
$_SESSION["request"] = $request;
$_SESSION["display_flg"] = $display_flg;

unset($_SESSION["inserted"]); // 不要なセッション変数を削除

// 年齢データの配列
$age_array = [
    "1" => "20歳未満",
    "2" => "20~29歳",
    "3" => "30~39歳",
    "4" => "40~49歳",
    "5" => "50~59歳",
    "6" => "60~69歳",
    "7" => "70歳以上"
];

// 性別データの配列
$gender_array=[
    "1"=> "男性",
    "2"=> "女性",
];
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
<div class="inquiry">
    <form id="form" action="completed.php" method="POST">
        <div class="form_contents">
            <!----- 名前 ----->
            <div class="form_h">
                <div class="form_item"> 
                    <strong class="form_item_text">お名前</strong> 
                </div>
                <div class="form_content"> 
                    <p>
                    <?php echo $_POST["name"]?>
                    </p>
                </div>
            </div>
            <!----- 年齢 ----->
            <div class="form_h">
                <div class="form_item"> 
                    <strong class="form_item_text">ご年齢</strong> 
                </div>
                <div class="form_content">
                    <p>
                    <?php echo $age_array[$_POST["age"]]?>
                    </p>
                </div>
            </div>
            <!----- 性別 ----->
            <div class="form_h">
                <div class="form_item"> 
                    <strong class="form_item_text">性別</strong> 
                </div>
                <div class="form_content">
                    <p>
                    <?php echo $gender_array[$_POST["gender"]]?>
                    </p>
                </div>
            </div>
            <!----- 問い合わせ ----->
            <div class="form_h">
                <div class="form_item">
                    <strong class="form_item_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <p>
                    <?php echo $_POST["question"]?>
                    </p> 
                </div>
            </div>
            <!----- 要望 ----->
            <div class="form_h">
                <div class="form_item">
                    <strong class="form_item_text">ご要望</strong>
                </div>
                <div class="form_content">
                    <p>
                    <?php echo $_POST["request"]?>
                    </p> 
                </div>
            </div>
        </div>
        <div class="confirm_check_text">
                    <p class="private_text">
                        <?php
                            if(($_POST["display_flg"]) == "0"){
                                echo "問い合わせ内容を公開しない";
                            }
                        ?>
                    </p>
                    <p class="public_text">
                        <?php
                            if(($_POST["display_flg"]) == "1"){
                                echo "問い合わせ内容を公開する";
                            }
                        ?>
                    </p>
                </div>
        <p class="confirm_text_php">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick=history.back() value="戻る">
        </div>
    </form>
</div>
</body>
</html>