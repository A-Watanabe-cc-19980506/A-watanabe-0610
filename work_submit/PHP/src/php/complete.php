<?php
session_start();

unset($_SESSION['form']);
unset($_SESSION['old']);
unset($_SESSION['errors']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: work.php');
}
$form = $_SESSION['form']
?>

<!DOCTYPE html>
<head>
    <title>お問い合わせ完了</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
        <h1 class="sub_title" style="margin-top:50px; text-align: center; font-family: Serif; padding-bottom: 35px;height: 1px;
    padding-top: 40px; font-size: 24px;  ">
            お問い合わせいただき、誠にありがとうございました。
        </h1>
            <a href="work.php" class="back_link">トップへ戻る</a>
        </div>
    </div>

</body>
</html>