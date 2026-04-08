<?php
session_start();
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

if ($_SERVER['REQUEST_METHOD']=== 'POST'):
    $error = [];
    foreach (['name','age','gender','inquiry']as $empty){
        if (empty($_POST[$empty] ?? '')){
            $error[$empty] = "この項目は必須です。";
        }
    }
    if(!empty($error)){
        $_SESSION['error'] = $error;
        header("Location: work.php#form");
        exit;
    }
$name = $_POST["name"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$inquiry = $_POST["inquiry"];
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
                <?php echo htmlspecialchars($gender);?>
                </div>
        </div>
        <div class="threeseven last">
            <h3>お問い合わせ内容</h3>
            <div class="sevenright">
                <?php echo htmlspecialchars($inquiry);?>
            </div>
        </div>
    </div>
    <p class="nofail">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
    <form action="work.complete.php" method="post">
    <div class="button">
        <button type="submit" name="send">送信</button>
        <button type="button" onclick=history.back() name="back">戻る</button>
    </div>
    </form>
</body>
</html>
<?php endif; ?>
