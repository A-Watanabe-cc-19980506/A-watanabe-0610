<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
    //for文
    $list1 = array(1,91,111,201);
    $total1 = 0;

    for($i = 0; $i < count($list1); $i++){
        $total1 = $total1 + $list1[$i];
    }
    echo '・list1(for文)<br>';
    echo $total1;
    echo '<br>';
    echo '<br>';

    //while文
    $list2 = array(1,100,101,301);
    $total2 = 0;

    while($total2 < array_sum($list2)){
        $total2 = $total2 + array_sum($list2);
        echo '・list2(while文)<br>';
        echo $total2;
    }
    echo '<br>';
    echo '<br>';

    //foreach文
    $list3 = array(2000,2010,2030,2040);
    $total3 = 0;

    foreach($list3 as $list3){
        $total3 = $total3 + $list3;
    }

    echo '・list3(foreach文)<br>';
    echo $total3;
    echo '<br>';
    echo '<br>';
?>

