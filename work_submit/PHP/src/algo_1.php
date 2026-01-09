<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = [1, 91, 111, 201];
$list2 = [1, 100, 101, 301];
$list3 = [2000, 2010, 2030, 2040];


$sum1 = 0;
for ($i = 0; $i < count($list1); $i++) {
  $sum1 += $list1[$i];
}


$sum2 = 0;
$i = 0;
while ($i < count($list2)) {
  $sum2 += $list2[$i];
  $i++;
}


$sum3 = 0;
foreach ($list3 as $num) {
  $sum3 += $num;
}
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
  </head>

  <body>
    <?= $sum1 ?><br>
    <?= $sum2 ?><br>
    <?= $sum3 ?><br>
  </body>
</html>
