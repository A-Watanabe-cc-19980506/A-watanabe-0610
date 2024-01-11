<?php
// セッションの利用を開始
session_start();

try {
    $dsn = 'mysql:dbname=database;host=db;charset=utf8';
    $user = 'root';
    $password = 'password';

    // データベースに接続
    $PDO = new PDO($dsn, $user, $password);
    $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // inquiry_list テーブルから display_flg が '1' のデータを取得
    $sql = "SELECT * FROM inquiry_list WHERE display_flg = '1'";
    $stmt = $PDO->query($sql);
    
    // 取得したデータを連想配列として取得
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // データベース接続を閉じる
    $PDO = null;
} catch (PDOException $e) {
    // データベース接続エラー時の処理
    exit('データベースに接続できませんでした。' . $e->getMessage());
}

// 年齢データの配列
$age_array = [
    "1" => "20歳未満",
    "2" => "20~29歳",
    "3" => "30~39歳",
    "4" => "40~49歳",
    "5" => "50~59歳",
    "6" => "60~69歳",
    "7" => "70歳以上"
];

// 性別データの配列
$gender_array=[
    "1"=> "男性",
    "2"=> "女性",
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <?php $num = 1;?>
        <?php foreach($data as $item):?>
        <p>
            No.<?php echo $num++;?>
        </p>
            <div style="display: flex; width: 100%;">
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
            <div class="form_item">
                <strong class="form_item_text">年齢</strong>
            </div>
            <div class="form_content" style="border-right: none; display:flex; align-items: center;">
                <p class="" style="font-size: 12px;">
                <?php echo $age_array[$item["age"]];?>
                </p>
            </div>
            </div>
    
            <!-- 性別 -->
            <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
            <div class="form_item">
                <strong class="form_item_text">性別</strong>
            </div>
            <div class="form_content" style="border-right: none;">
                <p class="">
                <?php echo $gender_array[$item["gender"]];?>
                </p>
            </div>
            </div>

        <!-- 質問 -->
        <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
            <div class="form_item" style="width:2.4%;">
            <strong class="form_item_text">質問</strong>
            </div>
            <div class="form_content" style="width:100%;">
            <p class="">
            <?php echo $item["question"]?>
            </p>
            </div>
        </div>
        </div>
        <?php endforeach;?>
    <div class="back_link">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>
</html>