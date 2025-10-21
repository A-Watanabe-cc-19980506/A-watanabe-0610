<?php
session_start();

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: work.php");
    exit();
}

$name = $_POST["name"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$content = $_POST["content"];

$rules = [
    'name' => "名前を入力してください。",
    'age' => "年齢を選択してください。",
    'gender' => "性別を選択してください。",
    'content' => "お問い合わせ内容を入力してください。"
];
$errors = [];

foreach ($rules as $key => $message) {
    if(empty($key)){
        $errors[] = $message;
    }
}
if(!empty($error)) {
    $_SESSION['errors'] = $errors;
    header("Location: work.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="confirm.css">
</head>
<body>
    <table>
        <tr>
            <th>お名前</th>
            <td><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <tr>
            <th>ご年齢</th>
            <td><?php echo $age; ?></td>
        </tr>
        <tr>
            <th>性別</th> 
            <td><?php echo $gender; ?></td>
        </tr>
        <tr>
            <th>お問い合わせ内容</th>
            <td><?php echo nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8')); ?></td>
        </tr>
    </table>
    <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
    <div class="input_area">
            <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="content" value="<?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    <div class="button_area">
        <form action="complete.php" method="post">
            <input type="submit" value="送信" class="form_button">
            <input type="button" onclick="history.back()" value="戻る" class="form_button">
    </form>
    </div>
</body>
</html>


