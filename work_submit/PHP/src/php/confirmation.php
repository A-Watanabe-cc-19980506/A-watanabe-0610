<?php
session_start();
$_SESSION['form_data']=$_POST;
require './validation.php';
$errors = validation($_POST);

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
     header('Location: ./work.php');
    exit;
  }

if(!empty($errors)){
    $_SESSION['errors'] =$errors;
    header('Location: ./work.php#contact');
    exit;
}

// $formData = $_SESSION['form_data'];

//Warning: Cannot modify header information - headers already sent by (output started at /var/www/html/php/confirmation.php:3) in /var/www/html/php/confirmation.php on line 14

$user =htmlspecialchars($_POST['user']);
$age =htmlspecialchars($_POST['age']);
$gender =htmlspecialchars($_POST['gender']);
$contact =htmlspecialchars($_POST['contact']);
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
                <td><?= $user ?></td>
            </tr>
            <tr>
                <th>ご年齢</th>
                <td><?= $age ?></td>
            </tr>
            <tr>
                <th>性別</th>
                <td><?= $gender ?></td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td><?= $contact ?></td>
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