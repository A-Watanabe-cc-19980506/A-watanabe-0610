<?php
session_start();

if($_SERVER['REQUEST_METHOD']!=='POST'){
    header('Location:index.php');
    exit();
}

$errors = $_SESSION['errors']??[];

$name = trim($_POST['name']?? '');
$age = trim($_POST['age']?? '');
$gender = trim($_POST['gender']?? '');
$message = trim($_POST['message']?? '');
$request = trim($_POST['request']?? '');
$publish_status = isset($_POST['display_flg']) && $_POST ['display_flg'] === '1';

if($name ===''){
    $errors['name'] = 'この項目は必須です。';
}elseif(mb_strlen($name)>30){
    $errors['name'] = '30文字以内で入力してください。';
}
$valid_ages = ['1','2','3','4','5','6','7'];
if($age ===''){
    $errors['age'] = 'この項目は必須です。';
}elseif(!in_array($age,$valid_ages,true)){
    $errors['age'] = '値が不正です';
}
if($gender ===''){
    $errors['gender'] = 'この項目は必須です。';
}elseif(!in_array($gender,['0','1'],true)){
    $errors['gender'] = '値が不正です';
}
if($message ===''){
    $errors['message'] = 'この項目は必須です。';
}elseif(mb_strlen($message)>1000){
    $errors['message'] = '1000文字以内で入力してください。';
}
if($request ===''){
    $errors['request'] = 'この項目は必須です。';
}elseif(mb_strlen($request)>1000){
    $errors['request'] = '1000文字以内で入力してください。';
}
if(!empty($errors)){
    $_SESSION['errors'] = $errors;
    header('Location: index.php#contact');
    exit();
}
$_SESSION['name'] = $name;
$_SESSION['age'] = $age;
$_SESSION['gender'] = $gender;
$_SESSION['message'] = $message;
$_SESSION['request'] = $request;
$_SESSION['publish'] = $publish_status;
unset($_SESSION['errors']);

?>

<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-確認</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="confirm.css">
    </head>
    <body>
    <div class="contact">
        <form action="complete.php" method="post">
            <table class="form">
                <tr>
                    <th class="form_left">お名前</th>
                    <td>
                        <p class="form_text"><?php echo $name; ?></p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">ご年齢</th>
                    <td>
                        <p class="form_text">
                        <?php
            
                            $categories = [
                                    '1'=>'20歳未満',
                                    '2'=>'20~29歳',
                                    '3'=>'30~39歳',
                                    '4'=>'40~49歳',
                                    '5'=>'50~59歳',
                                    '6'=>'60~69歳',
                                    '7'=>'70歳以上'
                                ];
                               
                                echo htmlspecialchars($categories[$age] ?? '不明');
                                ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">性別</th>
                    <td>
                        <p class="form_text"><?php echo 'gender' === '0' ? '男性' : '女性'; ?></p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">お問い合わせ内容</th>
                    <td>
                        <div class="form_text"><?= nl2br(htmlspecialchars($message)) ?></div>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">ご要望</th>
                    <td>
                        <div class="form_text"><?= nl2br(htmlspecialchars($request)) ?></div>
                    </td>
                </tr>
            </table>
            <?php if($publish_status):?>
                <P class="red">問い合わせを公開する</P>
            <?php else: ?>
                <P class="black">問い合わせを公開しない</P>
            <?php endif;?>

            <div class="check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
            <div class="btn_box">
                <button type="submit" class="btn4">送信</button>
                <button type="button" class="btn4" onclick="history.back();">戻る</button>
            </div>
        </form>
    </div>
    </body>
</html>