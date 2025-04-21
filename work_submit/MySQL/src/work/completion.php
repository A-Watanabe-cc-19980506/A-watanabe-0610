<?php
session_start();

//完了画面に直接アクセスしている場合には、入力画面にリダイレクト
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Location: index.php');
    exit();
}

if(isset($_SESSION['name']) || isset($_SESSION['age']) || isset($_SESSION['gender'])|| isset($_SESSION['content'])|| isset($_SESSION['display_flag'])|| isset($_SESSION['request'])){
    //POSTの中身があれば、中身を変数に代入
	$name = $_SESSION['name'];
    $age = $_SESSION['age'];
    $gender = $_SESSION['gender'];
    $content = $_SESSION['content'];
    $display_flag = $_SESSION['display_flag'];
    $request= $_SESSION['request'];
}
else{
    $name = 0;
    $age = 0;
    $gender =0;
    $content = 0;
    $display_flag = 0;
    $request= 0;
}

if($name !=0 || $age != 0|| $gender != 0|| $content != 0) {
    require_once('db_connect.php');

    try {
        // データベースに接続
        $dbh = db_connect();
        //例外処理を投げるようにする（throw）
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //接続状況の確認
        $msg = "MySQL への接続確認が取れました。";
    } catch (PDOException $e) {
        $isConnect = false;
        $msg = "MySQL への接続に失敗しました。<br>(" . $e->getMessage() . ")";
    }
     // データベースにデータを挿入するためのSQLクエリを作成
     $sql = "INSERT INTO contact_info (name, age, gender, question,display_flg,request)
     VALUES (:name, :age, :gender, :content,:display_flg,:request)";
    // 挿入する値は空のまま、SQL実行の準備をする
    $stmt = $dbh->prepare($sql);
    
    // 挿入する値を配列に格納する
    $params = array(':name' => $name, ':age' => $age,':gender' => $gender, ':content' => $content ,':display_flg' => $display_flag, ':request' => $request );
    
    // 挿入する値が入った変数をexecuteにセットしてSQLを実行
    $stmt->execute($params);
    
    //データベース接続を閉じる
    $pdo = null;
}

// //⑥ページリクエストがPOSTだった場合
// if($_SERVER['REQUEST_METHOD'] == 'POST'){
// 	//⑦同じページに直接ジャンプ
// 	header('Location: ./');
// 	exit();
// }

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work_php.css">
</head>

<body>
    <h2 class="completion_title">お問い合わせいただき、誠にありがとうございました</h2>
    <a class="back_menu" href="index.php">トップへ戻る</a>
</body>

</html>
<!-- セッション関数の終了 -->
<?php
session_unset();
?>