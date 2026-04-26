<?php
session_start();
// POSTが空じゃないときにSESSIONの保存
if (!empty($_POST)) {
    $_SESSION['input'] = $_POST;
}
// セッションから入力値とエラーの取得
$input = $_SESSION['input'] ?? [];
$errors = $_SESSION['errors'] ?? [];
$token = $_SESSION['csrf_token'];
// データの受け取り
$name    = $_POST['name'] ?? '';
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender']  ?? '';
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';
$flg = $_POST['display_flg'] ??'';
// 年齢リスト
$ages = [
    0 => "選択してください",
    1 => "20歳未満",
    2 => "20～29歳",
    3 => "30～39歳",
    4 => "40～49歳",
    5 => "50～59歳",
    6 => "60～69歳",
    7 => "70歳以上",
];
// 年齢のキー表示用
$age_id = $_POST['age'] ?? '';
// リクエストがPOSTメソッド以外の時は最初の画面にリダイレクト
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: work.php');
    exit;
}
// トークンが違うとリダイレクト
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '')) {
    header('Location: work.php');
    exit;
}
// 空白を改行にして出力
$origin_text = nl2br(htmlspecialchars($_POST['content']));
$origin_text_request = nl2br(htmlspecialchars($_POST['request']));
// バリテーション
$errors = [];
//　名前
if (trim($name) === '') {
    $errors['name'] = "この項目は必須です。";
}elseif (mb_strlen($name) > 30) {
    $errors['name'] = "30文字以内で入力してください。";
}
// 年齢
$allowedAges = [1,2,3,4,5,6,7];
if (!in_array((int)$age, $allowedAges, true)) {
    $errors["age"] = "年齢を選択してください。";
}

// 性別
if ($gender === '') {
    $errors['gender'] = "どちらか一つを選択してください。";
}

// お問い合わせ内容
if (trim($content) === '') {
    $errors['content'] = "この項目は必須です。";
}elseif (mb_strlen($content) > 1000 ) {
    $errors["content"] = "1000文字以内で入力してください。";
}
//　ご要望
if (mb_strlen($request) > 1000 ) {
    $errors['request'] = "1000文字以内で入力してください。";
}
// エラーの数
if (count($errors) > 0) {
    $_SESSION['errors'] = $errors;
    $_SESSION['input'] = $_POST;
    // リダイレクト
    header("Location: work.php#3_link");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="/php/confirm.css">
</head>
<body>
    <div class="inquiry">
        <form class="main_form" action="complete.php" method="POST">
            <div>
                <!-- 名前 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <p name="content" style="white-space: normal">
                            <?php echo htmlspecialchars($_POST['name']) ?>
                        </p>
                    </div>
                </div>
                <!-- 年齢 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <p>
                        <?php echo htmlspecialchars($ages[$_POST['age']]) ?>
                        </p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <p>
                        <?php $genderValue = $_SESSION['input']['gender'] ?? '';
                        if ($genderValue === '0') {
                            echo '男性';
                        }elseif ($genderValue === '1') {
                            echo '女性';
                        }
                        ?>
                        </p>
                    </div>
                </div>
                <!-- お問い合わせ内容 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <p>
                            <?php echo $origin_text ?>
                        </p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご要望</strong>
                    </div>
                    <div class="form_content">
                        <p>
                            <?php echo $origin_text_request ?>
                        </p>
                    </div>
                </div>
            </div>
            <div>
                <?php
                if ($flg === '0') {
                    echo '<p class="public_off_text">問い合わせを公開しない<p>';
                }elseif ($flg === '1') {
                    echo '<p class="public_on_text">問い合わせを公開する<p>';
                }
                ?>
            </div>
            <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" name="confirm" type="submit" value="送信">
                <input class="form_button" name="back" type="submit" value="戻る">
            </div>
            <input type="hidden" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            <input type="hidden" name="age" value="<?= htmlspecialchars($age_id) ?>">
            <input type="hidden" name="gender" value="<?= htmlspecialchars($_POST['gender'] ?? '') ?>">
            <input type="hidden" name="content" value="<?= htmlspecialchars($_POST['content'] ?? '') ?>">
            <input type="hidden" name="display_flg" value="<?= htmlspecialchars($_POST['display_flg'] ?? '') ?>">
            <input type="hidden" name="request" value="<?= htmlspecialchars($_POST['request'] ?? '') ?>">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        </form>
    </div>
</body>