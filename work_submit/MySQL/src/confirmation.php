<?php
// セッション開始
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#select_3');
    exit;
}

// CSRFトークンチェック
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
) {
    header('Location: index.php#select_3');
    exit;
}

// POSTデータの取得
$name    = trim($_POST['name'] ?? '');
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender'] ?? '';
$contact = trim($_POST['contact'] ?? '');

// 追加：ご要望（任意）＆公開フラグ
$request = trim($_POST['request'] ?? '');
$display_flg = (isset($_POST['display_flg']) && $_POST['display_flg'] === '1') ? '1' : '0';

// 年齢の表示　バリデーション用配列
$age_list = [
    1 => "20歳未満",
    2 => "20~29歳",
    3 => "30~39歳",
    4 => "40~49歳",
    5 => "50~59歳",
    6 => "60~69歳",
    7 => "70歳以上",
];

// エラー配列
$errors = [];

// バリデーション ------------------------------

// お名前　必須＋文字数
if ($name === '') {
    $errors['name'] = 'お名前を入力してください。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = 'お名前は30文字以内で入力してください。';
}

// 年齢　必須＋想定している value 以外はエラー
if ($age === '') {
    $errors['age'] = '年齢を選択してください。';
} elseif (!array_key_exists($age, $age_list)) {
    $errors['age'] = '年齢を正しく選択してください。';
}

// 性別　必須＋1か2以外はエラー
if ($gender === '') {
    $errors['gender'] = '性別を選択してください。';
} elseif (!in_array($gender, ['1', '2'], true)) {
    $errors['gender'] = '性別を正しく選択してください。';
}

// お問い合わせ内容　必須＋文字数
if ($contact === '') {
    $errors['contact'] = 'お問い合わせ内容を入力してください。';
} elseif (mb_strlen($contact) > 1000) {
    $errors['contact'] = 'お問い合わせ内容は1000文字以内で入力してください。';
}

// 追加：ご要望　任意だが1000文字以内
if ($request !== '' && mb_strlen($request) > 1000) {
    $errors['request'] = 'ご要望は1000文字以内で入力してください。';
}

// -----------------------------------------------

// エラーがあったらフォームに戻す
if (!empty($errors)) {
    $_SESSION['flash']    = $errors;
    $_SESSION['original'] = $_POST;
    header('Location: index.php#select_3');
    exit;
}

// エラーがなかった場合　入力値を保持しておく（戻るボタン用）
$_SESSION['original'] = $_POST;

// 追加：DB保存用にまとめてセッションに退避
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
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div class="inquiry_section">
        <div id="main_form">
            <div class="form_body">
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>お名前</strong>
                    </div>
                    <div class="form_input_area">
                        <p><?= h($name) ?></p>
                    </div>
                </div>
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>ご年齢</strong>
                    </div>
                    <div class="form_input_area">
                        <p><?= h($age_list[$age]) ?></p>
                    </div>
                </div>
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>性別</strong>
                    </div>
                    <div class="form_input_area">
                        <p><?= ($gender === "1") ? "男性" : "女性" ?></p>
                    </div>
                </div>
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>お問い合わせ内容</strong>
                    </div>
                    <div class="form_input_area">
                        <p><?= nl2br(h($contact)) ?></p>
                    </div>
                </div>
                <!-- 追加：ご要望 -->
                <div class="form_row_block">
                    <div class="form_label_area">
                        <strong>ご要望</strong>
                    </div>
                    <div class="form_input_area">
                        <p>
                            <?php if ($request === ''): ?>
                                （未入力）
                            <?php else: ?>
                                <?= nl2br(h($request)) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="display_outside">
                <?php if ($display_flg === '1'): ?>
                    <p class="display_confirm red">問い合わせ内容を公開する</p>
                <?php else: ?>
                    <p class="display_confirm">問い合わせ内容を公開しない</p>
                <?php endif; ?>
            </div>
            <p class="form_confirmation">
                上記の内容でお間違いなければ、送信ボタンを押してください。
            </p>
            <div class="form_submit_area">
                <form action="completion.php" method="POST" style="display:inline;">
                    <input class="form_submit_button" type="submit" value="送信">
                </form>
                <form action="index.php#select_3" method="POST" style="display:inline;">
                    <input class="form_submit_button" type="submit" value="戻る">
                </form>
            </div>
        </div>
    </div>
    <script src="work.js"></script>
</body>

</html>