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

        //ここから出力するHTML部分//
        // $i=1; //連番用
        $ages = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上"]; //年齢索引
        $gender = ["男性", "女性"]; //性別索引

        //取得した配列を降順にする
        $reversedResult = array_reverse($result);
        
        //取得した配列を降順にする
        $reversedResult = array_reverse($result, true);

        var_dump($result);
        echo "<br>";
        var_dump($reversedResult);

        //取得した配列の数をもとに番号としてのナンバーを設定
        $displayedIndex = count($reversedResult);

        //それぞれのレコードに対しての処理をかけていく
        foreach ($reversedResult as $record) {
            // for($i=1; $i<=count($reversedResult); $i++){　//この配列分forで繰り返したいわけではない。
          
            echo "<div class='form_lists'>";
            echo "<p>No.$displayedIndex</p>";
            echo "<div class='form_list'>";
            echo "<div class='form_row form_row_age'>";
            echo "<div class='form_label'>";
            echo "<div class='form_label_text'>年齢</div>";
            echo "</div>";
            echo "<div class='form_content'>";

            //$ages[$record['age']-1]の計算をひとつひとつやっていく
            $recordAgeNum = $record["age"]; //レコードのageの値を取得
            $ageIndex = $recordAgeNum -1; //年齢索引変数ages用のナンバーを取得
            echo "<div class='form_content_text'>$ages[$ageIndex]</div>";
            // echo "<div class='form_content_text'>$ages[$record['age']-1]</div>";
            echo "</div>";
            echo "</div>";
            echo "<div class='form_row form_row_gender'>";
            echo "<div class='form_label'>";
            echo " <div class='form_label_text'>性別</div>";
            echo " </div>";
            echo "<div class='form_content'>";

            //$gender[$record['gender']-1]の計算をやっていく
            $recordGenderNum = $record["gender"]; //レコードのgenderの値を取得
            $genderIndex = $recordGenderNum -1; //性別索引変数gender用のナンバーを取得
            echo "<div class='form_content_text'>$gender[$genderIndex]</div>";

            // echo "<div class='form_content_text'>$gender[$record['gender']-1]</div>";
            echo "</div>";
            echo "</div>";
            echo " <div class='form_row form_row_question'>";
            echo " <div class='form_label form_label_long'>";
            echo " <div class='form_label_text'>質問</div>";
            echo " </div>";
            echo " <div class='form_content form_content_long'>";
            
            $questionContent = $record["question"];
            // echo " <div class='form_content_text form_content_text_long'>$record['question']</div>";
            echo " <div class='form_content_text form_content_text_long'>$questionContent</div>";

            echo "</div>";
            echo "</div>";
            echo "</div>";
            // $i++; //連番用
            $displayedIndex--; //降順用ディクリメント
        }


        // //それぞれのレコードに対しての処理をかけていく
        // foreach ($reversedResult as $record) {
        //     echo "<div class='form_lists'>";
        //     echo "<p>No.$i</p>";
        //     echo "<div class='form_list'>";
        //     echo "<div class='form_row form_row_age'>";
        //     echo "<div class='form_label'>";
        //     echo "<div class='form_label_text'>年齢</div>";
        //     echo "</div>";
        //     echo "<div class='form_content'>";

        //     //$ages[$record['age']-1]の計算をひとつひとつやっていく
        //     $recordAgeNum = $record["age"]; //レコードのageの値を取得
        //     $ageIndex = $recordAgeNum -1; //年齢索引変数ages用のナンバーを取得
        //     echo "<div class='form_content_text'>$ages[$ageIndex]</div>";

        //     // echo "<div class='form_content_text'>$ages[$record['age']-1]</div>";
        //     echo "</div>";
        //     echo "</div>";
        //     echo "<div class='form_row form_row_gender'>";
        //     echo "<div class='form_label'>";
        //     echo " <div class='form_label_text'>性別</div>";
        //     echo " </div>";
        //     echo "<div class='form_content'>";

        //     //$gender[$record['gender']-1]の計算をやっていく
        //     $recordGenderNum = $record["gender"]; //レコードのgenderの値を取得
        //     $genderIndex = $recordGenderNum -1; //性別索引変数gender用のナンバーを取得
        //     echo "<div class='form_content_text'>$ages[$genderIndex]</div>";

        //     // echo "<div class='form_content_text'>$gender[$record['gender']-1]</div>";
        //     echo "</div>";
        //     echo "</div>";
        //     echo " <div class='form_row form_row_question'>";
        //     echo " <div class='form_label form_label_long'>";
        //     echo " <div class='form_label_text'>質問</div>";
        //     echo " </div>";
        //     echo " <div class='form_content form_content_long'>";
            
        //     $questionContent = $record["question"];
        //     // echo " <div class='form_content_text form_content_text_long'>$record['question']</div>";
        //     echo " <div class='form_content_text form_content_text_long'>$questionContent</div>";

        //     echo "</div>";
        //     echo "</div>";
        //     echo "</div>";
        //     $i++; //連番用
        // }
        
        //  echo "<div class='form_lists'>";
        //     echo "<p>No.5</p>";
        //     echo "<div class='form_list'>";
        //     echo "<div class='form_row form_row_age'>";
        //     echo "<div class='form_label'>";
        //     echo "<div class='form_label_text'>年齢</div>";
        //     echo "</div>";
        //     echo "<div class='form_content'>";
        //     echo "<div class='form_content_text'>20~29歳</div>";
        //     echo "</div>";
        //     echo "</div>";
        //     echo "<div class='form_row form_row_gender'>";
        //     echo "<div class='form_label'>";
        //     echo " <div class='form_label_text'>性別</div>";
        //     echo " </div>";
        //     echo "<div class='form_content'>";
        //     echo "<div class='form_content_text'>男性</div>";
        //     echo "</div>";
        //     echo "</div>";
        //     echo " <div class='form_row form_row_question'>";
        //     echo " <div class='form_label form_label_long'>";
        //     echo " <div class='form_label_text'>質問</div>";
        //     echo " </div>";
        //     echo " <div class='form_content form_content_long'>";
        //     echo "  <div class='form_content_text form_content_text_long'>天気、いい。</div>";
        //     echo "</div>";
        //     echo "</div>";
        //     echo "</div>";

        //foreach ($result as $key => $value) {
            // echo "<br>";
            // echo "keyです:";
            // var_dump($key);
            // echo "<br>";
            // echo "valueです:";
            // var_dump($value); //$key番目のレコードを取り出す
            // echo "<br>";
            // echo "年齢です:";
            // $ageNum = $value['age']; 
            // $age = $ages[$ageNum]; 
            // var_dump($age);
            // foreach($record as $field){ //取得したレコードの中からage,gender,questionのフィールドを取得する
            // echo "<br>";
            // echo "keyです:";
            // var_dump($key);
            // echo "<br>";
            // echo "recordです:";
            // var_dump($record);
            // echo "<br>";
            // echo "fieldです:";
            // var_dump($field);
            // // echo "<br>";
            // // echo "<div class='form_lists'>";
            // // echo "<p>No.$i</p>";
            // // echo "<div class='form_list'>";
            // // echo "<div class='form_row form_row_age'>";
            // // echo "<div class='form_label'>";
            // // echo "<div class='form_label_text'>年齢</div>";
            // // echo "</div>";
            // // echo "<div class='form_content'>";
            // // // echo "<div class='form_content_text'>$ages[$value[$key]['age']-1]</div>";
            // // echo "</div>";
            // // echo "</div>";
            // // echo "<div class='form_row form_row_gender'>";
            // // echo "<div class='form_label'>";
            // // echo " <div class='form_label_text'>性別</div>";
            // // echo " </div>";
            // // echo "<div class='form_content'>";
            // // // echo "<div class='form_content_text'>$gender[$value[{$i-1}]['gender']-1]</div>";
            // // echo "</div>";
            // // echo "</div>";
            // // echo " <div class='form_row form_row_question'>";
            // // echo " <div class='form_label form_label_long'>";
            // // echo " <div class='form_label_text'>質問</div>";
            // // echo " </div>";
            // // echo " <div class='form_content form_content_long'>";
            // // // echo "  <div class='form_content_text form_content_text_long'>$value[{$i-1}['question']]</div>";
            // // echo "</div>";
            // // echo "</div>";
            // // echo "</div>";
            // $i++; //連番用
            // }
        //}


            //HTMLテンプレ用
            // echo "<div class='form_lists'>";
            // echo "<p>No.5</p>";
            // echo "<div class='form_list'>";
            // echo "<div class='form_row form_row_age'>";
            // echo "<div class='form_label'>";
            // echo "<div class='form_label_text'>年齢</div>";
            // echo "</div>";
            // echo "<div class='form_content'>";
            // echo "<div class='form_content_text'>20~29歳</div>";
            // echo "</div>";
            // echo "</div>";
            // echo "<div class='form_row form_row_gender'>";
            // echo "<div class='form_label'>";
            // echo " <div class='form_label_text'>性別</div>";
            // echo " </div>";
            // echo "<div class='form_content'>";
            // echo "<div class='form_content_text'>男性</div>";
            // echo "</div>";
            // echo "</div>";
            // echo " <div class='form_row form_row_question'>";
            // echo " <div class='form_label form_label_long'>";
            // echo " <div class='form_label_text'>質問</div>";
            // echo " </div>";
            // echo " <div class='form_content form_content_long'>";
            // echo "  <div class='form_content_text form_content_text_long'>天気、いい。</div>";
            // echo "</div>";
            // echo "</div>";
            // echo "</div>";
        //ここまでHTML部分//
    

        // echo "レコードを取得しました。";


    } catch (PDOException $e) {
        print('エラー:' . $e->getMessage());
        exit();
    }

    //データベース接続を切る
    $dbh = null;





    ?>

    <!-- <div class="form_lists">
        <p>No.5</p>
        <div class="form_list">
            <div class="form_row form_row_age">
                <div class="form_label">
                    <div class="form_label_text">年齢</div>
                </div>
                <div class="form_content">
                    <div class="form_content_text">20~29歳</div>
                </div>
            </div>

            <div class="form_row form_row_gender">
                <div class="form_label">
                    <div class="form_label_text">性別</div>
                </div>
                <div class="form_content">
                    <div class="form_content_text">男性</div>
                </div>
            </div>

            <div class="form_row form_row_question">
                <div class="form_label form_label_long">
                    <div class="form_label_text">質問</div>
                </div>
                <div class="form_content form_content_long">
                    <div class="form_content_text form_content_text_long">天気、いい。</div>
                </div>
            </div>
        </div>
        <p>No.4</p>
        <div class="form_list">
            <div class="form_row form_row_age">
                <div class="form_label">
                    <div class="form_label_text">年齢</div>
                </div>
                <div class="form_content">
                    <div class="form_content_text">20~29歳</div>
                </div>
            </div>

            <div class="form_row form_row_gender">
                <div class="form_label">
                    <div class="form_label_text">性別</div>
                </div>
                <div class="form_content">
                    <div class="form_content_text">男性</div>
                </div>
            </div>

            <div class="form_row form_row_question">
                <div class="form_label form_label_long">
                    <div class="form_label_text">質問</div>
                </div>
                <div class="form_content form_content_long">
                    <div class="form_content_text form_content_text_long">うわあああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああうわあああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああうわあああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああうわあああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああうわあああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああうわあああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああああ</div>
                </div>
            </div>
        </div>

    </div> -->
    <div class="back_to_mainpage_link_div">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>

</html>
