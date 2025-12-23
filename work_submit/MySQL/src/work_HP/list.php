<?php
require_once '../db.php';

$sql = "
SELECT *
FROM contact_info
WHERE display_flg = 1
ORDER BY id DESC
";

// SQLを準備して実行
$stmt = $pdo->prepare($sql);
$stmt->execute();

// 取得したデータを配列に
$rows = $stmt->fetchAll();

// 年齢・性別の値・表示用
$ages = [
    '1' => '20歳未満',
    '2' => '20〜29歳',
    '3' => '30〜39歳',
    '4' => '40〜49歳',
    '5' => '50〜59歳',
    '6' => '60〜69歳',
    '7' => '70歳以上',
];

$genders = [
    '1' => '男性',
    '2' => '女性',
];
?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="HP_sql_work.css">
</head>

<body>
    <?php
    $no = count($rows);
    foreach ($rows as $row):
    ?>
        <div class="list_item">
            <p>No.<?php echo $no; ?></p>

            <div class="list_row">
                <div class="form_row list_solid">
                    <div class="form_item">
                        <strong class="form_item_text">年齢</strong>
                    </div>
                    <div class="form_content samll_form_content"><?php echo $ages[$row['age']]; ?></div>
                </div>

                <div class="form_row list_solid">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content samll_form_content"><?php echo $genders[$row['gender']]; ?></div>
                </div>

                <div class="form_row list_solid2">
                    <div class="form_item list_question_label">
                        <strong class="form_item_text">質問</strong>
                    </div>
                    <div class="form_content list_question_body">
                        <p class="long_text">
                            <?php echo htmlspecialchars($row['question']); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php
        $no--;
    endforeach;
    ?>
    <div class="list_end_space">
        <a href="HP_sql_work.php">メインページに戻る</a>
    </div>

</body>

</html>