<?php
require_once("db_connection.php");
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    session_unset();
    session_destroy();
    header("Location: work.php");
    exit;
}
$updateInfo=[
 "name"=> $_SESSION["name"],
 "age"=> $_SESSION["age"],
 "gender"=> $_SESSION["gender"],
 "question"=> $_SESSION["detail"],
 "request"=> $_SESSION["request"],
 "display_flg"=> $_SESSION["agree"],
];
session_unset();
session_destroy();

$err = iniDB();
$err2 = insert($updateInfo);

function iniDB(){
	try{
		$dbh = db_connect();
		//例外処理を投げるようにする（throw）
		$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

		// 初期テーブルの作成
		$initQuery = file_get_contents("./db/ini.sql");
		$queries = array_filter(explode(";", $initQuery));
		foreach ($queries as $query) {
			if (trim($query) !== "") {
				$dbh->exec($query);
			}
		}

		//データベース接続切断
		$dbh = null;
		return "";

	} catch(PDOException $e){
		return $e;
	}
}

function insert($updateInfo){
	try{
		$dbh = db_connect();
		//例外処理を投げるようにする（throw）
		$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$name = $updateInfo["name"];
		$age = $updateInfo["age"];
		$gender = $updateInfo["gender"];
		$question = $updateInfo["question"];
		$display_flg = ($updateInfo["display_flg"] == "1") ? 1 : 0;
		$request = $updateInfo["request"];

		$query = <<<SQL
			INSERT INTO contact_info (name, age, gender, question, display_flg, request)
			VALUES (:name, :age, :gender, :question, :display_flg, :request)
		SQL;
		$stmt = $dbh->prepare($query);
		$stmt->execute([
			':name'        => $name,
			':age'         => $age,
			':gender'      => $gender,
			':question'    => $question,
			':display_flg' => $display_flg,
			':request'     => $request,
		]);


		//データベース接続切断
		$dbh = null;
		return "";

	} catch(PDOException $e){
		return $e;
	}

}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./css/work.css">
    <title>お問い合わせ-完了</title>
</head>

<body>
    <p class="contact-describe">お問い合わせいただき、誠にありがとうございました。</p>
    <a href="work.php">トップへ戻る</a>
	<div><?php echo $err; ?></div>
	<div><?php echo $err2; ?></div>
</body>

</html>