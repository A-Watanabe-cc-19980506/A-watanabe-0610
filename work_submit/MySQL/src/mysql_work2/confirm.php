<?php
session_start();

function h($str)
{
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

if (empty($_POST["age"])) {
    $error['age'] = "この項目は必須です。";
}

if (empty($_POST["gender"])) {
    $error['gender'] = "この項目は必須です。";
}

if (empty($_POST["content"])) {
    $error['content'] = "この項目は必須です。";
}
if (!empty($_POST["request"]) && mb_strlen($_POST["request"]) > 1000) {
    $error['request'] = "ご要望は1000文字以内で入力してください。";
}

// エラーがあれば入力画面に戻す
if (!empty($error)) {
    $_SESSION['error'] = $error;
    $_SESSION['form'] = $_POST;
    header('Location: work.php#inquiry-link');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お問い合わせ内容-確認</title>
    <link rel="stylesheet" href="work.css">
    <style>
.flex-auto {
  align-items: stretch;
  height: auto;
}

.flex-auto .form-item,
.flex-auto .edit-box {
  height: auto;
}
.flex-auto .edit-box p {
  white-space: pre-wrap;
  word-break: break-word;
  margin: 0;
}
</style>
</head>

<body>
    <div class="inquiry">
        <form id="main-form" action="thanks.php" method="POST">
            <!-- CSRFトークンを次の画面に渡す -->
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']); ?>">

            <div class="form-contents">
                <!-- お名前 -->
                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">お名前</strong>
                    </div>
                    <div class="edit-box">
                        <p><?= h($_POST['name']) ?></p>
                        <input type="hidden" name="name" value="<?= h($_POST['name']) ?>">
                    </div>
                </div>

                <!-- 年齢 -->
                <div class="form-row">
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
                            echo h($ages[$_POST['age']] ?? '');
                            ?>
                        </p>
                        <input type="hidden" name="age" value="<?= h($_POST['age']) ?>">
                    </div>
                </div>

                <!-- 性別 -->
                <div class="form-row">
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
                            echo h($genders[$_POST['gender']] ?? '');
                            ?>
                        </p>
                        <input type="hidden" name="gender" value="<?= h($_POST['gender']) ?>">
                    </div>
                </div>

                <!-- お問い合わせ内容 -->
                <div class="form-row flex-auto">
                    <div class="form-item">
                        <strong class="form-item-text">お問い合わせ内容</strong>
                    </div>
                    <div class="edit-box">
                        <p><?= nl2br(h($_POST['content'])) ?></p>
                        <input type="hidden" name="content" value="<?= h($_POST['content']) ?>">
                    </div>
                </div>
                <!-- ご要望 -->
                <div class="form-row flex-auto">
                    <div class="form-item">
                        <strong class="form-item-text">ご要望</strong>
                    </div>
                    <div class="edit-box">
                        <p><?= nl2br(h($_POST['request'])) ?></p>
                        <input type="hidden" name="request" value="<?= h($_POST['request']) ?>">
                    </div>
                </div>
            </div>
            <!-- 問い合わせ公開の表示 -->
                <div>
                    <?php if ($_POST['display_flg'] == '1'): ?>
                        <p style="font-family: Serif; text-align: center; color: red;">問い合わせを公開</p>
                    <?php else: ?>
                        <p style="font-family: Serif; text-align: center; color: black;">問い合わせを公開しない</p>
                    <?php endif; ?>
                    <input type="hidden" name="display_flg" value="<?= h($_POST['display_flg']) ?>">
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