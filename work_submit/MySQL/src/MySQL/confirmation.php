<?php
session_start();
$token = $_SESSION['csrf_token']??'';
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location:work.php');
    exit;
}
$ages = [
    '1' =>"20歳未満",
    '2' =>"20~29歳",
    '3' =>"30~39歳",
    '4' =>"40~49歳",
    '5' =>"50~59歳",
    '6' =>"60~69歳",
    '7' =>"70歳以上",
];
$genders = [
    '1' => '男性',
    '2' => '女性',
];

$error = [];
foreach (['name','inquiry']as $empty){
    if (empty($_POST[$empty] ?? '')){
        $error[$empty] = "この項目は必須です。";
    }
}
if(!empty($_POST['name']) && mb_strlen($_POST['name']) > 30) {
    $error['name'] = "30文字以内で入力してください。";
}
$allowedAges    = [1, 2, 3, 4, 5, 6, 7];
if (!in_array((int)($_POST['age'] ?? 0), $allowedAges, true)) {
$error['age'] = 'この項目は必須です。';
}
$allowedGenders = [1, 2];
if (!in_array((int)($_POST['gender'] ?? 0), $allowedGenders, true)) {
$error['gender'] = 'この項目は必須です。';
}
if(!empty($_POST['inquiry']) && mb_strlen($_POST['inquiry'])> 1000 ){
    $error['inquiry'] = "1000文字以内で入力してください。";
}
if(!empty($_POST['request']) && mb_strlen($_POST['request'])> 1000 ){
    $error['request'] = "1000文字以内で入力してください。";
}
if(!empty($error)){
    $_SESSION['error'] = $error;
    header("Location: work.php#form");
    exit;
}
$_SESSION['form'] = $_POST;
$take = $_SESSION['form'];
$name = $take["name"];
$age = $take["age"];
$gender = $take["gender"];
$inquiry = $take["inquiry"];
$request = $take["request"];
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="work.css">
    <title>お問い合わせ-確認</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div id="send">
        <div class="threeseven">
            <h3>お名前</h3>
            <div class="sevenright">
                <?php echo htmlspecialchars($name);?>
            </div>
        </div>
        <div class="threeseven">
            <h3>ご年齢</h3>
            <div class="sevenright">
                <?php 
                if (isset($ages[$age])){
                    echo htmlentities($ages[$age]);}
                ?>
            </div>
        </div>
        <div class="threeseven">
            <h3>性別</h3>
            <div class="sevenright">
                <?php echo htmlspecialchars($genders[(int)$gender]??'');?>
                </div>
        </div>
        <div class="threeseven">
            <h3>お問い合わせ内容</h3>
            <div class="sevenright">
                <?php echo htmlspecialchars($inquiry);?>
            </div>
        </div>
        <div class="threeseven last">
            <h3>ご要望</h3>
            <div class="sevenright">
                <?php echo htmlspecialchars($request);?>
            </div>
        </div>
    </div>
    <?php if(!empty($_POST['open'])):?>
        <p class="red">問い合わせを公開する</p>
    <?php endif; ?>
    <p class="nofail">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
    <div class="button">
    <form action="complete.php" method="post">
        <button type="submit" name="send">送信</button>
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
</form>
    <form action="work.php#form" method="post">
        <button type="submit" name="back">戻る</button>
    </form>
    </div>
</body>
</html>