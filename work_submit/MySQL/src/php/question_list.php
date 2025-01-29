<?php
require_once('db_connect.php');
$sql = "SELECt * FROM contact_info WHERE display_flg = 1";

$stmt = $pdo->query($sql);
$count = $stmt->rowCount() +1 ;

?>

<html>

<head>
    <link rel="stylesheet" href="css/question_list.css">
    <title>お問い合わせ 一覧画面</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
</head>

<body>
    <div>
        <?php
        foreach (array_reverse($stmt->fetchAll()) as $row) {
            if ($row['age'] == 1) {
                $row['age'] = "20歳未満";
            } elseif ($row['age'] == 2) {
                $row['age'] = "20~29歳";
            } elseif ($row['age'] == 3) {
                $row['age'] =  "30~39歳";
            } elseif ($row['age'] == 4) {
                $row['age'] =  "40~49歳";
            } elseif ($row['age'] == 5) {
                $row['age'] =  "50~59歳";
            } elseif ($row['age'] == 6) {
                $row['age'] =  "60~69歳";
            } elseif ($row['age'] == 7) {
                $row['age'] =  "70歳以上";
            }

            if ($row['gender'] == "1") {
                $row['gender'] = "男性";
            } else {
                $row['gender'] = "女性";
            }

            $count--;
            echo "<p>No.$count</p>";
            echo '<table>';
            echo '<tr>';
            echo '<th class="age">年齢</th>';
            echo '<td class="age_answer">', $row['age'], '</td>';
            echo '<th class="gender">性別</th>';
            echo '<td class="gender_answer">', $row['gender'], '</td>';
            echo '<th class="question">質問</th>';
            echo '<td class="list_text">', $row['question'], '</td>';
            echo '</tr>';
            echo '</table>';
        }
        ?>
    </div>
    <div class="mainpage">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>

</html>