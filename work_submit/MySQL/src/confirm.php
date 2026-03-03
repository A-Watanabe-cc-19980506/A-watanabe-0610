<?php
require_once("db_connection.php");
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
	session_unset();
	session_destroy();
	header("Location: work.php");
	exit;
}
$_SESSION["name"] = $_POST["name"];
$_SESSION["age"] = $_POST["age"];
$_SESSION["gender"] = $_POST["gender"];
$_SESSION["detail"] = $_POST["detail"];
$_SESSION["request"] = $_POST["request"];
$_SESSION["agree"] = $_POST["agree"];

// チェックしてエラー情報を取得
$errors = validateAll($_POST);
if (!empty($errors)) {
	$_SESSION["input-name-err"] = $errors["input-name"];
	$_SESSION["age-err"] = $errors["age"];
	$_SESSION["gender-err"] = $errors["gender"];
	$_SESSION["input-detail-err"] = $errors["input-detail"];
	$_SESSION["input-request-err"] = $errors["input-request"];

	header("Location: work.php#contact");
	exit;
}

// チェックしてから表示値をセット
$ageDisp = [
	0 => "20歳未満",
	1 => "20~29歳",
	2 => "30~39歳",
	3 => "40~49歳",
	4 => "50~59歳",
	5 => "60~69歳",
	6 => "70歳以上",
];

$displayName   = htmlspecialchars($_POST["name"],   ENT_QUOTES, 'UTF-8');
$displayAge    = $ageDisp[$_POST["age"]];
$displayGender = $_POST["gender"] == "0" ? "男性" : "女性";
$displayDetail = nl2br(htmlspecialchars($_POST["detail"], ENT_QUOTES, 'UTF-8'));
$displayRequest = nl2br(htmlspecialchars($_POST["request"], ENT_QUOTES, 'UTF-8'));
$displayAgree = $_POST["agree"] == "1" ? "問い合わせを公開する" : "問い合わせを公開しない";
$agreeClass = $_POST["agree"] == "1" ? "class=\"agree\"" : "";

// 接続確認
$test = "";

try{
	$dbh = db_connect();
	//例外処理を投げるようにする（throw）
	$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	// データベースから値を取ってきたり、 データを挿入したりする処理 
	$statement = $dbh->query('SELECT id FROM subjects limit 2');
	$test = $statement->rowCount();

	//データベース接続切断
	$statement = null;
	$dbh = null;

} catch(PDOException $e){
	header('Content-Type: text/plain; charset=UTF-8', true, 500);
	// エラー内容は本番環境ではログファイルに記録して， Webブラウザには出さないほうが望ましい
	exit($e->getMessage()); 
}

// チェック用ファンクション
function validateAll($post)
{
	$errors = [];

	$name = $post["name"] ?? "";
	if ($name === "" || $name === null) {
		$errors["input-name"] = "お名前は必須です。";
	} elseif (mb_strlen($name) > 30) {
		$errors["input-name"] = "お名前は30桁以内で入力してください。";
	}

	$age = $post["age"] ?? "";
	$ageList = ["0","1","2","3","4","5","6"];
	if ($age === "" || $age === null) {
		$errors["age"] = "ご年齢は必須です。";
	} elseif(!in_array($age, $ageList, true)){
		$errors["age"] = "ご年齢の値は不正です。";
	}

	$gender = $post["gender"] ?? "";
	$genderList = ["0","1"];
	if ($gender === "" || $gender === null) {
		$errors["gender"] = "性別は必須です。";
	} elseif(!in_array($gender, $genderList, true)){
		$errors["gender"] = "性別の値は不正です。";
	}

	$detail = $post["detail"] ?? "";
	if ($detail === "" || $detail === null) {
		$errors["input-detail"] = "お問い合わせ内容は必須です。";
	} elseif (mb_strlen($detail) > 1000) {
		$errors["input-detail"] = "お問い合わせ内容は1000桁以内で入力してください。";
	}

	$request = $post["request"] ?? "";
	if (mb_strlen($request) > 1000) {
		$errors["input-request"] = "ご要望の内容は1000桁以内で入力してください。";
	}

	return $errors;
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="utf-8">
	<link rel="stylesheet" href="./css/work.css">
	<title>問い合わせ-確認</title>
</head>

<body>
	<form class="submit-form" method="post" action="finished.php">
		<table>
			<tr>
				<th>
					<p class="form-label">お名前</p>
				</th>
				<td>
					<div class="form-field">
						<?php
						echo $displayName;
						?>
					</div>
				</td>
			</tr>
			<tr>
				<th>
					<p class="form-label">ご年齢</p>
				</th>
				<td>
					<div class="form-field">
						<?php
						echo $displayAge;
						?>
					</div>
				</td>
			</tr>
			<tr>
				<th>
					<p class="form-label">性別</p>
				</th>
				<td>
					<div class="form-field">
						<?php
						echo $displayGender;
						?>
					</div>
				</td>
			</tr>
			<tr>
				<th>
					<p class="form-label">お問い合わせ内容</p>
				</th>
				<td>
					<div class="form-field">
						<?php
						echo $displayDetail;
						?>
					</div>
				</td>
			</tr>
			<tr>
				<th>
					<p class="form-label">ご要望</p>
				</th>
				<td>
					<div class="form-field">
						<?php
						echo $displayRequest;
						?>
					</div>
				</td>
			</tr>
		</table>
		<p <?php echo $agreeClass; ?>><?php echo $displayAgree; ?></p>
		<p class="contact-describe">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
		<div class="index-button">
			<button id="btn-send" type="submit" class="button">送信</button>
			<button id="btn-back" type="button" class="button">戻る</button>
		</div>
	</form>
	<div id="testdiv">xxx<?php echo $test; ?></div>
	<script src="./js/confirm.js"></script>
</body>

</html>