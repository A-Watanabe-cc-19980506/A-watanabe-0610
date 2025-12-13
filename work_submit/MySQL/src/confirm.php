<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

    $username = trim($_POST['username'] ?? '');
    $age      = trim($_POST['age'] ?? '');
    $gender   = trim($_POST['gender'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $request  = trim($_POST['request'] ?? '');
    $display = isset($_POST['display']) ? 1 : 0;

    $_SESSION['username'] = $username;
    $_SESSION['age']      = $age;
    $_SESSION['gender']   = $gender;
    $_SESSION['content']  = $content;
    $_SESSION['request']  = $request;
    $_SESSION['display'] = $display;


$errors = [];

    if (empty($username)) {
        $errors['username'] = 'この項目は必須です。';
    } elseif (mb_strlen($username) > 30) {
    $errors['username'] = 'お名前は30文字以内で入力してください。';
    }

    if (empty($age)) {
        $errors['age'] = 'この項目は必須です。';
    }

    if (empty($gender)) {
        $errors['gender'] = 'この項目は必須です。';
    }

    if(empty($content)) {
        $errors['content'] = 'この項目は必須です。';
    }elseif (mb_strlen($content) > 1000) {
        $errors['content'] = 'お問い合わせ内容は1000文字以内で入力してください。';
    }

    if(!empty($request) && mb_strlen($request)>1000){
        $errors['request'] = 'お問い合わせ内容は1000文字以内で入力してください。';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;

    header('Location: index.php#inquiry-title');
    exit;
    }
    
    $ages = [
        1 => '20歳未満',
        2 => '20～29歳',
        3 => '30～39歳',
        4 => '40～49歳',
        5 => '50～59歳',
        6 => '60～69歳',
        7 => '70～79歳',
    ];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
    <title>お問い合わせ-確認</title>
</head>
<body>
    <div class="inquiry">
        <form class="main-form" action="complete.php" method="post">
            <div class="form-contents">

                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">お名前</strong>
                    </div>
                    <div class="confirm-php-content">
                        <p class="to-text"><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">ご年齢</strong>
                    </div>
                    <div class="confirm-php-content">
                        <p class="to-text"><?php echo htmlspecialchars($ages[$age], ENT_QUOTES, 'UTF-8');?></p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">性別</strong>
                    </div>
                    <div class="confirm-php-content">
                        <p class="to-text"><?php if ($gender == '1') echo '男性'; elseif ($gender == '2') echo '女性'; ?></p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">お問い合わせ内容</strong>
                    </div>
                    <div class="confirm-php-content">
                        <p class="to-text"><?php echo nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8')); ?></p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">ご要望</strong>
                    </div>
                    <div class="form-content">
                        <p class="to-text"><?php echo nl2br(htmlspecialchars($request, ENT_QUOTES, 'UTF-8')); ?></p>
                    </div>
                </div>

            </div>

            <?php if ($display == 1): ?>
              <p class="public-text" style="color: red;">お問い合わせを公開する</p>
            <?php else: ?>
             <p class="private-text" style="color: black;">お問い合わせを公開しない</p>
            <?php endif; ?>

            <p class="confirm-text">上記の内容でお間違いなければ、「送信」ボタンを押してください。</p>

            <div class="button-div">   
                <input class="form-button" type="submit" value="送信">
                <input class="form-button" type="button" onclick="history.back()" value="戻る">
            </div>

        </form>
    </div>

</body>
</html>
