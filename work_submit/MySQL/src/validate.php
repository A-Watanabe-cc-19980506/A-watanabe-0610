<?php
session_start();
// 使用するセッションを初期化
//$_SESSION['nameError'] = "";
//$_SESSION['ageError'] = "";
//$_SESSION['genderError'] = "";
//$_SESSION['contentError'] = "";
//$_SESSION['requestError'] = "";

//エラーメッセージを格納する配列を定義
$_SESSIOM['errors'] = [];

// エラーチェックとメッセージの格納
if (empty($_POST['name'])) {
    $_SESSION['errors']['nameError'] = 'この項目は必須です。';
}elseif (mb_strlen($_POST['name']) > 30) {
    $_SESSION['errors']['nameError'] = '30文字以内で入力してください。';
}
if (empty($_POST['age'])) {
    $_SESSION['errors']['ageError'] = 'この項目は必須です。';
}
if (empty($_POST['gender'])) {
    $_SESSION['errors']['genderError'] = 'この項目は必須です。';
}
if (empty($_POST['content'])) {
    $_SESSION['errors']['contentError'] = 'この項目は必須です。';
} elseif (mb_strlen($_POST['content']) > 1000) {
    $_SESSION['errors']['contentError'] = '1000文字以内で入力してください。';
}
if (mb_strlen($_POST['request']) > 1000) {
    $_SESSION['errors']['requestError'] = '1000文字以内で入力してください。';
}


// エラーがあればリダイレクト
if (!empty($_SESSION['errors'])) {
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
echo '</form>';
echo '<script>document.getElementById("redirectForm").submit();</script>';
exit;
?>
