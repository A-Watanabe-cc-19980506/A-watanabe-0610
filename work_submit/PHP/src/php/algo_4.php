<!--
 フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
-->

<?php
$title = 'PHP アルゴリズム4'
    ?>

<html lang="ja">

<head>
    <title><?php echo $title ?></title>
</head>

<body>
    <?php
    $value = array();
    for ($i = 0; $i < 100; $i++) {
        if ($i < 2) {
            $value[] = $i;
        } else {
            $x = $i - 2;
            $y = $i - 1;
            $value[] = $value[$x] + $value[$y];
        }
    }
    echo array_sum($value);

    ?>
</body>