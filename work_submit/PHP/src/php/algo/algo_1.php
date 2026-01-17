<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040);

// for文
function sum_with_for($list) {
    $sum = 0;
    for ($i = 0; $i < count($list); $i++) {
        $sum += $list[$i];
    }
    return $sum;
}  
echo sum_with_for($list1) . "\n"; // 出力: 404

// while文
function sum_with_while($list) {
    $sum = 0;
    $i = 0;
    while ($i < count($list)) {
        $sum += $list[$i];
        $i++;
    }
    return $sum;
}  
echo sum_with_while($list2) . "\n"; // 出力: 503

// foreach文
function sum_with_foreach($list) {
    $sum = 0;
    foreach ($list as $value) {
        $sum += $value;
    }
    return $sum;
}  
echo sum_with_foreach($list3) . "\n"; // 出力: 8080
?>

