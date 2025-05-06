<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST" ||
    !isset($_POST["_token"]) ||
    $_POST["_token"] !== ($_SESSION["token"] ?? '')) {
    header("Location: work.php");
    exit();
}
$_SESSION = [];
session_destroy();
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 include_once 'connect.php';

    try {
        $name = $_POST['name'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $question =$_POST['content'];
        $request = $_POST['request'];
        $display_flg = isset($_POST['display_flg']) ? 1 : 0;
  
    $sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flg)
            VALUES (:name, :age, :gender, :question, :request, :display_flg)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':age' => $age,
        ':gender' => $gender,
        ':question' => $question,
        ':request' => $request,
        ':display_flg' => $display_flg,
    ]);
    } catch (PDOException $e) {
    exit('DB接続エラー: ' . $e->getMessage());
   }
   unset($_SESSION['form']);
}
    ?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
            <a href="work.php">トップへ戻る</a>
    </body>
 </html>

