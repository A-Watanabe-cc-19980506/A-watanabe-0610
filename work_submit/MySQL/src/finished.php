<?php
require_once("db_connection.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
	session_unset();
	session_destroy();
	header("Location: work.php");
	exit;
}

$updateInfo = [
	"name"        => $_SESSION["name"],
	"age"         => $_SESSION["age"],
	"gender"      => $_SESSION["gender"],
	"question"    => $_SESSION["detail"],
	"request"     => $_SESSION["request"],
	"display_flg" => $_SESSION["agree"],
];
session_unset();
session_destroy();

$errorMessage = "";

try {
	$dbh = db_connect();
	$query = <<<SQL
		INSERT INTO contact_info (name, age, gender, question, display_flg, request)
		VALUES (:name, :age, :gender, :question, :display_flg, :request)
	SQL;
	$stmt = $dbh->prepare($query);
	$stmt->execute([
		':name'        => $updateInfo["name"],
		':age'         => (int)$updateInfo["age"],
		':gender'      => (int)$updateInfo["gender"],
		':question'    => $updateInfo["question"],
		':display_flg' => ($updateInfo["display_flg"] == "1") ? 1 : 0,
		':request'     => $updateInfo["request"],
	]);
} catch (PDOException $e) {
	error_log($e->getMessage());
	$errorMessage = "データの保存に失敗しました。";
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
	<?php if ($errorMessage): ?>
		<div id="debug-div"><?php echo htmlspecialchars($errorMessage); ?></div>
	<?php else: ?>
		<p class="contact-describe">お問い合わせいただき、誠にありがとうございました。</p>
		<a href="work.php">トップへ戻る</a>
	<?php endif; ?>
</body>

</html>
