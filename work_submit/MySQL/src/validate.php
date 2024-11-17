<?php
session_start();
// 使用するセッションを初期化
$_SESSION['nameError'] = "";
$_SESSION['ageError'] = "";
$_SESSION['genderError'] = "";
$_SESSION['contentError'] = "";
$_SESSION['requestError'] = "";

// エラーチェックとメッセージの格納
if (empty($_POST['name'])) {
    $_SESSION['nameError'] = 'この項目は必須です。';
}elseif (mb_strlen($_POST['name']) > 30) {
    $_SESSION['nameError'] = '30文字以内で入力してください。';
}
if (empty($_POST['age'])) {
    $_SESSION['ageError'] = 'この項目は必須です。';
}
if (empty($_POST['gender'])) {
    $_SESSION['genderError'] = 'この項目は必須です。';
}
if (empty($_POST['content'])) {
    $_SESSION['contentError'] = 'この項目は必須です。';
} elseif (mb_strlen($_POST['content']) > 1000) {
    $_SESSION['contentError'] = '1000文字以内で入力してください。';
}
if (mb_strlen($_POST['request']) > 1000) {
    $_SESSION['requestError'] = '1000文字以内で入力してください。';
}


// エラーがあればリダイレクト
if (!empty($_SESSION['nameError']) || !empty($_SESSION['ageError']) || !empty($_SESSION['genderError']) || !empty($_SESSION['contentError'])) {
    header("Location: ./work.php#main_form"); // フォームページにリダイレクト
    exit;
}

// エラーがなければ次の処理へ
//SESSIONへPOST内容を保存
$_SESSION['name'] = htmlspecialchars($_POST['name']);
$_SESSION['age'] = htmlspecialchars($_POST['age']);
$_SESSION['gender'] = htmlspecialchars($_POST['gender']);
$_SESSION['content'] = htmlspecialchars($_POST['content']);
$_SESSION['request'] = htmlspecialchars($_POST['request']);

//公開非公開のチェックを保存
$_SESSION['display_flg'] = htmlspecialchars($_POST['display_flg']);

echo '<form id="redirectForm" method="POST" action="confirm.php">';
echo '<input type="hidden" name="name" value="' . htmlspecialchars($_SESSION['name']) . '">';
echo '<input type="hidden" name="age" value="' . htmlspecialchars($_SESSION['age']) . '">';
echo '<input type="hidden" name="gender" value="' . htmlspecialchars($_SESSION['gender']) . '">';
echo '<input type="hidden" name="content" value="' . htmlspecialchars($_SESSION['content']) . '">';
echo '<input type="hidden" name="request" value="' . htmlspecialchars($_SESSION['request']) . '">';
echo '<input type="hidden" name="display_flg" value="' . htmlspecialchars($_SESSION['display_flg']) . '">';
echo '</form>';
echo '<script>document.getElementById("redirectForm").submit();</script>';
exit;
?>
