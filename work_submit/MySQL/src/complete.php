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
    $dbuser = "user";
    $dbpass = "password";
    $server = "db";
    $db = "database";
    $dsn = "mysql:host=$server;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $dbuser, $dbpass);
    if ($pdo->connect_error) {
        die("Connection failed: " . $pdo->connect_error);
    }};
    try {
        $name = $_POST['name'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $question =$_POST['content'];
        $request = $_POST['request'];
        // $display_flg = $_POST['display_flg'];
        $display_flg = isset($_POST['display_flg']) ? 1 : 0;
        // $text = isset($_POST['text']) ? $_POST['text'] : "未入力";
        // A ? B : C;
        // 条件式 ? trueならこれ : falseならこれ;
        

  
    $sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flg)
            VALUES (:name, :age, :gender, :question, :request, :display_flg)";
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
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

