<html>
    <!DOCTYPE html>
    <html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>お問い合わせ 一覧画面</title>
        <link rel="stylesheet" href="work.css">
    </head>

    <?php
    function dbConnect() {
        $host = 'db'; // DockerComposeのサービス名をホスト名として使う
        $db = 'database';
        $charset = 'utf8mb4';
        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $user = 'user';
        $pass = 'password';

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
            return $pdo;
        } catch (PDOException $e) {
            die("データベース接続エラー: " . $e->getMessage());
        }
    }
    $pdo = dbConnect();
    $sql = "SELECT id, gender, age, question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC ";
    $result = $pdo->query($sql);
    try {
        $result = $pdo->query($sql);
        if ($result && $result->rowCount() > 0) { // エラー防止のために $result が null でないことを確認
            $rows = $result->fetchAll(PDO::FETCH_ASSOC);
            $num = count($rows);
            foreach($rows as $row) {
                echo "<span class='No'>No." .$num. "</span><br>";
                echo "<table id='datable' border='1' bordercolor='lightgray' style='border-collapse: collapse;'><tr><th class='datable_th'>年齢</th><td class='datable_td'>" . $row["age"]. "</td>";
                echo "<th class='datable_th'>性別</th><td class='datable_td'>";
                if ($row["gender"]== 1){
                    echo "男性";
                }elseif ($row["gender"] == 2){
                    echo "女性";
                }else{
                    echo "その他";
                }
                echo "<th class='datable_th'>質問</th><td id='datable_td'>" . $row["question"]. "</td></tr></table><br>";
                $num--;
            }
        } else {
            echo "データが見つかりませんでした。\n";
        }
    } catch (PDOException $e) {
        echo "データの取得に失敗しました: " . $e->getMessage() . "\n";
    } finally {
        if ($pdo) {
            $pdo = null; // 接続を閉じる
        }
    }?>
    <body>
        <div id="top"><a href="/HP/work.php">メインページに戻る</a></div>
</html>