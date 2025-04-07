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
            $stmt -> execute();
            $count = $stmt -> rowCount()+1;
            while ($row = $stmt -> fetch(PDO::FETCH_ASSOC)) {
                $row_age = $row["age"];
                $row_gender = $row["gender"];
                $row_inquery = $row["inquery"];
                $row_display_flg = $row["display_flg"];
                echo '<div class="inquiry_answer">';
                    echo '<form>';
                        $count--;
                        echo "<p>No.$count</p>";
                        echo '<div class="form_c" style ="display:flex; width:100%;">';
                            // ご年齢 
                            echo '<div class="form_row" style="border-bottom: 1px solid silver; width:10%;">';
                                echo '<div class="form_frame">';
                                    echo '<strong class="contact_item">年齢</strong>';
                                echo '</div>';
                                echo '<div class="contact_body mit_contact_body">';
                                    echo '<p class="answer" name="age">';
                                        if ($row_age == 1){
                                        echo '20歳未満';
                                    }elseif ($row_age == 2){
                                        echo '20~29歳';
                                    }elseif ($row_age == 3){
                                        echo '30~39歳';
                                    }elseif ($row_age == 4){
                                        echo '40~49歳';
                                    }elseif ($row_age == 5){
                                        echo '50~59歳';
                                    }elseif ($row_age == 6){
                                        echo '60~69歳';
                                    }elseif ($row_age == 7){
                                        echo '70歳以上';
                                    }
                                    echo '</p>';
                                echo '</div>';
                            echo '</div>';
                            // 性別 
                            echo '<div class="form_row" style="border-bottom: 1px solid silver; width:10%;">';
                                echo '<div class="form_frame">';
                                    echo '<strong class="contact_item">性別</strong>';
                                echo '</div>';
                                echo '<div class="contact_body mit_contact_body">';
                                    echo '<p class="answer" name="gender">';
                                        if ($row_gender == 1){
                                        echo '男性';
                                    }elseif ($row_gender == 2){
                                        echo '女性';
                                    }
                                    echo '</p>';
                                echo '</div>';
                            echo '</div>';
                            // 問い合わせ内容 
                            echo '<div class="form_row" style="border-bottom: 1px solid silver; width:80%;">';
                                echo '<div class="form_frame" style="width:2.4%;">';
                                    echo '<strong class="contact_item">質問</strong>';
                                echo '</div>';
                                echo '<div class="contact_body" style="width:100%;">';
                                    echo '<p class="answer" name="inquery">';
                                    echo "$row_inquery</p>";
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</form>';
                echo '</div>';
            }?>
        <div style = "width: 150px; margin:50px auto;">
            <a href="http://localhost:8080/mysql/php/work.php">メインページに戻る</a>
        </div>
    </body>
</html>