<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$data = $_SESSION['old'] ?? [];
unset($_SESSION['old']); 

$name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$age = htmlspecialchars($_POST['age'], ENT_QUOTES, 'UTF-8');
$gender = htmlspecialchars($_POST['gender'], ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8');


?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>送信完了</title>

<!---CSS--->
  <style>
element.style {
    margin-top: 50px;
}
.sub_title {
    height: 1px;
    padding-top: 40px;
    margin-top: -20px;
    padding-bottom: 35px;
    text-align: center;
    font-family: Serif;
}

h2 {
    display: block;
    font-size: 1.5em;
    margin-block-start: 0.83em;
    margin-block-end: 0.83em;
    margin-inline-start: 0px;
    margin-inline-end: 0px;
    font-weight: bold;
    unicode-bidi: isolate;
}
</style>


</head>
<body>
  <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="work.php">トップへ戻る</a>
</body>
</html>