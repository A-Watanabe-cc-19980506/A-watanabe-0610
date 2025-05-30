<?php
require "mysql_connect.php";
try {
    $sql = "SELECT
              ROW_NUMBER() OVER (ORDER BY id) AS list_id,
              id,age,gender,question
            FROM database.contact_info
            WHERE display_flg = 1;";
    $stmt = $dbh->query($sql);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "エラーメッセージ : " . $e->getMessage();
}
?>
<html>
<head>
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <?php
    $age_data = [
        '1' => "20歳未満",
        '2' => "20~29歳",
        '3' => "30~39歳",
        '4' => "40~49歳",
        '5' => "50~59歳",
        '6' => "60~69歳",
        '7' => "70歳以上"
    ];
    foreach (array_reverse($result) as $key => $value) {
        if ($value['gender'] == '1') {
            $value['gender'] = '男性';
        } elseif ($value['gender'] == '2') {
            $value['gender'] = '女性';
        }
        echo "<p>No." . $value['list_id'] . "</p>
        <div style='display: flex; width: 100%;border-bottom:1px solid silver'>
        <div class='width-10'>
            <div class='list-frame bg-green '>
                <p class='font-serif text-bold ' style='text-align: center;'>年齢</p>
            </div>
            <div class='list-frame text-center list-content'>
                <p>" . $age_data[$value['age']] . "</p>
            </div>
        </div>
        <div class='width-10'>
            <div class='list-frame bg-green'>
                <p class='font-serif text-bold ' style='text-align: center;'>性別</p>
            </div>
            <div class='list-frame text-center list-content'>
                <p>" . $value['gender'] . "</p>
            </div>
        </div>
        <div class='width-80'>
            <div class='list-frame bg-green' style='width:2.4%;'>
                <p class='font-serif text-bold ' style='text-align: center; '>質問
                </p>
            </div>
            <div class='list-frame list-content' style='border-right: 1px solid silver;width:100%;'>
                <p class='long-text'>" . $value['question'] . "</p>
            </div>
        </div>
    </div>";
    }
    ?>
    <div style="width: 150px; margin: 50px auto;">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>
</html>