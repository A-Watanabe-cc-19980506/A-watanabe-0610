<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/

function fibonacci_sum($n){
    $a = 0 ;
    $b = 1 ;
    $sum = 0;
    $sum = $a+$b;
    
    for ($i = 3; $i <= $n; $i++){
        $next = $a + $b;
        $sum += $next;
        $a =$b;
        $b = $next;
    }
    return $sum;
} 
echo fibonacci_sum(100);
?>