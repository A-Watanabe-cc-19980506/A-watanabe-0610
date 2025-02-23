<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
    $title = 'algo_1 LESSON'
?>
<html>
    <header>
        <title><?php echo $title ?></title>
    </header>
    <body>
    <p></p>
    <?php
    $list1 = array(1,91,111,201);
    $list2 = array(1,100,101,301);
    $list3 = array(2000,2010,2030,2040);
    // for文で合計
    $total = 0;
    for($i = 0;$i < 4;$i++){
    $total += $list1[$i];
    }
    echo $total;
    echo "<br>";
    // while文で合計
    $total = 0;
    $i = 0;
    while($i < 4){
        $total += $list2[$i];
        $i++;
    }
    echo $total;
    echo "<br>";
    // foreach文で合計
    $total = 0;
    foreach($list3 as $key => $value){
        $total += $list3[$key];
    }
    echo $total;    
    ?>
    </body>
</html>
