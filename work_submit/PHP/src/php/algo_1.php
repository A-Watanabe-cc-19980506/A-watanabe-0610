<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
  function forSum($numbers) {
    $result = 0;

    for($i=0; $i < count($numbers); $i++) {
      $result += $numbers[$i];
    }

    return $result;
  }

  function whileSum($numbers) {
    $result = 0;
    $i = 0;

    while ($i < count($numbers)) {
      $result += $numbers[$i];
      $i++;
    }

    return $result;
  }

  function forEachSum($numbers) {
    $result = 0;

    foreach($numbers as $number) {
      $result += $number;
    }

    return $result;
  }
?>