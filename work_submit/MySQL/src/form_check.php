<?php
session_start();
// バリデーション
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./work.php');
    exit();
}

// POSTリクエストの場合、ここから処理を続ける
$errors = [];

if (empty($_POST['name'])) {
    // 名前のバリデーション
    $errors['name'] = 'この項目は必須です。';
} else if (mb_strlen($_POST['name']) > 30) {
    $errors['name'] = 'お名前は30文字以内で入力してください。';
}
if ($_POST['age'] === '') {
    // 年齢のバリデーション
    $errors['age'] = 'この項目は必須です。';
}
if (empty($_POST['gender'])) {
    // 性別のバリデーション
    $errors['gender'] = 'この項目は必須です。';
}
if (empty($_POST['contact'])) {
    // 問い合わせ内容のバリデーション
    $errors['contact'] = 'この項目は必須です。';
} else if (mb_strlen($_POST['contact']) > 1000) {
    $errors['contact'] = '1000文字以内で入力してください。';
}
// ご要望のバリデーション
if (isset($_POST['request']) && mb_strlen($_POST['request']) > 1000) {
    $errors['request'] = '1000文字以内で入力してください。';
}
if (count($errors) > 0) {
    // エラーがあれば入力画面の「お問い合わせ」にリダイレクト
    $_SESSION['errors'] = $errors;
    header('Location: ./work.php#section3');
    exit();
}

// バリデーション成功時にセッションデータをクリア
if (count($errors) === 0) {
    unset($_SESSION['name']);
    unset($_SESSION['age']);
    unset($_SESSION['gender']);
    unset($_SESSION['contact']);
    unset($_SESSION['request']);
    unset($_SESSION['open']);
}

// エラーがない場合、ここから処理を続ける

$_SESSION['name'] = $_POST['name'];
$_SESSION['age'] = $_POST['age'];
$_SESSION['gender'] = $_POST['gender'];
$_SESSION['contact'] = $_POST['contact'];
$_SESSION['open'] = $_POST['open'];
$_SESSION['request'] = $_POST['request'];

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <link rel="stylesheet" href="./form_check.css">
    <title>確認画面</title>
</head>

<body>
    <!--果物のある生活-->
    <main>
        <!--お問い合わせフォーム-->
        <div class="form_box">
            <div id="form_contents">
                <div class="table_line">
                    <div class="form_info">
                        <div class="form_title"><strong>お名前</strong></div>
                    </div>
                    <div class="form_entry">
                        <?php
                        // 名前の表示
                        echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
                        ?>
                    </div>
                </div>
                <div class="table_line">
                    <div class="form_info">
                        <div class="form_title"><strong>ご年齢</strong></div>
                    </div>
                    <div class="form_entry">
                        <?php
                        // 年齢の表示
                        $ageOption = [
                            0 => '20歳未満',
                            1 => '20~29歳',
                            2 => '30~39歳',
                            3 => '40~49歳',
                            4 => '50~59歳',
                            5 => '60~69歳',
                            6 => '70歳以上'
                        ];
                        echo $ageOption[$_SESSION['age']];
                        ?>
                    </div>
                </div>
                <div class="table_line">
                    <div class="form_info">
                        <div class="form_title"><strong>性別</strong></div>
                    </div>
                    <div class="form_entry">
                        <?php
                        // 性別の表示
                        if ($_SESSION['gender'] === '1') {
                            echo '男性';
                        } else {
                            echo '女性';
                        }
                        ?>
                    </div>
                </div>
                <div class="table_line table_underline">
                    <div class="form_info">
                        <div class="form_title"><strong>お問い合わせ内容</strong></div>
                    </div>
                    <div class="form_entry long_form">
                        <?php
                        // 問い合わせ内容の表示
                        echo htmlspecialchars($_SESSION['contact'], ENT_QUOTES, 'UTF-8');
                        ?>
                    </div>
                </div>
                <div class="table_line table_underline">
                    <div class="form_info">
                        <div class="form_title"><strong>ご要望</strong></div>
                    </div>
                    <div class="form_entry long_form">
                        <?php
                        // ご要望内容の表示
                        echo htmlspecialchars($_SESSION['request'], ENT_QUOTES, 'UTF-8');
                        ?>
                    </div>
                </div>
                <!-- 問い合わせ内容の公開有無の結果 -->
                <div class="form_message">
                    <?php if (isset($_SESSION['open']) && $_SESSION['open'] === '1'): ?>
                        <span class="open_message">問い合わせを公開する</span>
                    <?php else: ?>
                        <span class="private_message">問い合わせを公開しない</span>
                    <?php endif; ?>
                </div>
                <p class="guide_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            </div>
            <div class="send_button">
                <!-- 送信ボタン -->
                <form action="finish.php" method="post">
                    <input class="form_sendbutton" type="submit" value="送信">
                </form>
                <!-- 戻るボタン -->
                <input class="form_sendbutton" type="button" onclick="history.back()" value="戻る">
                </form>
            </div>
        </div>
    </main>
</body>

</html>