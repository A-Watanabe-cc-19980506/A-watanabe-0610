<?php
session_start();
    // PDO接続
    $dsn = 'mysql:host=db;dbname=detabase;charset=utf8mb4';
    $user = 'root';
    $password = 'password';

    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $sql = "SELECT age, gender, question 
    FROM contact_info 
    WHERE display_flg = 1 
    ORDER BY id DESC";

    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<html>
    <head>
        <title>お問い合わせ 一覧画面</title>
        <link rel="stylesheet" href="MySQL_work.css">
    </head>
    <body>
        <?php $no = count($results); ?>
        <?php foreach ($results as $row): ?>
            <p>No.<?= $no-- ?></p>
            <div class="record_box">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">年齢</strong>
                    </div>
                    <div class="form_content samll_form_content">
                    <?php
                    if ($row['age'] == 1) {
                        echo '20歳未満';
                    } elseif ($row['age'] == 2) {
                        echo '20歳〜29歳';
                    } elseif ($row['age'] == 3) {
                        echo '30歳〜39歳';
                    } elseif ($row['age'] == 4) {
                        echo '40歳〜49歳';
                    } elseif ($row['age'] == 5) {
                        echo '50歳〜59歳';
                    } elseif ($row['age'] == 6) {
                        echo '60歳〜69歳';
                    } elseif ($row['age'] == 7) {
                        echo '70歳以上';
                    } else {
                        echo '';
                    }
                    ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content samll_form_content">
                    <?php 
                    if ($row['gender'] == 1) {
                        echo '男性';
                        }elseif ($row['gender'] == 2) {
                        echo '女性';
                        }else {
                        echo '';
                        }
                    ?>
                    </div>
                </div>
                <div class="form_row2">
                    <div class="form_item form_item2">
                        <strong class="form_item_text">質問</strong>
                    </div>
                    <div class="form_content2">
                        <p class="long_text"><?= htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8') ?></p>                </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="back_main">
        <p><a href="MySQL_work.php">メインページに戻る</a></p>
        </div>
    </body>
</html>