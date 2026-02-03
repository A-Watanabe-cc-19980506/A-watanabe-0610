<!--
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
-->

<?php

    $current = 0;
    $next = 1;
    $add = 0;

    for ($i = 1; $i <= 100; $i++) {

        $add += $current;

        $latest = $current + $next;
        $current = $next;
        $next = $latest;
    }

    echo $add;

?>