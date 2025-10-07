<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php

// for文の活用
function sumList1($list1) {
    $sum1 = 0;
    for ($i = 0; $i < count($list1); $i++) {
        $sum1 += $list1[$i];
    }
    return $sum1;
}

$list1 = array(1, 91, 111, 201);
echo sumList1($list1) . "<br>";



// while文の活用
function sumList2($list2) {
    $sum2 = 0;
    $i = 0;
    while ($i < count($list2)) {
        $sum2 += $list2[$i];
        $i++;
    }
    return $sum2;
}

$list2 = array(1, 100, 101, 301);
echo sumList2($list2) . "<br>";



// foreach文の活用
function sumList3($list3) {
    $sum3 = 0;
    foreach ($list3 as $num) {
        $sum3 += $num;
    }
    return $sum3;
}

$list3 = array(2000, 2010, 2030, 2040);
echo sumList3($list3) . "<br>";


?>