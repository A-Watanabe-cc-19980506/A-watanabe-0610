<!-- 問題1

for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。-->

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$list1 = array(1, 91, 111, 201);
$list2 = array(1, 100, 101, 301);
$list3 = array(2000, 2010, 2030, 2040);

// for文
function sum_for($list) {
    $sum = 0;
    $length = count($list);
    for ($i = 0; $i < $length; $i++) {
        $sum += $list[$i];
    }
    return $sum;
}

// while文
function sum_while($list) {
    $sum = 0;
    $i = 0;
    $length = count($list);
    while ($i < $length) {
        $sum += $list[$i];
        $i++;
    }
    return $sum;
}

// foreach文
function sum_foreach($list) {
    $sum = 0;
    foreach ($list as $value) {
        $sum += $value;
    }
    return $sum;
}
echo sum_for($list1) . "<br>";
echo sum_while($list2) . "<br>";
echo sum_foreach($list3) . "<br>";