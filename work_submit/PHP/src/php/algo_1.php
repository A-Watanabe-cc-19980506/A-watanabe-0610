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
for ($i = 0; $i < count($list1); $i++) {
    $total1 += $list1[$i];
  }
  echo $total1;
  echo 
  "<br>";

  // list2(while)
$i = 0;
  while ($i < count($list2)) {
    $total2 += $list2[$i];
    $i++;
  }
  echo $total2;
  echo 
  "<br>";

  // list3(foreach)
 foreach ($list3 as $key) {
    $total3 += $key;
  }
  echo $total3;
  ?>