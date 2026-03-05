<?php
$list1 = array(1, 91, 111, 201);
$list2 = array(1, 100, 101, 301);
$list3 = array(2000, 2010, 2030, 2040);

// for文
function SumFor($list) {
    $sum = 0;
    $length = count($list);
    for ($i = 0; $i < $length; $i++) {
        $sum += $list[$i];
    }
    return $sum;
}

// while文
function SumWhile($list) {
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
function SumForeach($list) {
    $sum = 0;
    foreach ($list as $value) {
        $sum += $value;
    }
    return $sum;
}

echo SumFor($list1) . "<br>";
echo SumWhile($list2) . "<br>";
echo SumForeach($list3) . "<br>";