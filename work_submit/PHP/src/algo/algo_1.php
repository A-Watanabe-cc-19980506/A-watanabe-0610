<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1, 91, 111, 201);
$list2 = array(1, 100, 101, 301);
$list3 = array(2000, 2010, 2030, 2040);

// list1(for)
function sum_for($array){
  $sum = 0;
  for ($i = 0; $i < count($array); $i++) {
    $sum += $array[$i];
  }
  return $sum;
}

echo sum_for($list1) . "<br>";

// list2(while)
function sum_while($array){
  $sum = 0;
  $i = 0;
  while ($i < count($array)) {
    $sum += $array[$i];
    $i++;
  }
  return $sum;
}

echo sum_while($list2) . "<br>";

// list3(foreach)
function sum_foreach($array) {
  $sum = 0;
  foreach ($array as $value) {
    $sum += $value;
  }
  return $sum;
}

echo sum_foreach($list3) . "<br>";
?>

