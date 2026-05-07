<?php
// DB接続
require_once 'database.php';

$ageDisp = [
    0 => "20歳未満",
    1 => "20~29歳",
    2 => "30~39歳",
    3 => "40~49歳",
    4 => "50~59歳",
    5 => "60~69歳",
    6 => "70歳以上",
];

// フラグ1が公開ID降順
$sql = "SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
$stmt = $pdo->query($sql);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($records);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="https://work.code-strategy.app/CSS/work_php.css">
</head>
<body>
    <?php $no = $total; foreach ($records as $row): ?>
        <p>No.<?php echo $no--; ?></p>
        <div style="display: flex; width: 100%;">
            <!-- 年齢 -->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content samll_form_content">
                    <p><?php echo $ageDisp[(int)$row['age']]; ?></p>
                </div>
            </div>
            <!-- 性別 -->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content samll_form_content">
                    <p><?php echo $row['gender'] === '1' ? '男性' : '女性'; ?></p>
                </div>
            </div>
            <!-- 質問 -->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
                <div class="form_item" style="width:2.4%;">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content" style="width:100%;">
                    <p class="long_text"><?php echo htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <div style="width: 150px; margin: 50px auto;">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>
</html>