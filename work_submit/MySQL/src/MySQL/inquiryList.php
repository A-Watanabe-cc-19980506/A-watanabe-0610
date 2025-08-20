<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
   <?php
require_once 'connect.php';
$pdo = connect();
$sql = "SELECT id, gender, age, content FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";

try {
    $result = $pdo->query($sql);
    if ($result && $result->rowCount() > 0) {
        $rows = $result->fetchAll(PDO::FETCH_ASSOC);
        $num = count($rows);
        foreach ($rows as $row) {
            echo "<p>No." . $num . "</p>";
            echo "<div style='display: flex; width: 100%;'>";
            echo "<div class='form_row' style='border-bottom: solid silver 1px; width: 10%;'>
                    <div class='form_item'>
                        <strong class='form_item_text'>年齢</strong>
                    </div>
                    <div class='form_content samll_form_content'>
                        <p>" . htmlspecialchars($row["age"]) . "</p>
                    </div>
                  </div>";
            echo "<div class='form_row' style='border-bottom: solid silver 1px; width: 10%;'>
                    <div class='form_item'>
                        <strong class='form_item_text'>性別</strong>
                    </div>
                    <div class='form_content samll_form_content'>
                        <p>" . htmlspecialchars($row["gender"]) . "</p>
                    </div>
                  </div>";
            echo "<div class='form_row' style='border-bottom: solid silver 1px; width: 80%;'>
                    <div class='form_item' style='width:2.4%;'>
                        <strong class='form_item_text'>質問</strong>
                    </div>
                    <div class='form_content' style='width:100%;'>
                        <p class='long_text'>" . nl2br(htmlspecialchars($row["content"])) . "</p>
                    </div>
                  </div>";

            echo "</div>"; // flex container
            $num--;
        }


        } else {
            echo "データが見つかりませんでした。\n";
        }
    } catch (PDOException $e) {
        echo "データの取得に失敗しました: " . $e->getMessage() . "\n";
    } finally {
        if ($pdo) {
            $pdo = null;
        }
    } ?>

    <br><div id="top"><a href="work.php">メインページに戻る</a></div>
</body>

</html>