<?php
    //ダミー連想配列
    $user = [
        0 => [
            'no' => 1,
            'age' => 1,
            'gender' => '女性',
            'question' => 'サンプル１'
        ],
        1 => [
            'no' => 2,
            'age' => 3,
            'gender' => '男性',
            'question' => 'サンプル２'
        ],
        2 => [
            'no' => 3,
            'age' => 6,
            'gender' => '女性',
            'question' => 'サンプル３'
        ]
    ];
    
    //年齢リスト(age_list)
    $age_list = [
        1 => '20歳未満',
        2 => '20~29歳',
        3 => '30~39歳',
        4 => '40~49歳',
        5 => '50~59歳',
        6 => '60~69歳',
        7 => '70歳以上'
    ];
?>
<html>
    <head>
        <title>お問い合わせ一覧画面</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../MySQL/work_list.css">
    </head>
    <body>
        <!-- ダミーループ処理 -->
        <?php foreach ($user as $list => $value): ?>
            <p> No. <?= $value['no']; ?> </p>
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
                        <?= $value['gender']; ?>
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