<?php
session_start();
function convertHtml($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
// POST以外のアクセスなら戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php#inquiry-link');
    exit();
}
$error = [];
// CSRFトークンのチェック
if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('不正なアクセスです');
}
// 各項目のバリデーション
if (empty($_POST["name"])) {
    $error['name'] = "この項目は必須です。";
}
elseif (mb_strlen($_POST["name"]) > 30) {
    $error['name'] = "30文字以内で入力してください。";
}
if (empty($_POST["age"])) {
    $error['age'] = "この項目は必須です。";
}
if (empty($_POST["gender"])) {
    $error['gender'] = "この項目は必須です。";
}
if (empty($_POST["content"])) {
    $error['content'] = "この項目は必須です。";
}
elseif (mb_strlen($_POST["content"]) > 1000) {
    $error['content'] = "1000文字以内で入力してください。";
}
// エラーがあれば入力画面に戻す
if (!empty($error)) {
    $_SESSION['error'] = $error;
    $_SESSION['form'] = $_POST;
    header('Location: work.php#inquiry-link');
    exit();
}
$_SESSION['validated_form'] = [
    'name'    => $_POST['name'],
    'age'     => $_POST['age'],
    'gender'  => $_POST['gender'],
    'content' => $_POST['content'],
];
$form_data = $_POST; 

?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ内容-確認</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <div class="inquiry">
            <form id="main-form" action="thanks.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= convertHtml($_SESSION['csrf_token']); ?>">
                <div class="form-contents">
                    <div class="form-row-2">
                        <div class="form-item">
                            <strong class="form-item-text">お名前</strong>
                        </div>
                        <div class="edit-box">
                            <p><?= convertHtml($form_data['name']) ?></p>
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-item">
                            <strong class="form-item-text">ご年齢</strong>
                        </div>
                        <div class="edit-box">
                            <p>
                                <?php
                                $ages = [
                                    "1" => "20歳未満",
                                    "2" => "20〜29歳",
                                    "3" => "30〜39歳",
                                    "4" => "40〜49歳",
                                    "5" => "50〜59歳",
                                    "6" => "60〜69歳",
                                    "7" => "70歳以上",
                                ];
                                echo convertHtml($ages[$form_data['age']] ?? '');
                                ?>
                            </p>
                            </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-item">
                            <strong class="form-item-text">性別</strong>
                        </div>
                        <div class="edit-box">
                            <p>
                                <?php
                                $genders = [
                                    "1" => "男性",
                                    "2" => "女性"
                                ];
                                echo convertHtml($genders[$form_data['gender']] ?? '');
                                ?>
                            </p>
                            </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-item">
                            <strong class="form-item-text">お問い合わせ内容</strong>
                        </div>
                        <div class="edit-box">
                            <p><?= nl2br(convertHtml($form_data['content'])) ?></p>
                            </div>
                    </div>
                </div>
                <p class="confirm-message">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button-div">
                    <input class="form-button" type="submit" value="送信">
                    <button class="form-button" type="button" onclick="history.back();">戻る</button>
                </div>
            </form>
        </div>
    </body>
</html>