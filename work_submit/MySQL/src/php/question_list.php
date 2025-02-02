<?php
require_once('db_connect.php');
$sql = "SELECt * FROM contact_info WHERE display_flg = 1";

$stmt = $pdo->query($sql);
$count = $stmt->rowCount() +1 ;

$ages = ['1' => '20歳未満', '2' => '20~29歳', '3' => '30~39歳', '4' => '40~49歳', '5' => '50~59歳', '6' => '60~69歳', '7' => '70歳以上'];
$genders = ['1' => '男性', '2' => '女性'];

?>

<html>

<head>
    <link rel="stylesheet" href="/css/question_list.css">
    <title>お問い合わせ 一覧画面</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
</head>

<body>
    <div>
        <?php
        foreach (array_reverse($stmt->fetchAll()) as $row) {

            $count--;
            echo "<p>No.$count</p>";
            echo '<table>';
            echo '<tr>';
            echo '<th class="age">年齢</th>';
            echo '<td class="age_answer">', strtr($row['age'], $ages), '</td>';
            echo '<th class="gender">性別</th>';
            echo '<td class="gender_answer">', strtr($row['gender'], $genders), '</td>';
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