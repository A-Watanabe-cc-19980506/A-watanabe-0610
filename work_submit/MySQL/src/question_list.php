<html>

<head>
    <meta charset="utf-8">
    <title>お問い合わせ一覧画面</title>
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <?php
    require_once 'pdo.php';
    $sql = 'SELECT *, ROW_NUMBER() OVER(ORDER BY id ASC) AS Num FROM contact_info WHERE display_flg=true ORDER BY Num DESC';
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbh->query($sql);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <?php foreach ($result as $colum):
        $text_age = array("20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上");
        $text_gender = array("男性", "女性");
        $age = $colum['age'];
        $gender = $colum['gender'];
        ?>
        <p>No.<?php echo $colum['Num']; ?></p>
        <div style="display: flex; width: 100%">
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_contetn small_form_content">
                    <p><?php echo $text_age[$age - 1]; ?></p>
                </div>
            </div>
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_contetn small_form_content">
                    <p><?php echo $text_gender[$gender - 1]; ?></p>
                </div>
            </div>
            <div class="form_row" style="border-bottom: solid silver 1px; width: 80%">
                <div class="form_item" style="width:2.4%">
                    <strong class="form_item_text">質問</strong>
                </div>
                <div class="form_contetn" style="width:100%">
                    <p class="long_text"><?php echo $colum['question']; ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <div style="width: 150px; margin: 50px auto;">
        <a href="./work.php">メインページに戻る</a>
    </div>
</body>

</html>