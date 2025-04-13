<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<!--for文-->
<?php
    $list1 = array(1,91,111,201);
    $sum1 = 0;

    for ($i = 0; $i < count($list1); $i++){  //$listの中の要素（4つ）より、$iが大きいかを比較、小さければ$iに１を追加して処理
        $sum1 = $sum1 + $list1[$i];
    }
    echo $sum1;
    echo "<br>";
?>

<!--while文-->
<?php
    $list2 = array(1,100,101,301);
    $sum2 = 0;
    $i = 0;
    while($i < count($list2)){
        $sum2 = $sum2 + $list2[$i];
        $i++;
    }
    echo $sum2;
    echo "<br>";
?>

<!--foreach文-->
<?php
    $list3 = array(2000,2010,2030,2040);
    $sum3 = 0;
    foreach($list3 as $lists3){
        $sum3 = $sum3 + $lists3;
    }
    echo $sum3;
?>
