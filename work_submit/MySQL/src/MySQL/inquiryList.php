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
?>

<html lang="ja">

<head> <meta charset="UTF-8">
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
                        <p><?= htmlspecialchars($row["age"]) ?></p>
                    </div>
                </div>
                <div class="form_row form_style">
                    <div class="form_item2"><strong class="form_item_text">性別</strong></div>
                    <div class="form_content small_form_content">
                        <p><?= htmlspecialchars($row["gender"]) ?></p>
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