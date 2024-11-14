<?php

session_start();
require './validation.php';
$errors = validation($_POST);

//POSTじゃない形式の時の処理
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
     header('Location: work.php');
    exit;
  }

//バリデーションチェック
if(!empty($errors)){
  header('Location: work.php#contact');
  exit;
}

$formData = $_SESSION['form_data'];
echo $_SERVER['REQUEST_METHOD'];

$user =htmlspecialchars($_POST['user']);
$age =htmlspecialchars($_POST['age']);
$gender =htmlspecialchars($_POST['gender']);
$contact =htmlspecialchars($_POST['contact']);

if(empty($_POST['user'])){
    header('Location: work.php#contact');
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0" />
    <link rel="stylesheet" href="work.css" />
</head>
<body>
<form action="./complete.php" method="post">
<section class="confSpace">

        <table>
            <tr>
                <th>お名前</th>
                <td><?= htmlspecialchars($user) ?></td>
            </tr>
            <tr>
                <th>ご年齢</th>
                <td><?= htmlspecialchars($age) ?></td>
            </tr>
            <tr>
                <th>性別</th>
                <td><?= htmlspecialchars($gender) ?></td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td><?= htmlspecialchars($contact) ?></td>
            </tr>
        </table>

        <div class="center">
            <p class="confTxt">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <input type="submit" name="submit" value="送信" />
            <button type="button" onclick="history.back();">戻る</button>
        </div>
    </form>
</section>
  </body>
</html>
</body>
</html>