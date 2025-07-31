<?php
    //DB接続専用ファイルを読み込む
    require_once 'db.php';
    $PDO = getDbConnection();

    //SQL文 'display_flg = 1'のみ降順で'id, age, gender, question'を取得
    $sql = "SELECT id, age, gender, question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
    //queryで実行 結果セットを$sthに代入
    $sth = $PDO -> query($sql);
    //結果セットから配列を取得
    $list = $sth -> fetchAll(PDO::FETCH_ASSOC);
    
    //年齢リスト($age_list)
    $age_list = [
        1 => '20歳未満',
        2 => '20~29歳',
        3 => '30~39歳',
        4 => '40~49歳',
        5 => '50~59歳',
        6 => '60~69歳',
        7 => '70歳以上'
    ];
    $gender_list = [
        1 => "男性",
        2 => "女性"
    ];
?>
<html>
    <head>
        <title>お問い合わせ一覧画面</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="work_list.css">
    </head>
    <body>
        <!-- ループ処理・表示 -->
        <?php foreach ($list as $value): ?>
            <p> No. <?= $value['id'] ?></p>
            <div class="list_box">
                <!-- 年齢 -->
                <div class="form_row style_row">
                    <div class="form_item">
                        <strong class="item_text">年齢</strong>
                    </div>
                    <div class="form_content form_text">
                        <?= $age_list[$value['age']]; ?>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row style_row">
                    <div class="form_item">
                        <strong class="item_text">性別</strong>
                    </div>
                    <div class="form_content form_text">
                        <?= $gender_list[$value['gender']]; ?>
                    </div>
                </div>
                <!-- 質問 -->
                <div class="form_row question_row">
                    <div class="form_item" style="width:2.4%;">
                        <strong class="item_text">質問</strong>
                    </div>
                    <div class="form_content" style="width:100%;">
                        <p class="long_text">
                            <?= $value['question']; ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <div style = "width: 150px; margin:50px auto;">
            <a href="http://localhost:8080/mysql/work_index.php">メインページに戻る</a>
        </div>
    </body>
</html>