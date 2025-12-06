<?php
  /*
  フィボナッチ数列の最初の100個を合計した数を表示してください。
  フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
  例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
  */
 function fibonacci($n) {
    $num_list = [1, 1]; {
        for($i = 2; $i <= $n - 1; $i++) {
            $num_list[] = $num_list[$i - 1] + $num_list[$i - 2];
        }
    }
    return $num_list[$n - 1];
 }
    echo fibonacci(101);
?>