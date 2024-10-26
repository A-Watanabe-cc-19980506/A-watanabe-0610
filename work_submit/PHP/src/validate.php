<?php
session_start();
// 使用するセッションを初期化
$_SESSION['nameerror'] = "";
$_SESSION['ageerror'] = "";
$_SESSION['gendererror'] = "";
$_SESSION['contenterror'] = "";

//if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 氏名
    if (empty($_POST['name'])) {
        $_SESSION['nameerror'] = 'この項目は必須です。';
    }elseif (mb_strlen($_POST['content']) > 30) {
        $_SESSION['nameerror'] = '30文字以内で入力してください。';
    }
    if (empty($_POST['age'])) {
        $_SESSION['ageerror'] = 'この項目は必須です。';
    }
    if (empty($_POST['gender'])) {
        $_SESSION['gendererror'] = 'この項目は必須です。';
    }
    if (empty($_POST['content'])) {
        $_SESSION['contenterror'] = 'この項目は必須です。';
    }elseif (mb_strlen($_POST['content']) > 1000) {
        $_SESSION['contenterror'] = '1000文字以内で入力してください。';
    }
//}

 // エラーがあればリダイレクト
 if (!empty($_SESSION['nameerror']) || !empty($_SESSION['ageerror']) || !empty($_SESSION['gendererror']) || !empty($_SESSION['contenterror'])) {
    header("Location: .\work.php#main_form"); // フォームページにリダイレクト
    exit;
}

// エラーがなければ次の処理へ
if (empty($_SESSION['nameerror']) && empty($_SESSION['ageerror']) && empty($_SESSION['gendererror']) && empty($_SESSION['contenterror'])) {
    //SESSIONへPOST内容を保存
    $_SESSION['name'] = htmlspecialchars($_POST['name']);
    $_SESSION['age'] = htmlspecialchars($_POST['age']);
    $_SESSION['gender'] = htmlspecialchars($_POST['gender']);
    $_SESSION['content'] = htmlspecialchars($_POST['content']);

    //header("Location: .\confirm.php"); // 成功ページへリダイレクト=>POST意外のアクセスを認めない設計のため変更
    echo '<form id="redirectForm" method="POST" action="confirm.php">';
    echo '<input type="hidden" name="name" value="' . htmlspecialchars($_SESSION['name']) . '">';
    echo '<input type="hidden" name="age" value="' . htmlspecialchars($_SESSION['age']) . '">';
    echo '<input type="hidden" name="gender" value="' . htmlspecialchars($_SESSION['gender']) . '">';
    echo '<input type="hidden" name="content" value="' . htmlspecialchars($_SESSION['content']) . '">';
    echo '</form>';
    echo '<script>document.getElementById("redirectForm").submit();</script>';
    exit;
}


?>