<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1, 91, 111, 201);
$list2 = array(1, 100, 101, 301);
$list3 = array(2000, 2010, 2030, 2040);


function sumWithFor($list1)
{
    $sum = 0;

    for ($i = 0; $i < count($list1); $i++) {
        $sum += $list1[$i];
    }

    return $sum;
}

function sumWithWhile($list2)
{
    $sum = 0;
    $i = 0;

    while ($i < count($list2)) {
        $sum += $list2[$i];
        $i++;
    }

    return $sum;
}

function sumWithForeach($list3)
{
    $sum = 0;

    foreach ($list3 as $num) {
        $sum += $num;
    }

    return $sum;
}

echo sumWithFor($list1) . "<br>";
echo sumWithWhile($list2) . "<br>";
echo sumWithForeach($list3) . "<br>";
?>