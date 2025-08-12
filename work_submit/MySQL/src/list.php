<?php
require_once 'pdo.php';
$age_number = [
    "1" => "20歳未満", 
    "2" => "20~29歳", 
    "3" => "30~39歳",
    "4" => "40~49歳", 
    "5" => "50~59歳", 
    "6" => "60~69歳", 
    "7" => "70歳以上"
];
$gender_number = [
    "1" => "男性", 
    "2" => "女性"];
try {
    $stmt = $pdo->query(
        "SELECT id, age, gender, question
         FROM contact_info
         WHERE display_flg=1
         ORDER BY id DESC"
    );
    $raw_contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "データ取得に失敗しました: " . htmlspecialchars($e->getMessage());
    exit();
}

$contacts = [];
foreach ($raw_contacts as $row) {
    $contacts[] = [
        'id' => $row['id'],
        'age' => $row['age'],
        'gender' => $row['gender'],
        'question' => $row['question']
    ];
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせ一覧</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <? $no = count($contacts);
    foreach ($contacts as $contact):
    ?>
    <p>No.<?= $no ?></p>
    <div class="form_list_main">
        <div class="form_row form_row_list">
            <div class="form_item">
                <strong class="form_item_text form_item_text_list">年齢</strong>
            </div>
            <div class="form_content_right small_form_content">
                <p><?= htmlspecialchars($age_number[$contact['age']] ?? '不明') ?></p>
            </div>
        </div>
        <div class="form_row form_row_list">
            <div class="form_item">
                <strong class="form_item_text form_item_text_list">性別</strong>
            </div>
            <div class="form_content_right small_form_content">
                <p><?= htmlspecialchars($gender_number[$contact['gender']] ?? '不明') ?></p>
            </div>
        </div>
        <div class="form_row form_row_list_last">
            <div class="form_item form_item_last">
                <strong class="form_item_text form_item_text_list">質問</strong>
            </div>
            <div class="form_content_right form_content_list">
                <p class="long_text"><?= nl2br(htmlspecialchars($contact['question'])) ?></p>
            </div>
        </div>
    </div>
    <?php
    $no--;
    endforeach;
    ?>

    <div style="width: 150px; margin: 50px auto;">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>
</html>
