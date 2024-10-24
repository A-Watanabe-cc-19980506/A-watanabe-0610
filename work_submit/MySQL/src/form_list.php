<?php
session_start();
require 'database.php';
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <link rel="stylesheet" href="./form_list.css">
    <title>お問い合わせ一覧画面</title>
</head>

<body>
    <main>
        <?php
        $count = 1;
        // データを取得
        $sql = "SELECT id,age,gender,question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
        // pdoにSQL文を渡す
        $stmt = $pdo->prepare($sql);
        // ステートメント実行
        $stmt->execute();
        // データの総数を取得
        $totalRecords = $stmt->rowCount();
        // 取得したデータをfetchに入れる
        while ($record = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <!-- 取得したデータの表示 -->
            <div class="number">
                <!-- No.〜 -->
                <p><?php echo 'No.' . $totalRecords--; ?></p>
            </div>
            <!-- 年齢、性別、質問の一覧表 -->
            <div id="form_contents">
                <!-- 年齢 -->
                <div class="list_topic">
                    <div class="category_list"><strong>年齢</strong></div>
                    <div class="answer list_data">
                        <p>
                            <?php
                            $age = $record['age'];
                            $ageOption = [
                                0 => '20歳未満',
                                1 => '20~29歳',
                                2 => '30~39歳',
                                3 => '40~49歳',
                                4 => '50~59歳',
                                5 => '60~69歳',
                                6 => '70歳以上'
                            ];
                            echo $ageOption[$age];
                            ?>
                        </p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="list_topic">
                    <div class="category_list"><strong>性別</strong></div>
                    <div class="answer list_data">
                        <p>
                            <?php
                            if ($record['gender'] === 1) {
                                echo '男性';
                            } else {
                                echo '女性';
                            }
                            ?>
                        </p>
                    </div>
                </div>
                <!-- 質問 -->
                <div class="list_topic question">
                    <div class="category_list topic_question"><strong>質問</strong></div>
                    <div class="answer list_question">
                        <p class="question_text"><?php
                                                    echo htmlspecialchars($record['question'], ENT_QUOTES, 'UTF-8');
                                                    ?></p>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
        <!-- メインページに戻る -->
        <div class="back">
            <a href="./work.php">メインページに戻る</a>
        </div>
    </main>
</body>

</html>