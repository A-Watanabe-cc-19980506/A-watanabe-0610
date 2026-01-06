<?php

session_start();

///入力があった場合、一旦セッションに保存
$_SESSION['name'] = $_POST['name'] ?? '';

$age_options = ['20歳未満','20~29歳','30~39歳','40~49歳','50~59歳','60~69歳','70歳以上'];
$_SESSION['age'] = $_POST['age'] ?? '';

$_SESSION['gender'] = $_POST['gender'] ?? '';///空だったら値が入らない

$_SESSION['content'] = $_POST['content'] ?? '';

$errors = [];
// 必須項目の確認
// var_dump("test1");
if(empty($_POST['name'])) {
$errors['name'] = 'この項目は必須です。';
}

if(empty($_POST['age'])) {
$errors['age'] = 'この項目は必須です。';
}
//選択肢に含まれるか確認
elseif (!in_array($age, $age_options)){
$errors['age'] = 'この項目は必須です。';   
}

if(empty($_POST['gender'])) {
$errors['gender'] = 'この項目は必須です。';
}

if(empty($_POST['content'])) {
$errors['content'] = 'この項目は必須です。';
}

///エラーメッセージが存在していたら(確認をする)、入力画面にリダイレクトするコード記述
if(!empty($errors)) {
///エラーメッセージをセッションに入れる
$_SESSION['errors'] = $errors;
$_SESSION['old_input'] = $_POST;  ///入力保持
header('Location:./work.php');
exit();
}

?>
<html>

<head>
<meta charset="utf-8">
<link rel="stylesheet" href="work2.css">
<title>お問い合わせ確認</title>
<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </meta>
</head>
<body>
<div class="inquiry">
        <form id="main_form" method="post" action="complete.php">
        <div class="form_contents">
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お名前</strong>
                </div>
                <div class="form_content">
                    <?php 
                    echo h($_POST['name']); 
                    ?>
                    <input type="hidden" name="name" value="<?php echo $_POST['name']; ?>">
                </div>
            </div>
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">ご年齢</strong>
                </div>
                <div class="form_content">
                    <?php
                    $age_options = [
                        1 => '20歳未満',
                        2 => '20~29歳',
                        3 => '30~39歳',
                        4 => '40~49歳',
                        5 => '50~59歳',
                        6 => '60~69歳',
                        7 => '70歳以上'
                    ];
                    $age_value = isset($_POST['age']) ? (int)$_POST['age'] : 0;
                    echo isset($age_options[$age_value]) ? h($age_options[$age_value]):'';?>
                    <input type="hidden" name="age" value="<?php echo $_POST['age']; ?>">
                </div>
            </div>
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content">
                    <?php
                    $gender_options = [
                        1 => '男性',
                        2 => '女性'
                    ];
                    $gender_value = isset($_POST['gender']) ? (int)$_POST['gender'] : 0;
                    echo isset($gender_options[$gender_value]) ? h($gender_options[$gender_value]):'';?>
                    <input type="hidden" name="gender" value="<?php echo $_POST['gender']; ?>">
                </div>                                          
            </div>
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <?php echo h($_POST['content']); ?>   
                <input type="hidden" name="content" value="<?php echo $_POST['content']; ?>"> 
                </div>
            </div>       
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>    
            <div class="button_div">
                <button class="form_button" type="submit" name="submit" value="送信">送信</button>
                <button class="form_button" type="button" onclick="history.back()">戻る</button>
            </div> 
        </div>
    </form>
</div>
<?php
// エスケープ処理用関数 
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
</body>
</html>