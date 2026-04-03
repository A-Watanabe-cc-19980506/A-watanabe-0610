<?php
require_once 'PDO.php'; 

try {

    $sql = "SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
    $stmt = $dbh->query($sql);
    $results = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "データベース接続に失敗しました";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <?php if (!empty($results)): ?>
        <?php 
        $count = count($results); 
        ?>
        <?php foreach ($results as $row): ?>
            <p>No.<?php echo $count--; ?></p>

            <div style="display: flex; width: 100%;">
                <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                    <div class="form_item">
                        <strong class="form_item_text">年齢</strong>
                    </div>
                  <div class="form_content samll_form_content" style="text-align: center;">
                        <p>
                            <?php
                            switch ($row['age']) {
                                case 1: echo '20歳未満'; break;
                                case 2: echo '20~29歳'; break;
                                case 3: echo '30~39歳'; break;
                                case 4: echo '40~49歳'; break;
                                case 5: echo '50~59歳'; break;
                                case 6: echo '60~69歳'; break;
                                case 7: echo '70歳以上'; break;
                                default: echo '不明'; break;
                            }
                            ?>
                        </p>
                    </div>
                </div>

                <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content samll_form_content" style="text-align: center;">
                        <p><?php echo ($row['gender'] == 1) ? '男性' : '女性'; ?></p>
                    </div>
                </div>

                <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
                    <div class="form_item" style="width:2.4%;">
                        <strong class="form_item_text">質問</strong>
                    </div>
                    <div class="form_content" style="width:100%;">
                        <p class="long_text"><?php echo nl2br(htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8')); ?></p>
                    </div>
                </div>
            </div><?php endforeach; ?>
    <?php else: ?>
    <?php endif; ?>

    <div style="width: 150px; margin: 50px auto;">  
        <a href="work.php">メインページに戻る</a>
    </div>
</body>
</html>