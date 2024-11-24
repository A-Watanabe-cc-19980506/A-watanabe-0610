<?php
session_start();

$age_list = [
    "1" => '20歳未満',
    "2" => '20~29歳',
    "3" => '30~39歳',
    "4" => '40~49歳',
    "5" => '50~59歳',
    "6" => '60~69歳',
    "7" => '70歳以上'
];

$gender_list = [
    "1" => '男性',
    "2" => '女性'
];

$age = $_POST['age'];
$gender = $_POST['gender'];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $errors = [];
    if(empty($_POST['name'])){
        $errors['name'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['name']) > 30){
        $errors['name'] = '30文字以内で入力してください。';
    }
    if(empty($_POST['age'])){
        $errors['age'] = 'この項目は必須です。';
    }
    if(!array_key_exists($age,$age_list)){
        $errors['age'] = '値が不正です。';
        var_dump($age);
    }
    if(empty($_POST['gender'])){
        $errors['gender'] = 'この項目は必須です。';
    }
    if(!array_key_exists($gender,$gender_list)){
        $errors['gender'] = '値が不正です。';
    }
    if(empty($_POST['question'])){
        $errors['question'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['question']) > 1000){
        $errors['question'] = 'お問い合わせ内容は1000文字以内で入力してください。';
    }
    if(mb_strlen($_POST['request']) > 1000){
        $errors['request'] = 'ご要望は1000文字以内で入力してください。';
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
        <link rel="stylesheet" href="./css/confirm_thanks.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <form action="thanks.php" method="POST">
        <table>
            <tr>
                <th>お名前</th>
                <td>
                    <input type="hidden" name="name" value="<?php echo $_POST['name']; ?>"> 
                    <?php echo $_POST["name"]; ?>  
                </td>
            </tr>
            <tr>
                <th>ご年齢</th>
                <td>
                    <input type="hidden" name="age" value="<?php echo $_POST['age']; ?>"> 
                    <?php echo $age_list[$age]; ?>
                </td>
            </tr>
            <tr>
                <th>性別</th>
                <td>
                    <input type="hidden" name="gender" value="<?php echo $_POST['gender']; ?>"> 
                    <?php echo $gender_list[$gender]; ?>
                </td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td>
                    <input type="hidden" name="question" value="<?php echo $_POST['question']; ?>"> 
                    <?php echo $_POST["question"];?>
                </td>
            </tr>
            <tr>
                <th>ご要望</th>
                <td>
                    <input type="hidden" name="request" value="<?php echo $_POST['request']; ?>"> 
                    <?php echo $_POST["request"];?>
                </td>
            </tr>
        </table>
        <div class="check">
            <input type="hidden" name="display_flg" value="<?php echo $_POST['display_flg']; ?>"> 
            <?php
            if($_POST["display_flg"]){
                echo '<p style="color: red;">問い合わせを公開する</p>';
            }else{
                echo '<p>問い合わせを公開しない</p>';
            }
            ?>
        </div>
        <p class="confirm_text">
            上記の内容でお間違いなければ、送信ボタンを押してください。
        </p>
        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick="history.back(-1)" value="戻る">
        </div>
    </body>
</HTML>