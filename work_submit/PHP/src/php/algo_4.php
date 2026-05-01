<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/
    function additionFibonacci($n){
        for($i = 0; $i < $n; $i++){
            if($i <= 1){
                $array[] = $i;
            }else{
                $array[] = $array[$i - 2] + $array[$i - 1];
            }
        }
        echo array_sum($array);
    }

    additionFibonacci(100);
?>