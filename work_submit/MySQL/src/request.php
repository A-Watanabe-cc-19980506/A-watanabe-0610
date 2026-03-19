<?php
require_once 'db_connect.php';

try {
    // 公開フラグが1のものだけを取得
    $sql = "SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    exit("エラー: " . $e->getMessage());
}

function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// 変換用配列
$age_options = ["1"=>'20歳未満', "2"=>'20~29歳', "3"=>'30~39歳', "4"=>'40~49歳', "5"=>'50~59歳', "6"=>'60~69歳', "7"=>'70歳以上'];
$gender_options = [1 => '男性', 2 => '女性'];

$total_count = count($results);
?>

<html>
<head>
    <title>お問い合わせ一覧</title>
    <link rel="stylesheet" href="work4.css">
</head>
<body>
    <?php if (!empty($results)): ?>
        <?php 
        // 全件数を初期値にする
        $display_no = $total_count; 
        ?>
        <?php foreach ($results as $row): ?>
            <!-- No.表示 -->
            <p class="post_no">No.<?php echo $display_no; ?></p>
            <!-- 年齢 -->
                <div style="display: flex; width: 100%;">
                    <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                        <div class="form_item">
                            <strong class="form_item_text">年齢</strong>
                        </div>
                        <div class="form_content samll_form_content">
                            <a><?php echo h($age_options[$row['age']] ?? ''); ?></a>
                        </div>
                    </div>
                    <!-- 性別 -->
                    <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class="form_content samll_form_content">
                            <a><?php echo h($gender_options[$row['gender']] ?? ''); ?></a>
                        </div>
                    </div>
                    <!-- 質問 -->
                    <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
                        <div class="form_item" style="width:2.4%;">
                            <strong class="form_item_text">質問</strong>
                        </div>
                        <div class="form_content" style="width:100%;">  
                            <a class="long_text">
                                <?php echo nl2br(h($row['question'] ?? '')); ?></a>
                            </div>    
                        </div>
                    </div>
            </div>
            <?php 
            $display_no--; 
            ?>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
    <div style="width: 150px; margin: 50px auto;" >  
        <a href="index.php">メインページに戻る</a>
    </div>
</body>
</html>