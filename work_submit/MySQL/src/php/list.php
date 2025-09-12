<?php
// DB接続ファイルを読み込む
require_once('db_connect.php');
require_once('functions.php');

try {
    // 公開設定が1のレコードをIDの降順で取得
    $sql = "SELECT id, age, gender, question, request, display_flg FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo 'エラー: ' . escapeHtml($e->getMessage());
    exit;
}

// 年齢と性別の表示用配列
$age_labels = [
    1 => '20歳未満',
    2 => '20歳~29歳',
    3 => '30歳~39歳',
    4 => '40歳~49歳',
    5 => '50歳~59歳',
    6 => '60歳~69歳',
    7 => '70歳以上'
];
$gender_labels = [
    '1' => '男性',
    '2' => '女性'
];
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>お問い合わせ一覧</title>
    <link rel="stylesheet" href="submit.css">
</head>

<body>

    <?php foreach ($inquiries as $inquiry): ?>
        <p>No.<?= escapeHtml($inquiry['id']) ?></p>
        <div style="display: flex; width: 100%;">
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content samll_form_content">
                    <p><?= escapeHtml($age_labels[$inquiry['age']]) ?></p>
                </div>
            </div>

            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content samll_form_content">
                    <p><?= escapeHtml($gender_labels[$inquiry['gender']] ?? '未回答') ?></p>
                </div>
            </div>

            <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
                <div class="form_item" style="width:2.4%;">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content" style="width:100%;">
                    <p class="long_text"><?= nl2br(escapeHtml($inquiry['question'])) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <div>
        <a href="work.php">メインページに戻る</a>
    </div>

</body>

</html>