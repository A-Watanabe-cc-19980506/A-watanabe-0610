<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1, 91, 111, 201);
$list2 = array(1, 100, 101, 301);
$list3 = array(2000, 2010, 2030, 2040);

// for文
function sumByFor($list) {
    $sum = 0;
    for ($i = 0; $i < count($list); $i++) {
        $sum += $list[$i];
    }
    return $sum;
}

// while文
function sumByWhile($list) {
    $sum = 0;
    $i = 0;
    while ($i < count($list)) {
        $sum += $list[$i];
        $i++;
    }
    return $sum;
}

// foreach文
function sumByForeach($list) {
    $sum = 0;
    foreach ($list as $value) {
        $sum += $value;
    }
    return $sum;
}

// 動作確認
echo sumByFor($list1) . PHP_EOL;
echo sumByWhile($list2) . PHP_EOL;
echo sumByForeach($list3) . PHP_EOL;
