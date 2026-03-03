<?php
require_once("db_connection.php");
session_start();
// if ($_SERVER["REQUEST_METHOD"] != "POST") {
//     session_unset();
//     session_destroy();
//     header("Location: work.php");
//     exit;
// }
session_unset();
session_destroy();
$errorMessage = "";
$rows = [];
try{
    $dbh = db_connect();
    $stmt = $dbh->query("SELECT ROW_NUMBER() OVER (ORDER BY id) AS id, age, gender, question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC ;");
    $rows = $stmt->fetchALL();
} catch (PDOException $e) {
	error_log($e->getMessage());
	$errorMessage = "データの読取に失敗しました。";
}
$ageDisp = [
	0 => "20歳未満",
	1 => "20~29歳",
	2 => "30~39歳",
	3 => "40~49歳",
	4 => "50~59歳",
	5 => "60~69歳",
	6 => "70歳以上",
];
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./css/contacts.css">
    <title>お問い合わせ-一覧</title>
</head>

<body>
    <div id="err"><?php echo $errorMessage; ?></div>
	<?php if (count($rows) == 0): ?>
        <div id="empty"><?php echo "データがありません"; ?></div>
	<?php else: ?>
        <?php foreach($rows as $row): ?>
        <div class="index">No.<?php echo htmlspecialchars($row["id"]); ?></div>
        <div>
            <form class="submit-form" method="post" action="finished.php">
                <table>
                    <tr>
                        <th>
                            <div class="th-text">
                                年齢
                            </div>
                        </th>
                        <td class="td-age">
                            <div class="td-text td-age">
                                <?php echo htmlspecialchars($ageDisp[$row["age"]]); ?>
                            </div>
                        </td>
                        <th>
                            <div class="th-text">
                                性別
                            </div>
                        </th>
                        <td class="td-gender">
                            <div class="td-text">
                                <?php echo htmlspecialchars($row["gender"] == "1"?"女性":"男性"); ?>
                            </div>
                        </td>
                        <th>
                            <div class="th-text">
                                質問
                            </div>
                        </th>
                        <td>
                            <div class="td-text">
                                <?php echo nl2br(htmlspecialchars($row["question"])); ?>
                            </div>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
        <?php endforeach; ?>
	<?php endif; ?>
    <div class="back-link">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>

</html>