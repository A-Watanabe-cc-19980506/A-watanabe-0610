<?php 
$age_data = [];
for ($i = 0;$i < 7;$i++){
  $age_data[] = $i;
}
$age_data[0] = '20歳未満';
for ($i = 3; $i < 8; $i++) {
  $age_data[$i-2] = ($i-1).'0~'.($i-1).'9歳';
}
$age_data[6] = '70歳以上';

require "dbc.php";

$sql = 'SELECT ROW_NUMBER () OVER(ORDER BY question DESC) AS number,age,gender,question FROM contact_info WHERE display_flg = 1 ORDER BY number DESC;';
$stmt = $dbh->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<html>
    <head>
        <title>お問い合せ一覧画面</title>
        <link rel="stylesheet" href="request.css">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body class="box">
        <?php foreach($result as $column):?>
            <div class="index_number">No.<?php echo $column['number']?></div>
            <table class="request_list"  cellpadding="0" cellspacing="0">
                <tr>
                    <th class="request_head">年齢</th>
                    <td class="request_body"><?php echo $age_data[$column['age']]?></td>
                    <th class="request_head">性別</th>
                    <td class="request_body">
                        <?php if($column['gender'] == 0){
                            echo '男性';
                            } else{
                            echo '女性';
                            }
                        ?>
                    </td>
                    <th class="request_head">質問</th>
                    <td class="content"><?php echo $column['question']?></td>
                </tr>
            </table>
        <?php endforeach; ?>
        <div class="start">
                <a href="index.php">メインページへ戻る</a>
        </div>
    </body>
</html>