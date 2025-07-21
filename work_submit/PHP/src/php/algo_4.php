<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/

$listFibonacci = [];
//２番目の数までを設定
$listFibonacci[0] = 0;
$listFibonacci[1] = 1;

//3番目~100番目の数をforループで作成
for ($i = 2; $i <= 99; $i++) {
  $listFibonacci[$i] = $listFibonacci[$i-1] + $listFibonacci[$i-2];
}

//合計した数を出力
echo array_sum($listFibonacci);
?>