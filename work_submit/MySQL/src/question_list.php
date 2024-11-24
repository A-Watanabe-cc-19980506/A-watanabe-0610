<html>
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ 一覧画面</title>
        <link rel="stylesheet" href="./css/question_list.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <?php
        require "db_connect.php";

        $sql = 'SELECT age, gender, question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC';
        $stmt = $pdo->query($sql);

        $total = $stmt->rowCount();
        $age_list = array(1 => '20歳未満', '20~29歳', '30~39歳', '40~49歳', '50~59歳', '60~69歳', '70歳以上');
        $gender_list = array(1 => '男性', '女性');

        foreach($stmt as $record): ?>

        <p>No.<?php echo $total; ?></p>
        <table>
            <tr>
                <th>年齢</th>
                <td>
                    <p class="rec_txt"><?php echo $age_list[$record['age']]; ?>
                </td>
                <th>性別</th>
                <td>
                <p class="rec_txt"><?php echo $gender_list[$record['gender']]; ?>
                </td>
                <th>質問</th>
                <td class='wide'><?php echo $record['question']; ?></td>
            </tr>
        </table>
        <?php 
        $total--;
        endforeach;
        ?>
        <div>
            <a href="index.php">メインページに戻る</a>
        </div>
    </body>
</html>