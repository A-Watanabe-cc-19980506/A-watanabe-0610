<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。-->
<?php
$list1 = array(1, 91, 111, 201);
function sumUsingFor($list) {
    $sum = 0;
    for ($i = 0; $i < count($list); $i++) {
        $sum += $list[$i];
    }
    return $sum;
}
echo sumUsingFor($list1) . "<br>";

$list2 = array(1, 100, 101, 301);
function sumUsingWhile($list) {
    $sum = 0;
    $i = 0;
    while ($i < count($list)) {
        $sum += $list[$i];
        $i++;
    }
    return $sum;
}
echo sumUsingWhile($list2) . "<br>";

$list3 = array(2000, 2010, 2030, 2040);
function sumUsingForeach($list) {
    $sum = 0;
    foreach ($list as $value) {
        $sum += $value;
    }
    return $sum;
}
echo sumUsingForeach($list3);
?>