<?php
session_start(); 
require '../db_connect.php'; 
$results = [];

try {
    
    $sql = 'SELECT id, name, age, gender, message, request, publish FROM inquiries WHERE publish = 1 ORDER BY id DESC'; 
    
    $stmt = $pdo->query($sql); 
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    
    echo "<h1>データベースエラーが発生しました。</h1>";
    echo "<p>一覧データの取得中に問題が発生しました。</p>";
    echo "<p><strong>エラーメッセージ:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>エラーコード:</strong> " . htmlspecialchars($e->getCode()) . "</p>";
    
    if (isset($stmt) && $stmt instanceof PDOStatement) {
        echo "<p>SQLステート: " . htmlspecialchars($stmt->errorCode()) . "</p>"; 
        echo "<p>エラー詳細:</p><pre>";
        print_r($stmt->errorInfo()); 
        echo "</pre>";
    }
    echo "<p><a href='index.php'>メインページに戻る</a></p>";
    exit; 
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="list.css"> 
</head>
<body>
    <div class="contact-list-container">
        <?php if (empty($results)): ?>
            <p style="text-align: center; ">まだ公開されたお問い合わせはありません。</p>
        <?php else: ?>
            <?php
            $dynamic_data_count = count($results);
            $counter = $dynamic_data_count + 1; 
            ?>

            <?php foreach ($results as $row): ?>
                <div class="contact-item-wrapper">
                    <p class="item-number">NO.<?= $counter ?></p>
                </div>  
                <div class="contact-flex-container" style="display: flex; width: 100%;">
                    <div class="form_row age-gender" style="border-bottom: solid silver 1px; width: 10%;">
                        <div class="form_item">
                            <strong class="form_item_text">年齢</strong>
                        </div>
                        <div class="form_content samll_form_content">
                            <p><?= htmlspecialchars($row['age']) ?></p>
                        </div>
                    </div>
                    <div class="form_row age-gender" style="border-bottom: solid silver 1px; width: 10%;">
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class="form_content samll_form_content">
                            <p><?= htmlspecialchars($row['gender'] === '0' ? '男性' : '女性') ?></p>
                        </div>
                    </div>
                    <div class="form_row question" style="border-bottom: solid silver 1px; width: 80%;">
                        <div class="form_item" style="width: 2.4%;">
                            <strong class="form_item_text">質問</strong>
                        </div>
                        <div class="form_content" style="width:100%;border-right: 1px solid silver;">
                            <p class="long_text"><?= nl2br(htmlspecialchars($row['message'])) ?></p>
                        </div>
                    </div>
                </div>
                <?php if (!empty($row['request'])): ?>
                        <?php endif; ?>
                    </div></div><?php
                $counter--; 
            endforeach; 
            ?>
        <?php endif; ?>


        <div class="contact-item-wrapper">
            <div class="item-number">NO.1</div> 
            <div class="contact-flex-container" style="display: flex; width: 100%;">
                <div class="form_row age-gender" style="border-bottom: solid silver 1px; width: 10%;">
                    <div class="form_item">
                        <strong class="form_item_text">年齢</strong>
                    </div>
                    <div class="form_content samll_form_content">
                        <p>20歳未満</p>
                    </div>
                </div>
                <div class="form_row age-gender" style="border-bottom: solid silver 1px; width: 10%;">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content samll_form_content">
                        <p>女性</p>
                    </div>
                </div>
                <div class="form_row question" style="border-bottom: solid silver 1px; width: 80%;">
                    <div class="form_item" style="width: 2.4%;">
                        <strong class="form_item_text">質問</strong>
                    </div>
                    <div class="form_content" style="width:100%;border-right: 1px solid silver;">
                        <p class="long_text">あ</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-page-link-container">  
            <a href="index.php">メインページに戻る</a>
        </div>
    </div>
</body>
</html>