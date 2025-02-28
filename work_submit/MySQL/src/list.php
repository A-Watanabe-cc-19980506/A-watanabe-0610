<?php
    session_start();
    require 'db_connection.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>お問い合わせ一覧画面</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="list.css">
    </head>
    <body>
        <?php
            $sql = "SELECT COALESCE(age, 0) AS age, gender, question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
            $stmt = $pdo -> prepare($sql);
            $stmt -> execute();
            $total = $stmt -> rowCount();
            while ($row = $stmt -> fetch(PDO::FETCH_ASSOC)){
        ?>        
        <p>No.<?php echo $total--; ?></p>
        <table>
            <tr>
                <th>年齢</th>
                <td class="text">
                    <p>
                        <?php
                            $age = intval($row['age']);
                            $array_age = [
                                0 => '20歳未満',
                                1 => '20~29歳',
                                2 => '30~39歳',
                                3 => '40~49歳',
                                4 => '50~59歳',
                                5 => '60~69歳',
                                6 => '70歳以上'
                            ];
                            echo isset($array_age[$age]) ? $array_age[$age] : '年齢不明';
                        ?>
                    </p>
                </td>
                <th>性別</th>
                <td class="text">
                    <p>
                    <?php
                        if ($row['gender'] === '1') {
                            echo '男性';
                        } else {
                            echo '女性';
                        }
                      ?>
                    </p>
                </td>
                <th>質問</th>
                <td class="question">
                    <p><?php echo htmlspecialchars ($row['question'], ENT_QUOTES, 'UTF-8'); ?></p>
                </td>
            </tr>
        </table>
        <?php } ?>
        <div>
            <a href="work.php">メインページに戻る</a>
        </div>
    </body>
</html>