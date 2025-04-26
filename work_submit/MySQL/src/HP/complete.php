<?php
session_start(); //セッション開始
  if(!$_POST){
    header('Location: /HP/work.php');
  }
?>

<?php
function dbConnect() {
    $host = 'db'; // DockerComposeのサービス名をホスト名として使う
    $db = 'database';
    $charset = 'utf8mb4';
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $user = 'user';
    $pass = 'password';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try { //例外
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {  //tryでエラーが発生した場合、catchを実行
        die("データベース接続エラー: " . $e->getMessage());
    }
}

$token = isset($_POST['token']) ? $_POST['token'] : "";
$session_token = isset($_SESSION['token']) ? $_SESSION['token'] : "";
unset($_SESSION['token']);

if($token != "" && $token == $session_token){ //もし$tokenが空でなく、$tokenと$session_tokenが一致するなら
    if ($_POST) {
        $name = $_POST['name'];
        $age = $_POST['age'];
        $gender = $_POST['sex'];
        $question = $_POST['question'];
        $request = $_POST['request'];
        $display_flg = isset($_POST['agreement']) ? 1 : 0; //trueなら1、falseなら0

        try {
            $pdo = dbConnect();
            $sql = " INSERT INTO contact_info (name, age, gender, question, display_flg, request) VALUES (:name, :age, :gender, :question, :display_flg, :request)";
            $stmt = $pdo->prepare($sql);
            //プレースホルダに値をバインドする処理
            $stmt->bindValue(':name', $name, PDO::PARAM_STR);
            $stmt->bindValue(':age', $age, PDO::PARAM_STR);
            $stmt->bindValue(':gender', $gender, PDO::PARAM_INT);
            $stmt->bindValue(':question', $question, PDO::PARAM_STR);
            $stmt->bindValue(':display_flg', $display_flg, PDO::PARAM_INT);
            $stmt->bindValue(':request', $request, PDO::PARAM_STR);
            //SQLを実行
            $stmt->execute();

            echo "データが正常に登録されました。";
        } catch (PDOException $e) {
            echo "データの登録に失敗しました: " . $e->getMessage();
        }finally {
            $pdo = null; 
        }
    }
}
// 接続テスト
$pdo = dbConnect();
if ($pdo) {
    echo "Docker上のMySQLデータベースへの接続に成功しました。";
    $pdo = null; // 接続を閉じる
}
?>

<head>
        <link rel="stylesheet" href="work.css">
</head>

<html>
<h2 id="complete">お問い合わせいただき、誠にありがとうございました。</h2>
<a  class="return_top" href="/HP/work.php">トップへ戻る</a>
</html>