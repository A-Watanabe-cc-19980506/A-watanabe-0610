<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
//配列の作成
$list1 = array(1, 91, 111, 201);
$list2 = array(1, 100, 101, 301);
$list3 = array(2000, 2010, 2030, 2040);

//for文で各リスト内の合計を計算
function calcSumWithFor($list1)
{
  $sumList1 = 0;
  for ($i = 0; $i < count($list1); $i++) {
    $sumList1 += $list1[$i];
  }
  return $sumList1;
}

//while文でリスト内の合計を計算
function calcSumWithWhile($list2)
{
  $sumList2 = 0;
  $i = 0;
  while ($i < count($list2)) {
    $sumList2 += $list2[$i];
    $i++;
  }
  return $sumList2;
}

//foreach文でリスト内の合計を計算
function calcSumWithForeach($list3)
{
  $sumList3 = 0;
  foreach ($list3 as $value) {
    $sumList3 += $value;
  }
  return $sumList3;
}

//出力
echo calcSumWithFor($list1) . "<br>";
echo calcSumWithWhile($list2) . "<br>";
echo calcSumWithForeach($list3);
?>