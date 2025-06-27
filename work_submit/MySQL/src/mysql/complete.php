<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: work.php');
  exit();
}


$form = $_SESSION['form'];
unset($_SESSION['form']);
unset($_SESSION['old']);
unset($_SESSION['errors']);

require_once('pdo.php');

$sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flg)
        VALUES (:name, :age, :gender, :question, :request, :display_flg)";
$stmt = $pdo->prepare($sql);

    $name = $form['name'];
    $age = $form['age'];
    $gender = $form['gender'];
    $question = $form['question'];
    $request = $form['request'];
    $display_flg = $form['display_flg'];

$data = [
    ':name' => $name,
    ':age' => $age,
    ':gender' => $gender,
    ':question' => $question,
    ':request' => $request,
    ':display_flg' => $display_flg
];
$stmt->execute($data);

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