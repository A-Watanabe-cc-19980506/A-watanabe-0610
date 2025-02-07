<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/
$title = 'algo_4 LESSON'
?>
<html>
    <header>
        <title><?php echo $title ?></title>
    </header>
    <body>
    <p></p>
    <?php
    $fibona = [];
    $fidona[0] = 0;
    $fidona[1] = 1;
    $total =  0;
    for($i = 2;$i < 100;$i++){
        $fidona[$i] = $fidona[$i-1]+$fidona[$i-2];
        $total += $fidona[$i];
    }
    echo $total;
    ?>
    </body>
</html>