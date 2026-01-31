<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1,91,111,201);
$sum = 0;
///for(初期値; 条件式; 増減式){ 処理;}
for($i=0; $i<count($list1); $i++){
$sum += $list1[$i];
}
echo $sum;
?><br>

<?php
$list2 = array(1,100,101,301);
$sum=0;
///while(条件式){処理;}
$i = 0;
while($i<count($list2))
{$sum += $list2[$i];$i++;}
echo $sum;
?><br>

<?php
$list3 = array(2000,2010,2030,2040);
$sum=0;
///一次元配列foreach(配列 as 値){処理;}
foreach ($list3 as $array) {
    $sum += $array;
}
echo $sum;
?><br>
