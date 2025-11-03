<?php
session_start();
$token = bin2hex(random_bytes(32));
$_SESSION['token'] = $token;
// セッションからエラーと入力値を取得
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// 確認画面の戻るボタンなら入力データ保持だけ
if (isset($_GET['back'])) {
    if (isset($_SESSION['form'])) {
        $old = $_SESSION['form'];
    }
    $errors = []; // 戻るボタンではエラー表示しない
}

// セッションから old と errors を取得
$old = $_SESSION['old'] ?? ['name' => '', 'age' => '', 'gender' => '', 'content' => ''];
$errors = $_SESSION['errors'] ?? [];

// 値取得関数
function old($key, $old)
{
    return htmlspecialchars($old[$key] ?? '');
}

// エラー表示関数
function error($key, $errors)
{
    return isset($errors[$key]) ? '<p class="error_msg">' . $errors[$key] . '</p>' : '';
}

// 年齢リスト
$ageList = [
    "under20" => "20歳未満",
    "20-29" => "20〜29歳",
    "30-39" => "30〜39歳",
    "40-49" => "40〜49歳",
    "50-59" => "50〜59歳",
    "60-69" => "60〜69歳",
    "70-79" => "70〜79歳",
    "80over" => "80歳以上",
];

// フォーム値
$name = old('name', $old);
$age = old('age', $old);
$gender = old('gender', $old);
$content = old('content', $old);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="work.css">
    <title>株式会社LWF</title>
</head>

<body>
    <!--お問い合わせハリボテ-->
    <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
    <div class="inquiry">
        <!--入力画面-->
        <form id="main_form" action="confirm.php" method="POST">
            <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">
            <div class="form_contents">
                <!--名前-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <input class="form_input" type="text" name="name"
                            value="<?php echo htmlspecialchars($old['name']); ?>" maxlength="30" autofocus>
                        <?php if (isset($errors['name']))
                            echo $errors['name']; ?>
                    </div>
                </div>
                <!--年齢-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <select class="form_select" type="select" name="age">
                            <?php foreach ($ageList as $key => $label): ?>
                                <option value="<?php echo $key; ?>" <?php if ($old['age'] === $key)
                                       echo 'selected'; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['age']))
                            echo $errors['age']; ?>
                    </div>
                </div>
                <!--性別-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <div>
                            <label><input type="radio" name="gender" value="male" <?php if ($old['gender'] === 'male')
                                echo 'checked'; ?>>男性</label>
                        </div>
                        <div>
                            <label><input type="radio" name="gender" value="female" <?php if ($old['gender'] === 'female')
                                echo 'checked'; ?>>女性</label>
                        </div>
                        <?php if (isset($errors['gender']))
                            echo $errors['gender']; ?>
                    </div>
                </div>
                <!--問い合わせ-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <textarea class="form_textarea" maxlength="1000"
                            name="content"><?php echo htmlspecialchars($old['content']); ?></textarea>
                        <?php if (isset($errors['content']))
                            echo $errors['content']; ?>
                    </div>
                </div>
            </div>
            <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" value="送信">
            </div>
        </form>
        <footer>
            <p class="footer_text">2022 ©Carecon</p>
        </footer>
    </div>
    </div>
    <script src="work.js"></script>
</body>

</html>