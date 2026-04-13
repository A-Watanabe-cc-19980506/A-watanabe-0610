<?php
    $dsn = 'mysql:host=db; dbname=database; charset=utf8';
    $user = 'user';
    $pass = 'password';

    $dbh  = new PDO($dsn,$user,$pass);
    $sql = (
        "select age,gender,question
        from contact_info
        where display_flg = true;"
    );

    $stmt = $dbh->query($sql);
    $result = 0;
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>お問い合わせ一覧画面</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
        <?php 
            $roop = count($result);
            $age_list = array(
                '20歳未満',
                '20~29歳',
                '30~39歳',
                '40~49歳',
                '50~59歳',
                '60~69歳',
                '70歳以上'
            );
            while( $roop > 0 ){
                echo "<p>No.{$roop}</p>";
                $roop--;
                $val = $result[$roop]['age'];
                $val--; 
                $age = htmlspecialchars($age_list[$val]);
                if ( $result[$roop]['gender'] == 1 ) {
                    $gender = '男性';
                } elseif ( $result[$roop]['gender'] == 2 ) {
                    $gender = '女性';  
                }
                $question = htmlspecialchars($result[$roop]['question']);
                    echo   "<div class=\"question_box\">
                                <div class=\"question_block\">
                                    <div class=\"question_title\"><p class=\"title_text\">年齢</p></div>
                                    <div class=\"question_content\"><p>{$age}</p></div>
                                </div>
                                <div class=\"question_block\">
                                    <div class=\"question_title\"><p class=\"title_text\">性別</p></div>
                                    <div class=\"question_content\"><p>{$gender}</p></div>
                                </div>
                                <div class=\"question_block_long\">
                                    <div class=\"question_title_long\"><p class=\"title_text\">質問</p></div>
                                    <div class=\"question_content_long\"><p class=\"question_text\">{$question}</p>
                                    </div>
                                </div>
                            </div>";
            }
            ?>
            <div class="to_main">
                <a href="work.php#ask_link">メインページへ戻る</a>
            </div>
        <script src="js/work.js"></script>
    </body>
</html>