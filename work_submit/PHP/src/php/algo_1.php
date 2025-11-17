<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1,91,111,201);
$list2 = array(1, 100, 101, 301);
$list3 = array(2000, 2010, 2030, 2040);

function sum_for($list1){
    $sum = 0 ;
    for($i = 0; $i<count($list1); $i++){
        $sum = $sum + $list1[$i];
    }
    return $sum;
}

function sum_while($list2){
    $sum = 0;
    $i = 0;

    while($i<count($list2)){
        $sum += $list2[$i];
        $i++;
    }
    return $sum;
}

function sum_foreach($list3){
    $sum = 0;
    foreach($list3 as $value){
        $sum += $value;
    }
    return $sum;
}

echo sum_for($list1). "<br>";
echo sum_while($list2). "<br>";
echo sum_foreach($list3). "<br>";
?>