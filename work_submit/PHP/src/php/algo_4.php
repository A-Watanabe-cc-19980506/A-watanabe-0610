<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/

function FiboSumBc ($n){
    if ($n<= 0) return '0';
    $a = '0';
    $b= '1';
    $sum = '0';

    for ($i = 1; $i <= $n; $i++){
        $sum = bcadd($sum, $a);
        $next= bcadd($a, $b);

        $a = $b;
        $b = $next;
    }
    return $sum;
}

$n = 100;
$result= FiboSumBc ($n);

echo "最初の{$n}個のフィボナッチ数列の合計は：{$result}\n";
?>