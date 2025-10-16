<?php
    require_once 'work_db.php';

    try {
        $stmt = $pdo->prepare("SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC");
        $stmt->execute();
        $aspiration = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die('データ取得に失敗しました: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES));
    }
    
    $age = [
        '1' => '20歳未満',
        '2' => '20~29歳',
        '3' => '30~39歳',
        '4' => '40~49歳',
        '5' => '50~59歳',
        '6' => '60~69歳',
        '7' => '70歳以上'
    ];

    $gender = [
        1 => '男性',
        2 => '女性'
    ];
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ一覧</title>
        <link rel="stylesheet" href="css/work_aspiration_list.css">
        <!--スマホ等の画面読み込み-->
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>

    <body>
        <!--データが空の場合-->
        <?php if (empty($aspiration)): ?>
            <p>お問い合わせデータがありません</p>
        <?php else: ?>

            <!--データがある場合-->
            <!--カウント-->
            <?php $number = count($aspiration); ?>

            <?php foreach ($aspiration as $inquiry): ?>
                <p>No.<?= $number ?></p>
                
                <div class="aspirations_all">
                    <!--年齢-->
                    <div class="aspirations_div">
                        <div class="age_labels_div">
                            <strong class="aspirations_label">年齢</strong>
                        </div>
                        <div class="aspirations_text_div">
                            <p class="aspirations_text"><?= htmlspecialchars($age[$inquiry["age"]], ENT_QUOTES) ?></p>
                        </div>
                    </div>

                    <!--性別-->
                    <div class="aspirations_div">
                        <div class="gender_labels_div">
                            <strong class="aspirations_label">性別</strong>
                        </div>
                        <div class="aspirations_text_div">
                            <p class="aspirations_text"><?= htmlspecialchars($gender[$inquiry["gender"]], ENT_QUOTES) ?></p>
                        </div>
                    </div>

                    <!--質問-->
                    <div class="question_div">
                        <div class="question_label_div">
                            <strong class="aspirations_label">質問</strong>
                        </div>
                        <div class="question_text_div">
                            <p class="question_text"><?= nl2br(htmlspecialchars($inquiry['question'], ENT_QUOTES)) ?></p>
                        </div>
                    </div>
                </div>
                
                <?php $number--; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="return_link_div">
            <a href="work_main.php">メインページに戻る</a>
        </div>
    </body>
</html>