<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<!-- $list1 -->
<?php
$list1 = array(1,91,111,201);
$sum = 0;

for ($i = 0;$i < count($list1);$i++){
    $sum = $sum + $list1[$i];
}

echo $sum;
echo "<br>";
?>

<!-- $list2 -->
<?php
$list2 = array(1,100,101,301);
$sum_while = 0;
$i = 0;

while($i < count($list2)){
    $sum_while = $sum_while + $list2[$i];
    $i++;
}

echo $sum_while;
echo "<br>";
?>

<!-- $list3 -->
<?php
$list3 = array(2000,2010,2030,2040);
$sum_foreach = 0;
$i = 0;

foreach ($list3 as $key){
    $sum_foreach = $sum_foreach + $key;
}
echo $sum_foreach;
?>