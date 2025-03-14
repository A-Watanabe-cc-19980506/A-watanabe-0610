<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 =[1,91,111,201];
$sum1 = 0;
foreach($list1 as $value1){
    $sum1 += $value1;
}
echo "$sum1<br>";

$list2 =[1,100,101,301];
$sum2 = 1;
$i = 0;
while($i <= count($list2)){
    $i++;
    $sum2 += $list2[$i];
}
echo "$sum2<br>";

$list2 =[2000,2010,2030,2040];
$sum3 = 0;
for($i2 = 0; $i2 < count($list2); $i2++){
    $sum3 += $list2[$i2];
}
echo $sum3;
?>