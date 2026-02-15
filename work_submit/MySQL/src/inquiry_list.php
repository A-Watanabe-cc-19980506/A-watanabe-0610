<?php
    require_once __DIR__ . '/db_conect.php';

    $sql = "SELECT id, age, gender, question
            FROM users
            WHERE display_flg = 1
            ORDER BY id DESC";

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();

    $ageOption = [
        "1" => '20歳未満',
        "2" => '20~29歳',
        "3" => '30~39歳',
        "4" => '40~49歳',
        "5" => '50~59歳',
        "6" => '60~69歳',
        "7" => '70歳以上'
    ];

    $genderOption = [
        1 => '男性',
        2 => '女性'
    ];
?>

<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>お問い合わせ一覧</title>
    <link rel="stylesheet" href="inquiry_list.css">
    </head>
<body>
    <?php 
        if (empty($rows)): ?>
            <p>お問い合わせデータがありません</p>
        <?php else: ?>
            <?php $num = count($rows);?>
            <?php foreach ($rows as $inquiry): ?>
                <p>No.<?= $num ?></p>
                <div class="aspirations_all">
                    <div class="aspirations_div">
                        <div class="age_labels_div">
                            <strong class="aspirations_label">年齢</strong>
                        </div>
                        <div class="aspirations_text_div">
                            <p class="aspirations_text"><?= htmlspecialchars($ageOption[$inquiry["age"]], ENT_QUOTES) ?></p>
                        </div>
                    </div>
                    <div class="aspirations_div">
                        <div class="gender_labels_div">
                            <strong class="aspirations_label">性別</strong>
                        </div>
                        <div class="aspirations_text_div">
                            <p class="aspirations_text"><?= htmlspecialchars($genderOption[$inquiry["gender"]], ENT_QUOTES) ?></p>
                        </div>
                    </div>
                    <div class="question_div">
                        <div class="question_label_div">
                            <strong class="aspirations_label">質問</strong>
                        </div>
                        <div class="question_text_div">
                            <p class="question_text"><?= nl2br(htmlspecialchars($inquiry['question'], ENT_QUOTES)) ?></p>
                        </div>
                    </div>
                </div>
                        
                <?php $num--; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <div  class="return_link_div">
            <a href="index.php">メインページへ</a>
        </div>
</body>
</html>