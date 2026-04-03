<?php
session_start();

// POSTじゃなければ入力ページ
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php'); 
    exit;
}

$age_groups = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上"];
$genders = ["male" => "男性", "female" => "女性"];

// 戻った時に消えないようにセッション
$_SESSION['input_data'] = $_POST;
$errors = [];
$genders = ["male" => "男性", "female" => "女性"];

// --- 入力チェック ---
// 名前：空欄か30文字超えたら表示
if (empty($_POST['name']) || mb_strlen($_POST['name']) > 30) { 
    $errors['name'] = "お名前を30文字以内で入力してください。"; 
}
// 選択されてるか(in_arrayで年齢グループの配列にあるか判断)
if (empty($_POST['age']) || !in_array($_POST['age'], $age_groups)) { 
    $errors['age'] = "ご年齢を正しく選択してください。"; 
}
// 選択されてるか(array_key_existsで性別の配列にあるか判断)
if (empty($_POST['gender']) || !array_key_exists($_POST['gender'], $genders)) { 
    $errors['gender'] = "性別を正しく選択してください。"; 
}
// 1000文字以内か
if (empty($_POST['inquiry']) || mb_strlen($_POST['inquiry']) > 1000) { 
    $errors['inquiry'] = "内容を1000文字以内で入力してください。"; 
}

// 1つでもエラーがあれば、お問い合わせ欄にリダイレクトしてエラー
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: work.php#link3'); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <table class="confirm-table">
        <tr>
            <th>お名前</th>
            <td><?php echo htmlspecialchars($_POST['name'], ENT_QUOTES); ?></td>
        </tr>
        <tr>
            <th>ご年齢</th>
            <td><?php echo htmlspecialchars($_POST['age'], ENT_QUOTES); ?></td>
        </tr>
        <tr>
            <th>性別</th>
            <td><?php echo $genders[$_POST['gender']] ?? '未選択'; ?></td>
        </tr>
        <tr>
            <th>お問い合わせ内容</th>
            <td><?php echo nl2br(htmlspecialchars($_POST['inquiry'], ENT_QUOTES)); ?></td>
        </tr>
    </table>

    <div class="message-box">
        上記の内容でお間違いなければ、送信ボタンを押してください。
    </div>

    <form action="complete.php" method="post">
        <div class="button-group">
            <button type="submit" class="btn">送信</button>
            <button type="button" onclick="history.back()" class="btn">戻る</button>
        </div>
    </form>
</body>
</html>