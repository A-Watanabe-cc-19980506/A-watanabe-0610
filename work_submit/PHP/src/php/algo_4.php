
<!-- /*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/ -->

<?php

function str_add(string $x, string $y): string {
    $x = strrev($x);
    $y = strrev($y);
    $len = max(strlen($x), strlen($y));
    $carry = 0;
    $res = '';

    for ($i = 0; $i < $len; $i++) {
        $dx = $i < strlen($x) ? intval($x[$i]) : 0;
        $dy = $i < strlen($y) ? intval($y[$i]) : 0;
        $sum = $dx + $dy + $carry;
        $res .= strval($sum % 10);
        $carry = intdiv($sum, 10);
    }
    if ($carry) {
        $res .= strval($carry);
    }
    return ltrim(strrev($res), '0') ?: '0';
}

echo str_add($sum100, 13), "\n"; 

?>