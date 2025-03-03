<html>

<head>
    <meta charset="utf-8">
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="../CSS/question_list.css">
</head>

<body>
    <?php
    //データベース接続用ファイルをインポート
    require 'db_connection.php';

    //データベース接続＋データベースハンドルに代入
    $dbh = db_connect();

    // 登録画面したデータの取得を行う
    try {
        //SQLをプリペア（用意）
        $stmt = $dbh->prepare("SELECT age, gender, question FROM contact_info WHERE display_flg=1");

        //SQLを実行
        $stmt->execute();

        //条件に合う複数のレコードを取得＋代入
        $result = $stmt->fetchAll();

        ////ここから出力するHTML部分関連のロジック////
        $ages = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上"]; //年齢索引
        $gender = ["男性", "女性"]; //性別索引

        //取得した配列を降順にする
        $reversedResult = array_reverse($result);

        //取得した配列の数をもとに表示される番号としてのナンバーを設定
        $displayedIndex = count($reversedResult);

        //それぞれのレコードに対しての処理をかけていく
        foreach ($reversedResult as $record) {
            echo "<div class='form_lists'>";
            echo "<p>No.$displayedIndex</p>";
            echo "<div class='form_list'>";
            echo "<div class='form_row form_row_age'>";
            echo "<div class='form_label'>";
            echo "<div class='form_label_text'>年齢</div>";
            echo "</div>";
            echo "<div class='form_content'>";
            $recordAgeNum = $record["age"]; //レコードのageの値を取得
            $ageIndex = $recordAgeNum - 1; //年齢索引変数ages用のナンバーを取得
            echo "<div class='form_content_text'>$ages[$ageIndex]</div>";
            echo "</div>";
            echo "</div>";
            echo "<div class='form_row form_row_gender'>";
            echo "<div class='form_label'>";
            echo "<div class='form_label_text'>性別</div>";
            echo "</div>";
            echo "<div class='form_content'>";
            $recordGenderNum = $record["gender"]; //レコードのgenderの値を取得
            $genderIndex = $recordGenderNum - 1; //性別索引変数gender用のナンバーを取得
            echo "<div class='form_content_text'>$gender[$genderIndex]</div>";
            echo "</div>";
            echo "</div>";
            echo "<div class='form_row form_row_question'>";
            echo "<div class='form_label form_label_long'>";
            echo "<div class='form_label_text'>質問</div>";
            echo "</div>";
            echo "<div class='form_content form_content_long'>";
            $questionContent = $record["question"]; //レコードのquestionの値を取得
            echo "<div class='form_content_text form_content_text_long'>$questionContent</div>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
            $displayedIndex--; //ナンバーの降順用ディクリメント
        }
    } catch (PDOException $e) {
        // print('エラー:' . $e->getMessage());
        exit();
    }

    //データベース接続を切る
    $dbh = null;
    
    ////ここまで出力するHTML部分関連のロジック////

    ?>

    <div class="back_to_mainpage_link_div">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>

</html>
