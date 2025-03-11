<?php
    session_start();
    require_once('db_connect.php');
    try{
        $sql = "SELECT age,gender,question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
        $stmt = $pdo ->query($sql);

        $countSql = "SELECT COUNT(*) as total FROM contact_info WHERE display_flg = 1";
        $countStmt = $pdo->query($countSql);
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    }catch (PDOException $e) {  
        echo 'エラー' .$e->getMessage(); 
    }
    $no = $total;
    while($row = $stmt -> fetch(PDO::FETCH_ASSOC)):
?>
<html>
    <head>
        <title>お問い合わせ-一覧</title>
        <link rel = "stylesheet" href="../CSS/list-css.css">
</head>
    <body>
        <p>No.<?php echo $no--; ?></p>
        <div class="row">
            <div class="item">
                <div class="item-txt"><p class="item-title">年齢</p></div>
                <div class="content">
                    <p class="result">
                        <?php  
                            $age = intval($row['age']);
                            $age_list = array(
                                1=>"20歳未満",
                                2=>"20～29歳" ,
                                3=>"30～39歳", 
                                4=>"40～49歳" ,
                                5=>"50～59歳" ,
                                6=>"60～69歳" ,
                                7=>"70歳以上" 
                            );
                            echo isset($age_list[$age]) ? htmlspecialchars($age_list[$age],ENT_QUOTES,'UTF-8') : "不明";
                        ?>
                    </p>
                </div>
            </div>
            <div class="item">
                <div class="item-txt"><p class="item-title">性別</p></div>
                <div class="content">
                    <p class="result">
                        <?php 
                            if($row['age'] === 1){
                                echo"男性";
                            }else{
                                echo"女性";
                            } 
                        ?> 
                    </p>
                </div>
            </div>
            <div class="item question">
                <div class="question-txt"><p class="item-title">質問</p></div>
                <div class="content-q"><p class="result-q"><?php echo  htmlspecialchars($row['question'],ENT_QUOTES,'UTF-8'); ?></p></div>
            </div>
        </div>
        <?php endwhile;?>
        <div class="back">
            <a href="../PHP/input.php">メインページに戻る</a>
        </div>
    </body>
</html>