<?php
require_once 'connect.php';

$pdo = connect();
$sql = "SELECT id, gender, age, content FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";

$rows = [];
$row_count = 0;
$error_message = '';

try {
    $result = $pdo->query($sql);
    if ($result && $result->rowCount() > 0) {
        $rows = $result->fetchAll(PDO::FETCH_ASSOC);
        $row_count = count($rows);
    } else {
        $error_message = "データが見つかりませんでした。";
    }
} catch (PDOException $e) {
    $error_message = "データの取得に失敗しました: " . $e->getMessage();
} finally {
    if ($pdo) {
        $pdo = null;
    }
}
function genderLabel($value)
{
    if ($value === 1)
        return '男性';
    if ($value === 2)
        return '女性';
    return null;
}

function getAgeLabelKey($age)
{
    if ($age < 20)
        return '0';
    if ($age < 30)
        return '1';
    if ($age < 40)
        return '2';
    if ($age < 50)
        return '3';
    if ($age < 60)
        return '4';
    if ($age < 70)
        return '5';
    return '6';
}
$age_labels = [
    '0' => "20歳未満",
    '1' => "20～29歳",
    '2' => "30～39歳",
    '3' => "40～49歳",
    '4' => "50～59歳",
    '5' => "60～69歳",
    '6' => "70歳以上"
];


?>


<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <?php if (!empty($error_message)): ?>
        <p><?php echo htmlspecialchars($error_message); ?></p>
    <?php else: ?>
        <?php $current_row_index = $row_count; ?>
        <?php foreach ($rows as $row): ?>
            <p>No.<?= $current_row_index ?></p>
            <div class="byside">
                <div class="form_row form_style">
                    <div class="form_item2"><strong class="form_item_text">年齢</strong></div>
                    <div class="form_content">
                        <?php
                        $age_key = getAgeLabelKey((int) $row["age"]);
                        $age_text = $age_labels[$age_key];
                        ?>
                        <p><?= htmlspecialchars($age_text) ?></p>


                    </div>
                </div>
                <div class="form_row form_style">
                    <div class="form_item2"><strong class="form_item_text">性別</strong></div>
                    <div class="form_content small_form_content">
                        <p><?= htmlspecialchars(genderLabel((int) $row["gender"])) ?>
                        </p>
                    </div>
                </div>
                <div class="form_row form_style2">
                    <div class="form_item2"><strong class="form_item_text">質問</strong></div>
                    <div class="form_content">
                        <p class="message"><?= nl2br(htmlspecialchars($row["content"])) ?></p>
                    </div>
                </div>
                <?php if (!empty($row["request"])): ?>
                    <div class="form_row form_style2">
                        <div class="form_item2"><strong class="form_item_text">ご要望</strong></div>
                        <div class="form_content">
                            <p class="message"><?= nl2br(htmlspecialchars($row["request"])) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php $current_row_index--; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <br>
    <div id="top"><a href="work.php">メインページに戻る</a></div>
</body>

</html>