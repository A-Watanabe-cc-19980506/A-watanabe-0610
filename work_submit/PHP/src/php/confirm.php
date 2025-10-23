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
    'name' => "この項目は必須です。",
    'name_lenght' => "30文字以内で入力してください。",
    'age' => "この項目は必須です。",
    'gender' => "性別を選択してください。",
    'content' => "この項目は必須です。",
    'content_lenght' => "1000文字以内で入力してください。"
];
$maxLenght= 30;
$maxLenghtContent = 1000;

if(empty($name)){
    $errors['name'] = $rules['name'];
}elseif(strlen($name) > $maxLenght){
    $errors['name'] = $rules['name_lenght'];
};
if(empty($age)){
    $errors['age'] = $rules['age'];
};
if(empty($gender)){
    $errors['gender'] = $rules['gender'];
};
if(empty($content)){
    $errors['content'] = $rules['content'];
}elseif(strlen($content) > $maxLenghtContent){
    $errors['content'] = $rules['content_lenght'];
};

if(!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: work.php#inquiry_link");
    exit();
};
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
            <td><?php
            $ages = [
                1 => "20歳未満",
                2 => "20~29歳",
                3 => "30~39歳",
                4 => "40~49歳",
                5 => "50~59歳",
                6 => "60~60歳",
                7 => "70歳以上"
            ];
            $age_value = $_POST['age'];
            $age_label = $ages[$age_value];
            echo "$age_label";
             ?></td>
        </tr>
        <tr>
            <th>性別</th> 
            <td><?php 
            $gender_value = $_POST['gender'];
            
            if ($gender_value === "1") {
                $gender_label = "男性";
            }elseif ($gender_value === "2") {
                $gender_label = "女性";
            }
            echo "$gender_label";
            ?></td>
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


