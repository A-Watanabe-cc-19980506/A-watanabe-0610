<?php
session_start();

// エラーメッセージの配列を初期化
$errors = [];

// POSTリクエストの場合のみ処理を実行
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 必須項目と文字数制限のバリデーション
    if(empty($_POST['name'])) {
        $errors['name'] = 'お名前は必須項目です。';
    } elseif (strlen($_POST['name']) > 30) {
        $errors['name'] = 'お名前は30文字以内で入力してください。';
    }
    if(empty($_POST['content'])){
        $errors['content'] = 'お問い合わせ内容は必須項目です。';
    } elseif (strlen($_POST['content']) > 1000) {
        $errors['content'] = 'お問い合わせ内容は1000文字以内で入力してください。';
    }
    if(empty($_POST['age'])) {
        $errors['age'] = 'この項目は必須です。';
    }
    if(empty($_POST['gender'])) {
        $errors['gender'] = 'この項目は必須です。';
    }
    // エラーがある場合、セッションにエラー情報を格納
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: work.php');
        exit;
    }
    // ここでフォームの処理を行う
}

// 確認画面、送信完了画面のURLにPOST以外の形式でアクセスするとトップ画面にリダイレクト
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}
// index.php内で入力されたデータを取得
$name = $_POST["name"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$content = $_POST["content"];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
<div class="inquiry">
    <form id="form" action="completed.php" method="POST">
        <div class="form_contents">
            <!----- 名前 ----->
            <div class="form_h">
                <div class="form_item"> 
                    <strong class="form_item_text">お名前</strong> 
                </div>
                <div class="form_content"> 
                    <p>
                        <?=$name?>
                    </p>
                </div>
            </div>
            <!----- 年齢 ----->
            <div class="form_h">
                <div class="form_item"> 
                    <strong class="form_item_text">ご年齢</strong> 
                </div>
                <div class="form_content">
                    <p>
                        <?=$age?>
                    </p>
                </div>
            </div>
            <!----- 性別 ----->
            <div class="form_h">
                <div class="form_item"> 
                    <strong class="form_item_text">性別</strong> 
                </div>
                <div class="form_content">
                    <p>
                        <?=$gender?>
                    </p>
                </div>
            </div>
            <!----- 問い合わせ ----->
            <div class="form_h">
                <div class="form_item">
                    <strong class="form_item_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <p>
                        <?=$content?>
                    </p> 
                </div>
            </div>
        </div>
        <p class="confirm_text_php">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick=history.back() value="戻る">
        </div>
    </form>
</div>
</body>
</html>