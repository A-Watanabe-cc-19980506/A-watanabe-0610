<?php
// セッション開始
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php#inquiry_link');
    exit;
}

// CSRFトークンチェック
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
) {
    header('Location: form.php#inquiry_link');
    exit;
}
$_SESSION['from_confirm'] = true;

// POSTデータの取得
$name        = trim($_POST['name'] ?? '');
$age         = $_POST['age'] ?? '';
$gender      = $_POST['gender'] ?? '';
$contact     = trim($_POST['contact'] ?? '');
$request     = trim($_POST['request'] ?? '');
$display_flg = (isset($_POST['display_flg']) && $_POST['display_flg'] === '1') ? '1' : '0';

// 年齢表示用配列
$age_list = [
    '1' => '20歳未満',
    '2' => '20~29歳',
    '3' => '30~39歳',
    '4' => '40~49歳',
    '5' => '50~59歳',
    '6' => '60~69歳',
    '7' => '70歳以上',
];

// エラー配列
$errors = [];

// バリデーション
if ($name === '') {
    $errors['name'] = 'お名前を入力してください。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = 'お名前は30文字以内で入力してください。';
}

if ($age === '') {
    $errors['age'] = '年齢を選択してください。';
} elseif (!array_key_exists($age, $age_list)) {
    $errors['age'] = '年齢を正しく選択してください。';
}

if ($gender === '') {
    $errors['gender'] = '性別を選択してください。';
} elseif (!in_array($gender, ['1', '2'], true)) {
    $errors['gender'] = '性別を正しく選択してください。';
}

if ($contact === '') {
    $errors['contact'] = 'お問い合わせ内容を入力してください。';
} elseif (mb_strlen($contact) > 1000) {
    $errors['contact'] = 'お問い合わせ内容は1000文字以内で入力してください。';
}

if ($request !== '' && mb_strlen($request) > 1000) {
    $errors['request'] = 'ご要望は1000文字以内で入力してください。';
}

// エラーがあったら戻す
if (!empty($errors)) {
    $_SESSION['flash']    = $errors;
    $_SESSION['original'] = $_POST;
    header('Location: form.php#inquiry_link');
    exit;
}

// 入力値保持
$_SESSION['original'] = $_POST;
$_SESSION['contact_data'] = [
    'name'        => $name,
    'age'         => $age,
    'gender'      => $gender,
    'contact'     => $contact,
    'request'     => $request,
    'display_flg' => $display_flg,
];

// XSS対策
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>お問い合わせ内容の確認</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div id="main">
        <div class="inquiry">
            <div id="main_form" class="form_contents">

                <div class="form_row">
                    <div class="form_item"><strong>お名前</strong></div>
                    <div class="form_content">
                        <p><?= h($name) ?></p>
                    </div>
                </div>

                <div class="form_row">
                    <div class="form_item"><strong>ご年齢</strong></div>
                    <div class="form_content">
                        <p><?= h($age_list[$age]) ?></p>
                    </div>
                </div>

                <div class="form_row">
                    <div class="form_item"><strong>性別</strong></div>
                    <div class="form_content">
                        <p><?= ($gender === '1') ? '男性' : '女性' ?></p>
                    </div>
                </div>

                <div class="form_row">
                    <div class="form_item"><strong>お問い合わせ内容</strong></div>
                    <div class="form_content">
                        <p><?= nl2br(h($contact)) ?></p>
                    </div>
                </div>

                <div class="form_row">
                    <div class="form_item"><strong>ご要望</strong></div>
                    <div class="form_content">
                        <p>
                            <?php if ($request === ''): ?>
                                （未入力）
                            <?php else: ?>
                                <?= nl2br(h($request)) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <?php if ($display_flg === '1'): ?>
                    <p class="display_confirm red">
                        問い合わせを公開する
                    </p>
                <?php else: ?>
                    <p class="display_confirm">
                        問い合わせを公開しない
                    </p>
                <?php endif; ?>

                <p class="to_complete">
                    上記の内容でお間違いなければ、送信ボタンを押してください。
                </p>

                <div class="button_div">
                    <form action="complete.php" method="POST" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
                        <input type="submit" value="送信">
                    </form>

                    <form action="form.php#inquiry_link" method="POST" style="display:inline;">
                        <input type="submit" value="戻る">
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="work.js"></script>
</body>

</html>