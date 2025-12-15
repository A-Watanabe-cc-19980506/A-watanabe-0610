<?php
require_once 'db_connect.php';

$sql = "SELECT id, name, age, gender, question 
        FROM contact_info
        WHERE display_flg = 1
        ORDER BY id DESC";

$stmt = $pdo->query($sql);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ages = [
    1 => '20歳未満',
    2 => '20～29歳',
    3 => '30～39歳',
    4 => '40～49歳',
    5 => '50～59歳',
    6 => '60～69歳',
    7 => '70～79歳',
];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせ一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>

    <?php 
    if (empty($results)): ?>
        <p>公開されているお問い合わせはありません。</p>
    <?php else: ?>

   <?php $no = count($results); ?>  

    <?php foreach ($results as $row): ?>
        <p>NO.<?php echo $no--; ?></p>

    <div class="link-form">
        <div class="form-row">
            <div class="form-block small-block">
                <div class="form-item">
                    <strong class="form-item-text">年齢</strong>
                </div>
                <div class="form-content smoll-form-content">
                    <p><?php echo htmlspecialchars($ages[$row['age']], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </div>

            <div class="form-block small-block">
                <div class="form-item">
                    <strong class="form-item-text">性別</strong>
                </div>
                <div class="form-content smoll-form-content">
                    <p><?php echo ($row['gender'] == 1) ? "男性" : "女性"; ?></p>
                </div>
            </div>

            <div class="form-block large-block">
                <div class="form-item">
                    <strong class="form-item-text">質問</strong>
                </div>
                <div class="form-content">
                    <p class="long-text"><?php echo nl2br(htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8')); ?></p>
                </div>
            </div>

        </div>
    </div>

    <?php endforeach; ?>
    <?php endif; ?>

    <div class="back-link">
        <a href="index.php">トップページに戻る</a>
    </div>
</body>
</html>