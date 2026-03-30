<?php
function sumWithForeach(array $numbers): int
{
  $sum = 0;
  foreach ($numbers as $number) {
    $sum += $number;
  }
  return $sum;
}

$data  = [1, 91, 111, 201];
$list  = [1, 100, 101, 301];
$list2 = [2000, 2010, 2030, 2040];

// 繰り返し処理
$allLists = [$data, $list, $list2];

foreach ($allLists as $arr) {
  echo sumWithForeach($arr);
  echo "<br>";
}
