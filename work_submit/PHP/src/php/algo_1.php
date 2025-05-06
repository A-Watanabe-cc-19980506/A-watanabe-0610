 <!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); --> 


<?php
// while文
$list1 = array(1,91,111,201);
$sum = 0;
$i = 0;
while ($i < count($list1)) {
  $sum += $list1[$i];
  $i++;
}
echo $sum;
echo '<br>';

// for文
$list2 = array(1,100,101,301);
$sum = 0;
for ($i = 0; $i < count($list2); $i++) {
  $sum += $list2[$i];
}
echo $sum;
echo '<br>';

// foreach文
$num_array = array(2000,2010,2030,2040);
$sum = 0;
foreach ($num_array as $value) {
  $sum += $value;
}
echo $sum;
?>