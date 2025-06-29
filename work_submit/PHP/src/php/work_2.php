<?php
// セッションの開始
session_start();

//GETアクセス回避
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}



// フォームデータをセッションに保存
$_SESSION['form_data']['name'] = $_POST['name'] ?? '';
$_SESSION['form_data']['age'] = $_POST['age'] ?? '';
$_SESSION['form_data']['gender'] = $_POST['gender'] ?? '';
$_SESSION['form_data']['content'] = $_POST['content'] ?? '';


if ($nameErr === '') {
    // セッションに保存→確認画面へ
    $_SESSION['form_data']['name'] = $name;
    $_SESSION['form_data']['age'] = $age;
    $_SESSION['form_data']['gender'] = $gender;
    $_SESSION['form_data']['content'] = $content;
    header('Location: work_2.php');
    exit;
}

if (!empty($errors)) {
    // エラーと入力値をセッションに保存
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['content' => $content];
    exit;
}


// 送信ボタンが押されたかをPOSTで確認
if (isset($_POST['submit'])) {
    // バリデーションOKならセッションにステータスなどをセット
    $_SESSION['step'] = 3;
    header('Location: work_3.php');
    exit;
}

if (empty($_SESSION['form_data'])) {
    header('Location: work.php');
    exit;
}
$data = $_SESSION['form_data'];
unset($_SESSION['form_data']);

// POST送信かつ入力ページからの遷移かチェック
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['form_data'])) {
    header('Location: work1.php');
    exit;
}

// POST,セッションデータ取得
$form = $_SESSION['form_data'];
$name = trim($_POST['name'] ?? $form['name'] ?? '');
$age = $_POST['age'] ?? $form['age'] ?? '';
$gender = $_POST['gender'] ?? $form['gender'] ?? '';
$content = trim($_POST['content'] ?? $form['content'] ?? '');

// 名前
if ($name === '') {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name, 'UTF-8') > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

// 年齢
$age_labels = ['1' => '20歳未満', '2' => '20～29歳', '3' => '30～39歳', '4' => '40～49歳', '5' => '50～59歳', '6' => '60～69歳', '7' => '70～79歳'];
if ($age === '') {
    $errors['age'] = 'この項目は必須です。';
} elseif (!isset($age_labels[$age])) {
    $errors['age'] = '値が不正です。';
}

// 性別

$gender_labels = ['1' => '男性', '2' => '女性'];
if ($gender === '') {
    $errors['gender'] = 'この項目は必須です。';
} elseif (!isset($gender_labels[$gender])) {
    $errors['gender'] = '値が不正です。';
}


// 問い合わせ
if ($content === '') {
    $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content, 'UTF-8') > 100) {
    $errors['content'] = '100文字以内で入力してください。';
}


// エラーがない場合のみ次の画面へ
if (empty($errors)) {
    $_SESSION['form_data'] = compact('name', 'age', 'gender', 'content');
    $_SESSION['step'] = 3;
    header('Location: work3.php');
    exit;
}
?>


<html>

<head>
    <meta charset='utf-8'>
    <title>問い合わせー確認</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' href="work_2.css" type="text/css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="inquiry">



        <!-- 名前 -->
        <form method="POST" action="work_3.php">
            <div class="from_box">

                <div class="from_item">
                    <strong class="item_name">お名前</strong>
                </div>
                <div class="from_content">
                    <p class="long_text"><?php echo htmlspecialchars($name ?? 'name', ENT_QUOTES); ?></p>
                </div>





                <!-- 年齢 -->


                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">年齢</strong>
                    </div>
                    <div class="from_content">

                        <p class="long_text"><?= htmlspecialchars($age_label, ENT_QUOTES) ?></p>
                        <?php if ($ageErr): ?>
                            <p class="error"><?= htmlspecialchars($ageErr, ENT_QUOTES) ?></p>
                        <?php endif; ?>
                    </div>
                </div>


                <!-- 性別 -->

                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">性別</strong>
                    </div>
                    <div class="from_content">
                        <p class="long_text"><?= htmlspecialchars($gender_label, ENT_QUOTES) ?></p>
                        <?php if ($ageErr): ?>
                            <p class="error"><?= htmlspecialchars($ageErr, ENT_QUOTES) ?></p>
                        <?php endif; ?>
                    </div>
                </div>



                <!-- お問い合わせ内容 -->

                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">お問い合わせ内容</strong>
                    </div>
                    <div class="from_content">
                        <p class="long_text"><?php echo htmlspecialchars($content ?? '', ENT_QUOTES); ?></p>
                    </div>
                </div>
            </div>
        </form>
        <p class="to_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <!-- ボタン -->
        <div class="button_div">
            <button type="submit" name="submit">送信</button>
            <button type="button" onclick="history.back()">戻る</button>
        </div>
    </div>
</body>

</html>