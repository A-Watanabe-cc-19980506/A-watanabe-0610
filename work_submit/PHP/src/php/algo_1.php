<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); 
// 配列の長さを取得するには？
$sum =0;
$roop = count($list1);
for($i=0;$i<$roop;$i++){
    $sum=$sum+$list1[$i];
}
echo $sum;
echo "<br>";
$sum = 0;
$i=0;
$roop = count($list2);
while($i< $roop){
    $sum = $sum+$list2[$i];
    $i++;
}
echo $sum;
echo "<br>";
$sum = 0;
foreach($list3 as $item){
    $sum = $sum + $item;
}
echo $sum;
echo "<br>";