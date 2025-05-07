<html>
    <head>
        <title>お問い合わせ 一覧画面</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../css/php_work.css">
    </head>
    <body>
        <?php
            try {
            //DB名、ユーザー名、パスワードを変数に格納
            $dsn = 'mysql:host=mysql-db-1;dbname=database;charset=utf8';
            $user = 'user';
            $password = 'password';

            $PDO = new PDO($dsn, $user, $password); //PDOでMySQLのデータベースに接
            // 登録内容確認・メッセージ
            } catch (PDOException $e) {
                exit();
            }
            //where　レコード名＝1　で指定の値「1」のレコードのみ抽出。
            $sql = "SELECT id, age, gender, inquery, display_flg FROM contact_info where display_flg = 1 ORDER BY id DESC";
            $stmt = $PDO->prepare($sql);
            $count = $stmt -> rowCount()+1;
            while ($row = $stmt -> fetch(PDO::FETCH_ASSOC)) {
                $row_age = $row["age"];
                $row_gender = $row["gender"];
                $row_inquery = $row["inquery"];
                $row_display_flg = $row["display_flg"];
                echo '<div class="form-link">';
                    echo '<form>';
                        $count--;
                        echo "<p>No.$count</p>";
                        echo '<div class="form" style ="display:flex; width:100%;">';
                            // ご年齢 
                            echo '<div class="form-line" style="border-bottom: 1px solid silver; width:10%;">';
                                echo '<div class="form-item">';
                                    echo '<strong class="inqury">年齢</strong>';
                                echo '</div>';
                                echo '<div class="form-content mit_contact_body">';
                                    echo '<p class="answer" name="age">';
                                    $agelist = [
                                        1 => '20歳未満',
                                        2 => '20~29歳',
                                        3 => '30~39歳',
                                        4 => '40~49歳',
                                        5 => '50~59歳',
                                        6 => '60~69歳',
                                        7 => '70歳以上'
                                    ];
                                    echo $agelist[$row_age];
                                    echo '</p>';
                                echo '</div>';
                            echo '</div>';
                            // 性別 
                            echo '<div class="form_row" style="border-bottom: 1px solid silver; width:10%;">';
                                echo '<div class="form_frame">';
                                    echo '<strong class="contact_item">性別</strong>';
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</form>';
                echo '</div>';
            }
        ?>
        <div style = "width: 150px; margin:50px auto;">
            <a href="http://localhost:8080/mysql/work_index.php">メインページに戻る</a>
        </div>
    </body>
</html>