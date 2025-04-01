<?php
require_once('db.php');
$sql = "SELECT id,age,gender,question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$count ="SELECT * FROM contact_info WHERE display_flg = 1";
$stmt2 = $pdo->query($count);
$stmt->execute();
?>
<html>
    <head>
        <title>お問い合わせ 一覧画面</title>
        <link rel="stylesheet" href="list.css">
    </head>
    <body>
    <?php
    $num = $stmt2 -> rowCount();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        foreach ($row as $key => $value) {
            if ($key == "id") {
                $id = $value;
            }if ($key == "age") {
                $age = $value;{          
                $age_list = [
                    1 => "20歳未満",
                    2 => "20~29歳",
                    3 => "30~39歳",
                    4 => "40~49歳",
                    5 => "50~59歳",
                    6 => "60~69歳",
                    7 => "70歳以上",
                ];
                foreach ($age_list as $k => $v) { 
                    if ($value == $k) {
                        $age = $v;
                    }
            }
        }
            }if($key == "gender"){
                $gender = $value;{
                    if ($gender === '1') {
                        $gender = '男性';
                    }
                    if ($gender === '2') {
                        $gender = '女性';
                    }
                };
            }if($key == "question"){
                $question = $value;
            }
        }
    echo "<p>No.$num</p>
    <div class='list'>
        <div class='row'>
          <div class='item'>
            <div class='item_text'>年齢</div>
          </div>
          <div class='content content_all'>{$age}</div>
        </div>
        <div class='row'>
          <div class='item'>
            <div class='item_text'>性別</div>
          </div>
          <div class='content content_all'>{$gender}</div>
        </div>
        <div class='row_question'>
          <div class='item_question'>
            <div class='item_text'>質問</div>
          </div>
          <div class='content_question content_all_question'>{$question}</div>
        </div>
    </div>";
    $num--;
}
?>
<p class="mainpage"><a href="work.php">メインページへ戻る</a></p>
    </body>
</html>