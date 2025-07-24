<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/

function fibonacci($n) {
  $fib_array = [1, 1];

  if($n > 2){
    for($i = 2; $i <= $n - 1; $i++){
      $fib_array[] = $fib_array[$i - 1] + $fib_array[$i - 2];
    }
  }
  return $fib_array[$n - 1];
}
echo fibonacci(101);
?>