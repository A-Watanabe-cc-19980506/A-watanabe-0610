<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<!-- 1 foreach -->
<?php
$list1 = array(1,91,111,201);
$sum1 += 0;
foreach ($list1 as $result) {
    $sum1 += $result;
}
echo "<br>合計".$sum1;
?>
<br>
<!-- 2  while -->
<?php
$list2 = array(1,100,101,301);
$sum2 += 0;
$i = 0;
$count = count($list2);
while ($i < $count) {
    $sum2 += $list2[$i];
    $i++;
}
echo "<br>合計".$sum2;
?>
<br>
<!-- 3 for -->
<?php
$list3 = array(2000,2010,2030,2040);
$sum3 += 0;
$count = count($list3);
for ($i = 0; $i < $count; $i++) {
    $sum3 += $list3[$i];
}
echo "<br>合計".$sum3;
?>