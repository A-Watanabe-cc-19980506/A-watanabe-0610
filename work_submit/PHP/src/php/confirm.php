<?php
//入力画面からのデータを処理
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $content = $_POST["content"];
} else {
    header("Location: work.php");
    exit();
}

//エラーメッセージを格納
$errors = [];

//以下必須項目の確認
//名前のバリデーション実装「必須、30文字以内」
if(empty($_POST["name"])){
    $errors["name"] = "この項目は必須です。";
}elseif(mb_strlen($_POST["name"])> 30){
    $errors["name"] = "30文字以内で入力してください。";
}else{
    $name = htmlspecialchars($_POST["name"],ENT_QUOTES);
}

//年齢のバリデーション実装「必須、値が不正」
$ages = [
    "20歳未満",
    "20～29歳",
    "30～39歳",
    "40～49歳",
    "50～59歳",
    "60～69歳",
    "70歳以上"
];
if(!isset($_POST["age"]) || $_POST["age"] === ''){
    $errors["age"] = "この項目は必須です。";
}elseif(!in_array($_POST["age"],$ages)){
    $errors["age"] = "値が不正です。";
}else{
    $age = htmlspecialchars($_POST["age"],ENT_QUOTES);
}

//性別のバリデーション実装「必須」
$genders = ["男性","女性"];
if(empty($_POST["gender"])|| !in_array($_POST["gender"],$genders,true)){
    $errors["gender"] = "この項目は必須です。";
}else{
    $gender = htmlspecialchars($_POST ["gender"],ENT_QUOTES);
}

//お問い合わせ内容のバリデーション実装「必須、1000文字以内」
if(empty($_POST["content"])){
    $errors["content"] = "この項目は必須です。";
}elseif(mb_strlen($_POST["content"])> 1000){
    $errors["content"] = "1000文字以内で入力してください。";
}else{
    $content = htmlspecialchars($_POST["content"],ENT_QUOTES);
}


//エラーがあった場合、元の入力画面「work.php」のページに戻る(リダイレクト)
if(!empty($errors)){
    session_start();
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $_POST; //入力内容を保持
    header("location: work.php#error_return");
    exit();
}

//POST形式以外でのアクセスをされた場合、元の入力画面「work.php」のページに戻る(リダイレクト)
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: work.php');
    exit;
}
?>



<html>

<head>
    <link rel="stylesheet" href="work.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-確認</title>
</head>

<body>
    <div class="inquiry">
        <div id="main_inquiry">
            <!--名前-->
            <div class="inquiry_row">
                <div class="inquiry_item">
                    <strong class="inquiry_item_text">お名前</strong>
                </div>
                <div class="inquiry_content">
                    <p><?php echo $name; ?></p>
                </div>
            </div>
            <!--年齢-->
            <div class="inquiry_row">
                <div class="inquiry_item">
                    <strong class="inquiry_item_text">ご年齢</strong>
                </div>
                <div class="inquiry_content">
                    <p><?php echo $age; ?></p>
                </div>
            </div>
            <!--性別-->
            <div class="inquiry_row">
                <div class="inquiry_item">
                    <strong class="inquiry_item_text">性別</strong>
                </div>
                <div class="inquiry_content">
                    <p><?php echo $gender; ?></p>
                </div>
            </div>
            <!--お問い合わせ内容-->
            <div class="inquiry_row">
                <div class="inquiry_item">
                    <strong class="inquiry_item_text">お問い合わせ内容</strong>
                </div>
                <div class="inquiry_content">
                    <p class="text_long"><?php echo $content; ?></p>
                </div>
            </div>
        </div>

    </div>

    <form action="complete.php" method="post" id="main_inquiry">
        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <input type="hidden" name="age" value="<?php echo $age; ?>">
        <input type="hidden" name="gender" value="<?php echo $gender; ?>">
        <input type="hidden" name="content" value="<?php echo $content; ?>">
        <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="send_button">
            <input type="submit" value="送信" class="inquiry_button">
            <input type="button" value="戻る" onclick="history.back()" class="inquiry_button">
        </div>
    </form>
</body>

</html>