<?php
    session_start();
    
    if ($_SERVER['REQUEST_METHOD'] !=='POST'){
        header('Location:work.php');
        exit();
    }

    function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }

    $name = trim($_POST["name"]);
    $content = trim($_POST["content"]);
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $request = trim($_POST["request"]);
    $display_flg = $_POST['display_flg'] ?? '0';
    $rules = [
        'name' => "この項目は必須です。",
        'nameLenght' => "30文字以内で入力してください。",
        'age' => "この項目は必須です。",
        'gender' => "性別を選択してください。",
        'content' => "この項目は必須です。",
        'contentLenght' => "1000文字以内で入力してください。",
        'requestLenght' => "1000文字以内で入力してください。"
    ];
    $maxLenght= 30;
    $maxLenghtContent = 1000;
    $maxLenghtRequest = 1000;

    $errors = [];

    if ($name === '') {
        $errors['name'] = $rules['name'];
    } elseif (mb_strlen($name) > $maxLenght) {
        $errors['name'] = $rules['nameLenght'];
    }

    if (empty($age)) {
        $errors['age'] = $rules['age'];
    }

    if (empty($gender)) {
        $errors['gender'] = $rules['gender'];
    }

    if ($content === '') {
        $errors['content'] = $rules['content'];
    } elseif (mb_strlen($content) > $maxLenghtContent) {
        $errors['content'] = $rules['contentLenght'];
    }

    if (mb_strlen($request) > $maxLenghtRequest){
        $errors['request']= $rules['requestLenght'];
}

    if(!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: work.php");
        exit();
    };

    $_SESSION['form'] = [
        'name' => $name,
        'age' => $age,
        'gender' => $gender,
        'content' => $content,
        'request' => $request,
        'display_flg' => $display_flg 
        ];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <table class="table">
        <tr>
            <th class=left>お名前</th>
            <?php $form = $_SESSION['form']; ?>
            <td class=formsize><?php echo h($form['name']); ?></td>
        </tr>
        <tr>
            <th class=left>ご年齢</th>
            <td class=formsize><?php
            $ages = [
                1 => "20歳未満",
                2 => "20~29歳",
                3 => "30~39歳",
                4 => "40~49歳",
                5 => "50~59歳",
                6 => "60~69歳",
                7 => "70歳以上"
            ];
            $ageValue = $form['age'];
            $ageLabel = $ages[$ageValue];
            echo "$ageLabel";
            ?></td>
        </tr>
        <tr>
            <th class=left>性別</th> 
            <td class=formsize>
            <?php 
            $genderValue = $form['gender'];
            
            if ($genderValue === "1") {
                $genderLabel = "男性";
            }elseif ($genderValue === "2") {
                $genderLabel = "女性";
            }
            echo "$genderLabel";
            ?></td>
        </tr>
        <tr>
            <th class=left>お問い合わせ内容</th>
            <td class=formsize><?php echo nl2br(h($form['content'])); ?></td>
        </tr>

        <tr>
            <th class=left>ご要望</th>
            <td class=formsize><?php echo nl2br(h($form['request'])); ?></td>
        </tr>
        
    </table>

        <div class="display_result">
            <?php if ($display_flg == '1'): ?>
                <p class="display_yes">問い合わせを公開する</p>
            <?php else: ?>
                <p class="display_no">問い合わせを公開しない</p>
            <?php endif; ?>
        </div>

    <p class=tocontinue>上記の内容でお間違いなければ、送信ボタンを押してください。</p>

    <div class=button_area>
    <form action="complete.php" method="post">
        <input type="submit" value="送信" class="form_button">
    </form>
    <form action="work.php#inquiry_link" method="get">
        <input type="submit" value="戻る" class="form_button">
    </form>
    </div>
</body>
</html>