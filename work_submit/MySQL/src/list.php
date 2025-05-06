<?php
// require_once("connect.php");

// $sql = "SELECT * FROM contact_info";
// $stmt = $pdo->prepare($sql);
// $stmt->execute();

// $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
    <head>
    <meta charset="utf-8">
        <title>お問い合わせ 一覧画面</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <table class="inquiry_list">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>年齢</th>
                    <th>性別</th>
                    <th>質問</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>20代</td>
                    <td>男性</td>
                    <td>質問内容</td>
                </tr>
            </tbody>
        </table>
    </body>
</html>