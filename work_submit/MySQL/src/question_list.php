<?php
session_start();
require_once __DIR__ . '/db_connect.php';

try {

    $stmt = $pdo->prepare("SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC");
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    exit('DBエラー：' . $e->getMessage());
}
// 年齢マッピング
$ageMap = [
    "1" => "20歳未満",
    "2" => "20〜29歳",
    "3" => "30〜39歳",
    "4" => "40〜49歳",
    "5" => "50〜59歳",
    "6" => "60〜69歳",
    "7" => "70〜79歳",
    "8" => "80歳以上",
];

// 性別マッピング
$genderMap = [
    "1" => "男性",
    "2" => "女性"
];
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <title>お問い合わせ 一覧画面</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <?php foreach ($contacts as $contact): ?>
        <!-- NO. -->
        <p>NO.<?php echo htmlspecialchars($contact['id']); ?></p>
        <div class="list">
            <!-- 年齢 -->
            <div class="form_row list_row">
                <div class="form_item list_row ">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content samll_form_content">
                    <?php
                    echo isset($ageMap[(int) $contact['age']]) ? $ageMap[(int) $contact['age']] : htmlspecialchars($c['age']);
                    ?>
                </div>
            </div>

            <!-- 性別 -->
            <div class="form_row list_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content samll_form_content">
                    <?php
                    echo isset($genderMap[(int) $contact['gender']]) ? $genderMap[(int) $contact['gender']] : '';
                    ?>
                </div>
            </div>

            <!-- 質問 -->
            <div class="form_row list_content">
                <div class="form_item list_content_item">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content list_content_content">
                    <p class="long_text"><?php echo nl2br(htmlspecialchars($contact['content'])); ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="list_buck">
        <a href="index.php">メインページに戻る</a>
    </div>

</body>

</html>