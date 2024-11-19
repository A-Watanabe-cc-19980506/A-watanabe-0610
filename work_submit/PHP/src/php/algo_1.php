<!-- 問題1
for文、while文、foreach文を使用して、
リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<!--for文-->
<?php
    $list1 = array(1,91,111,201);
    $sum1 = 0; /*$sum(合計値)を0に初期化する*/

    for($i = 0; $i < count($list1); $i++){ /*初期値0、list1の要素の数(4つ)、$i=$i+1(list1の次の値を足していく)*/
        $sum1 += $list1[$i]; /*$sum1 + $list1[$i]*/
    }
    echo $sum1. "<br>"; /*$sum1(合計)を出力*/
?>

<!--while文-->
<?php
    $list2 = array(1,100,101,301);
    $sum2 = 0;
    $i = 0;

    while($i < count($list2)){
        $sum2 += $list2[$i];
        $i++;
    }
    echo $sum2. "<br>";
?>

<!--foreach文-->
<?php
    $list3 = array(2000,2010,2030,2040);
    $sum3 = 0;

    foreach($list3 as $value){
        $sum3 += $value;
    }
    echo $sum3. "<br>";
?>