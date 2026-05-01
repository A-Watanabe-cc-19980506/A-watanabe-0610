<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/
    function AdditionFibonacci($n){
        for($i = 0; $i < $n; $i++){
            if($i <= 1){
                $Array[] = $i;
            }else{
                $Array[] = $Array[$i - 2] + $Array[$i - 1];
            }
        }
        echo array_sum($Array);
    }

    AdditionFibonacci(100);
?>