<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/

function fibonacciSum($n){
    $fib_1st = [0,1];
    for($i = 2; $i < $n; $i++){
        $fib_1st []= $fib_1st[$i - 1] + $fib_1st[$i - 2]; 
    }
    return array_sum($fib_1st);
}

echo fibonacciSum(100);

?> 