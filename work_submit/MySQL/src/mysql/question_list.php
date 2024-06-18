<?php
    require_once ('db_connect.php');

    try {
        $dbh = db_connect();

        $dbh->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT age, gender, question  FROM contact_info WHERE display_fig = 1 ORDER BY id DESC;";

        $sql_count ="SELECT COUNT(id) FROM contact_info WHERE display_fig = 1;";

        $stmt = $dbh->prepare($sql);

        $stmt_count = $dbh->prepare($sql_count);
        
        $stmt -> execute();

        $stmt_count -> execute();

        $count = $stmt_count ->fetchColumn();

        $dbh = null;

    } catch (PDOException $e) {
        header('Content-Type: text/plain; charset=UTF-8', true, 500);
        exit($e->getMessage());
    }

    $age = [
        0 => '20歳未満',
        1 => '20～29歳',
        2 => '30～39歳',
        3 => '40～49歳',
        4 => '50～59歳',
        5 => '60～69歳',
        6 => '70歳以上'
    ];

    $gender = [
        0 => '男性',
        1 => '女性'
    ];
?>

<html>
    <head>
        <title>お問い合わせ 一覧画面</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0" >
        <link rel="stylesheet" href="question_list.css">
    </head>
    <body>
        <?php 
            foreach ($stmt as $record) : 
        ?>
        <p class="font_Meiryo">No.<?php echo $count; ?></p>
            <div class="list">
                <div class="list_item">
                    <div class="list_head">
                        <div class="list_content "><strong>年齢</strong></div>
                    </div>
                    <div class="list_body font_Meiryo">
                        <?php  echo $age[$record['age']] ?>
                    </div>
                </div>
                <div class="list_item">
                    <div class="list_head"><strong>性別</strong></div>
                    <div class="list_body font_Meiryo">
                        <?php echo $gender[$record['gender']] ?>
                    </div>
                </div>
                <div class="list_que">
                    <div class="list_que_head"><strong>質問</strong></div>
                    <div class="font_Meiryo list_que_body">
                        <?php echo $record['question'] ?>
                    </div>
                </div>
            </div>
        <?php 
            $count = $count - 1;
            endforeach; 
        ?>
        <div class="back_main_div">
            <a class="back_main font_Meiryo" href="index.php">メインページに戻る</a>
        </div>
    </body>