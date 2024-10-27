<?php
session_start();
// 使用するセッションを初期化
$_SESSION['nameError'] = "";
$_SESSION['ageError'] = "";
$_SESSION['genderError'] = "";
$_SESSION['contentError'] = "";

//if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 氏名
    if (empty($_POST['name'])) {
        $_SESSION['nameError'] = 'この項目は必須です。';
    }elseif (mb_strlen($_POST['content']) > 30) {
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
    }elseif (mb_strlen($_POST['content']) > 1000) {
        $_SESSION['contentError'] = '1000文字以内で入力してください。';
    }
//}

 // エラーがあればリダイレクト
 if (!empty($_SESSION['nameError']) || !empty($_SESSION['ageError']) || !empty($_SESSION['genderError']) || !empty($_SESSION['contentError'])) {
    header("Location: ./work.php#main_form"); // フォームページにリダイレクト
    exit;
}

// エラーがなければ次の処理へ
//if (empty($_SESSION['nameError']) && empty($_SESSION['ageError']) && empty($_SESSION['genderError']) && empty($_SESSION['contentError'])) { =>成功時の条件分岐削除
//SESSIONへPOST内容を保存
    $_SESSION['name'] = htmlspecialchars($_POST['name']);
    $_SESSION['age'] = htmlspecialchars($_POST['age']);
    $_SESSION['gender'] = htmlspecialchars($_POST['gender']);
    $_SESSION['content'] = htmlspecialchars($_POST['content']);

    //header("Location: ./confirm.php"); // 成功ページへリダイレクト=>POST意外のアクセスを認めない設計のため変更
    echo '<form id="redirectForm" method="POST" action="confirm.php">';
    echo '<input type="hidden" name="name" value="' . htmlspecialchars($_SESSION['name']) . '">';
    echo '<input type="hidden" name="age" value="' . htmlspecialchars($_SESSION['age']) . '">';
    echo '<input type="hidden" name="gender" value="' . htmlspecialchars($_SESSION['gender']) . '">';
    echo '<input type="hidden" name="content" value="' . htmlspecialchars($_SESSION['content']) . '">';
    echo '</form>';
    echo '<script>document.getElementById("redirectForm").submit();</script>';
    exit;
//} =>成功時の条件分岐削除


?>