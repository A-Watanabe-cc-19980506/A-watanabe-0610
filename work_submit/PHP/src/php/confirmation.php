<?php

session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    header('Location: complete.php');
    exit;
}

if (empty($_SESSION['form_data'])) {
    header('Location: work.php');
    exit;
}

$formData = $_SESSION['form_data'];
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
<section class="formSpace">
    <form action="confirmation.php" method="post">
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
            <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <input type="submit" name="submit" value="送信" />
            <button type="button" onclick="history.back();">戻る</button>
        </div>
    </form>
</section>

  </body>
</html>
</body>
</html>
