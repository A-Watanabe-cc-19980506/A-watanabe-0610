<html>
<!-- 
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
-->

<header>
    <title>アルゴリズム４</title>
</header>

<body>
    <?php
    $array = array(0, 1);
    for ($i = 2; $i < 100; $i++) {
        $array[$i] = $array[$i - 2] + $array[$i - 1];
    }
    foreach ($array as $value) {
        $total = $total + $value;
    }
    echo $total;
    ?>
</body>

</html>