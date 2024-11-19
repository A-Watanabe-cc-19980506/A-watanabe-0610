<?php
session_start();

require 'db_connect.php';

$sql = "SELECT * FROM contact_info 
    WHERE display_flg = 1
    ORDER BY id DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    // 取得したレコードを配列として格納
    $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($inquiries) === 0) {
        echo '表示可能な問い合わせ内容はありません。';
        echo '<div style="width: 150px; margin: 50px auto;">
                <a href="work.php">メインページへ戻る</a>
              </div>';
        exit;
    }
} catch (PDOException $e) {
    echo 'データベース接続エラー: ' . $e->getMessage();
    exit;
}

?>

<html>
<head>
    <meta charset="utf-8">
    <title>お問い合わせ一覧画面</title>
    <link rel="stylesheet" href="./work.css">
</head>
<body>
        <?php 
            //お問い合わせ内容に振る番号を定義
            $counter = count($inquiries); 
        
            foreach ($inquiries as $inquiry): 
            //age,genderの番号を項目内容へ変換する
            $ageLabel = array (
                "20歳未満" => 1,
                "20~29歳" => 2,
                "30~39歳" => 3,
                "40~49歳" => 4,
                "50~59歳" => 5,
                "60~69歳" => 6,
                "70歳以上" => 7
            );
            $selectedLabelAge = array_search($inquiry['age'], $ageLabel);

            $genderLabel = array (
                "男性" => 1,
                "女性" => 2
            );
            $selectedLabelGender = array_search($inquiry['gender'], $genderLabel);

        ?>
            <p><?php echo "No.".$counter--; ?></p>
            <div style="display: flex; width: 100%;">
            <!--ご年齢-->
                <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                    <div class="form_item">
                        <strong class="form_item_text">年齢</strong>
                    </div>
                    <div class="form_content" style="display: flex; align-items: center; justify-content: center;">
                        <p>
                            <?php echo $selectedLabelAge;?>
                        </p>
                    </div>
                </div>
            <!--性別-->
                <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content" style="display: flex; align-items: center; justify-content: center;">
                        <p>
                            <?php echo $selectedLabelGender;?>
                        </p>
                    </div>
                </div>
            <!-- 問い合わせ -->
                <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
                    <div class="form_item" style="width:2.4%;">
                        <strong class="form_item_text">質問</strong>
                    </div>
                    <div class="form_content" style="width:100%;">
                        <p>
                            <?php echo htmlspecialchars($inquiry['question']);?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <div style="width: 150px; margin: 50px auto;">
            <a href="work.php">メインページへ戻る</a>
        </div>
</body>
</html>