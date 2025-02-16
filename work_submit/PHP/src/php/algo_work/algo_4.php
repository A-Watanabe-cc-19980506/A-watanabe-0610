<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/
function fibonacci($n) {
    $fib = array(0, 1);
    for ($i = 2; $i <= $n; $i++) {
      // $fib[$i] = $fib[$i - 1] + $fib[$i - 2];
      $fib[$i] = bcadd($fib[$i - 1], $fib[$i - 2]);
    }
    return $fib;
}
$n = 100;
$result = fibonacci($n);
// $sum = array_sum($result);
$sum = "0";
foreach ($result as $value) {
  $sum = bcadd($sum, $value);
}
echo $sum;
?>

