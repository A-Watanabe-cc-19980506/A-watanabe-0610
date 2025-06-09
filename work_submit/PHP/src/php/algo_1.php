<!--
問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); 
-->

<?php
$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); 

function plus ($list) {
    $total = 0;
    foreach($list as $value) {
        $total += $value;
    }
    return $total;
}

echo "list1: " . plus($list1) . "<br>";
echo "list2: " . plus($list2) . "<br>";
echo "list3: " . plus($list3) . "<br>";
?>
