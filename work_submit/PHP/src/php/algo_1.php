<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php

    $list1 = [1, 91, 111, 201];
    $sum = 0;
    $count1 =count($list1);
    for ($i = 0; $i <= $count1; $i++) {
        $sum += $list1[$i];
    }

    echo  $sum;
    echo "<br>";

    $list2 = [1,100,101,301];
    $sum2  =  0;
    foreach ($list2 as $value){
        $sum2 +=$value;
    }
    
    echo $sum2;
    echo "<br>";

    $list3 = [2000, 2010, 2030, 2040];
    $total = 0;
    $i = 0;
    $count3 = count($list3);
    while ($i < $count3) {
        $total += $list3[$i];
        $i++;
    }

    echo $total;
    echo "<br>";