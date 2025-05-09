<?php
function del()
{
    unset($_SESSION["value"]["name"]);
    unset($_SESSION["value"]["age"]);
    unset($_SESSION["value"]["gender"]);
    unset($_SESSION["value"]["content"]);
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    del();
    header("Location:work.php");
}
?>
<html>

<head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <?php del(); ?>
    <h2 class="sub_title" style="margin-top:50px">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="./work.php">トップへ戻る</a>
</body>

</html>