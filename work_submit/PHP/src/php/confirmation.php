<?php
require './validation.php';
$errors = validation($_POST);

// if($_SERVER['REQUEST_METHOD'] !== 'POST'){
//      header('Location: work.php');
//      exit;
//   }

//バリデーションチェック
if(!empty($errors)){
  header('Location: work.php');
  exit();
}

session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    header('Location: ./complete.php');
    exit;
}


// if (empty($_SESSION['form_data'])) {
//     header('Location: ./work.php');
//     exit;
// }

$formData = $_SESSION['form_data'];
echo $_SERVER['REQUEST_METHOD'];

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
<form action="./confirmation.php" method="post">
<section class="confSpace">

        <table>
            <tr>
                <th>お名前</th>
                <td><?= htmlspecialchars($formData['user'], ENT_QUOTES) ?></td>
            </tr>
            <tr>
                <th>ご年齢</th>
                <td><?= htmlspecialchars($formData['age'], ENT_QUOTES) ?></td>
            </tr>
            <tr>
                <th>性別</th>
                <td><?= htmlspecialchars($formData['gender'], ENT_QUOTES) ?></td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td><?= htmlspecialchars($formData['contact'], ENT_QUOTES) ?></td>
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