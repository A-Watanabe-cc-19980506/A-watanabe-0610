<?php
require_once('db_connect.php');

try {
    // データベースに接続
    $dbh = db_connect();
    //例外処理を投げるようにする（throw）
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //接続状況の確認
    $msg = "MySQL への接続確認が取れました。";
    $sql = 'INSERT INTO question_content(age,gender,question) SELECT age,gender,question FROM contact_info WHERE display_flg=1 ORDER BY id DESC';
    $stmt = $dbh->query($sql);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $isConnect = false;
    $msg = "MySQL への接続に失敗しました。<br>(" . $e->getMessage() . ")";
}

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="work_php.css">
</head>

<body>
    <?php foreach ($result as $key => $column): ?>
        <?php $number = $key + 1; ?>
        <p>NO.<?php echo $number ?></p>
        <!-- 年齢 -->
        <div style="display:flex; width:100%;">
            <div class="form_low" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content small_form_content">
                    <p><?php echo $column['age'] ?></p>
                </div>
            </div>
            <!-- 性別 -->
            <div class="form_low" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content small_form_content">
                    <p><?php echo $column['gender'] ?></p>
                </div>
            </div>
            <!-- お問い合わせ内容 -->
            <div class="form_low" style="border-bottom: solid silver 1px; width: 80%;">
                <div class="form_item" style="width:2.4%;">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_content" style="width: 100%;">
                    <p><?php echo $column['question'] ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <div style="width: 150px; margin: 50px auto;">
        <a href="index.php">メインページに戻る</a>
    </div>
</body>

</html>