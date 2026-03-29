<?php
session_start();

// POSTじゃなければ入力ページ
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php'); 
    exit;
}

// 戻った時に消えないようにセッション
$_SESSION['input_data'] = $_POST;
$errors = [];
$genders = ["male" => "男性", "female" => "女性"];

// --- 入力チェック ---
// 名前：空欄か30文字超えたら表示
if (empty($_POST['name']) || mb_strlen($_POST['name']) > 30) { 
    $errors['name'] = "お名前を30文字以内で入力してください。"; 
}
// 選択されてるか
if (empty($_POST['age'])) { 
    $errors['age'] = "ご年齢を選択してください。"; 
}
if (empty($_POST['gender'])) { 
    $errors['gender'] = "性別を選択してください。"; 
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
    <style>
        
        .confirm-table {
            width: 90%;
            margin: 40px auto 20px;
            border-collapse: collapse;
            border: 1px solid #ccc;
        }
        .confirm-table th, .confirm-table td {
            border: 1px solid #ccc;
            padding: 15px;
            text-align: left;
            font-size: 1rem;
        }
        .confirm-table th {
            background-color: #d8ead8;
            width: 30%;
            font-weight: bold;
        }
        .confirm-table td {
            background-color: #ffffff;
            width: 70%;
        }
        .message-box {
            text-align: center;
            margin: 40px 0 20px;
            font-size: 1.2rem;
        }
        .button-group {
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 50px;
        }
        .btn {
            padding: 5px 15px;
            cursor: pointer;
            border: 1px solid #999;
            background: #eee;
        }
    </style>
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

    <form action="confirmend.php" method="post">
        <div class="button-group">
            <button type="submit" class="btn">送信</button>
            <button type="button" onclick="history.back()" class="btn">戻る</button>
        </div>
    </form>
</body>
</html>