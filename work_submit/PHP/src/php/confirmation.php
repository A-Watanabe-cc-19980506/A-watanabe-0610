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
    if(!empty($_POST['name']) && mb_strlen($_POST['name']) > 30) {
        $error['name'] = "30文字以内で入力してください。";
    }
    if(!empty($_POST['inquiry']) && mb_strlen($_POST['inquiry'])> 1000 ){
        $error['inquiry'] = "1000文字以内で入力してください。";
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
    <div class="button">
    <form action="complete.php" method="post">
        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name);?>">
        <input type="hidden" name="age" value="<?php echo htmlspecialchars($age);?>">
        <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender);?>">
        <input type="hidden" name="inquiry" value="<?php echo htmlspecialchars($inquiry);?>">
        <button type="submit" name="send">送信</button>
</form>
    <form action="work.php#form" method="post">
        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name);?>">
        <input type="hidden" name="age" value="<?php echo htmlspecialchars($age);?>">
        <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender);?>">
        <input type="hidden" name="inquiry" value="<?php echo htmlspecialchars($inquiry);?>">
        <button type="submit" name="back">戻る</button>
    </form>
    </div>
</body>
</html>
<?php endif; ?>
