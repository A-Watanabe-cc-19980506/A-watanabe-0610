<?php
session_start();

// $age_list = [
//     '1' => '20歳未満',
//     '2' => '20~29歳',
//     '3' => '30~39歳',
//     '4' => '40~49歳',
//     '5' => '50~59歳',
//     '6' => '60~69歳',
//     '7' => '70~79歳'
// ];

$age_list = array(
    '20歳未満',
    '20~29歳',
    '30~39歳',
    '40~49歳',
    '50~59歳',
    '60~69歳',
    '70~79歳'
);


$gender_list = array(
    '男性',
    '女性'
);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $errors = [];
    if(empty($_POST['name'])){
        $errors['name'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['name']) > 30){
        $errors['name'] = '30文字以内で入力してください。';
    }
    if($_POST['age'] === ''){
        $errors['age'] = 'この項目は必須です。';
    }
    if(!(in_array($_POST['age'],$age_list))){
        $errors['age'] = '値が不正です。';
    }
    if(empty($_POST['gender'])){
        $errors['gender'] = 'この項目は必須です。';
    }
    if(!(in_array($_POST['gender'],$gender_list))){
        $errors['gender'] = '値が不正です。';
    }
    if(empty($_POST['text'])){
        $errors['text'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['text']) > 1000){
        $errors['text'] = '1000文字以内で入力してください。';
    }
    // 一つでもルール違反したら入力画面に戻る
    if(count($errors) > 0){
        $_SESSION['errors'] = $errors;
        header('Location: ./index.php#form_link');
        exit();
    }
}else{
    header('Location: ./index.php');
    exit();
}
?>

<HTML>
    <head>
        <meta charset="utf-8">
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="confirm_thanks.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <form action="thanks.php" method="POST">
        <table>
            <tr>
                <th>お名前</th>
                <td>
                    <?php echo $_POST["name"]; ?>
                </td>
            </tr>
            <tr>
                <th>ご年齢</th>
                <td>
                    <?php echo $_POST["age"]; ?>
                </td>
            </tr>
            <tr>
                <th>性別</th>
                <td>
                    <?php echo $_POST["gender"]; ?>
                </td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td>
                    <?php echo $_POST["text"];?>
                </td>
            </tr>
        </table>
        <p>
            上記の内容でお間違いなければ、送信ボタンを押してください。
        </p>
        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick="history.back(-1)" value="戻る">
        </div>
    </body>
</HTML>