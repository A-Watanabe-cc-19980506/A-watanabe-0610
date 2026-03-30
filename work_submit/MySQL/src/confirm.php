<?php
session_start();

$_SESSION['contact_completed'] = true;

$request = $_POST['request'] ?? '';
$display_flg = $_POST['display_flg'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name    = $_POST['name'] ?? '';
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';

/* お名前 */
if($name === ''){
    $errors['name'] = "お名前は必須です";
}elseif(mb_strlen($name) > 30){
    $errors['name'] = "名前は30文字以内で入力してください";
}

/* ご年齢 */
if($age === ''){
    $errors['age'] = "ご年齢は必須です";
}

/* 性別 */
if($gender === ''){
    $errors['gender'] = "性別は必須です";
}

/* お問い合わせ内容 */
if(trim($content) === ''){
    $errors['content'] = "お問い合わせ内容は必須です";
}elseif(mb_strlen($content) > 1000){
    $errors['content'] = "お問い合わせ内容は1000文字以内で入力してください";
}

/* ご要望 */
if(mb_strlen($request) > 1000){
    $errors['request'] = "ご要望は1000文字以内で入力してください";
}

if($errors){
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;

    header("Location: index.php#contact_section");
    exit;
}

function h($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$ages = [
    1 => '10代以下',
    2 => '20代',
    3 => '30代',
    4 => '40代',
    5 => '50代',
    6 => '60代以上'
];

$genders = [
    1 => '男性',
    2 => '女性'
];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面 | 株式会社LWF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <main>
        <section id="contact_section" class="section-block">
            
            <div class="contact-form">
                <div class="form-box">
                    
                    <div class="form-group">
                        <label>お名前</label>
                        <div class="input-area">
                            <p><?= h($name) ?></p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>ご年齢</label>
                        <div class="input-area">
                            <p><?= $ages[$age] ?? '未選択' ?></p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>性別</label>
                        <div class="input-area">
                            <p><?= $genders[$gender] ?? '未選択' ?></p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>お問い合わせ内容</label>
                        <div class="input-area">
                            <p><?= nl2br(h($content)) ?></p>
                        </div>
                    </div>

                    <div class="form-group">
                    <label>ご要望</label>
                    <div class="input-area">
                        <p><?= nl2br(h($request)) ?></p>
                    </div>
                </div>
                </div>

                <!-- 確認画面の公開フラグ -->
                <div class="publish-display">
                    <p class="<?= $display_flg ? 'active' : '' ?>">
                        <?= $display_flg ? '問い合わせを公開する' : '問い合わせを公開しない' ?>
                    </p>
                </div>
                
                <p class="confirm-message">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

                <div class="submit-area" style="display: flex; justify-content: center; gap: 20px;">
                    <form action="complete.php" method="post">
                            <input type="hidden" name="name" value="<?= h($name) ?>">
                            <input type="hidden" name="age" value="<?= h($age) ?>">
                            <input type="hidden" name="gender" value="<?= h($gender) ?>">
                            <input type="hidden" name="content" value="<?= h($content) ?>">
                            <input type="hidden" name="request" value="<?= h($request) ?>">
                            <input type="hidden" name="display_flg" value="<?= h($display_flg) ?>">  
                    <input type="submit" value="送信">
                    </form>

                    <form action="index.php" method="post">
                                <input type="hidden" name="name" value="<?= h($name) ?>">
                                <input type="hidden" name="age" value="<?= h($age) ?>">
                                <input type="hidden" name="gender" value="<?= h($gender) ?>">
                                <input type="hidden" name="content" value="<?= h($content) ?>">
                                <input type="hidden" name="request" value="<?= h($request) ?>">
                                <input type="hidden" name="display_flg" value="<?= h($display_flg) ?>">
                        <input type="submit" value="戻る">
                    </form>
                </div>
            </div>
        </section>
    </main>
  </body>
</html>