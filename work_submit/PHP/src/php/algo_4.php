<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/

// フィボナッチ
$a = "0";
$b = "1";
$total = addBig($a, $b);
for ($i = 4; $i <= 100; $i++) {
    $c = addBig($a, $b);
    $total = addBig($total, $c);
    $a = $b;
    $b = $c;
}
// 大きな整数を文字列で加算する関数
function addBig($a, $b) {
    $a = strrev($a);
    $b = strrev($b);

    $len = max(strlen($a), strlen($b));
    $carry = 0;
    $result = "";

    for ($i = 0; $i < $len; $i++) {
        $x = $i < strlen($a) ? (int)$a[$i] : 0;
        $y = $i < strlen($b) ? (int)$b[$i] : 0;

        $sum = $x + $y + $carry;
        $result .= $sum % 10;
        $carry = intdiv($sum, 10);
    }

    if ($carry > 0) $result .= $carry;

    return strrev($result);
}



// 表示
echo "フィボナッチ数列最初の100個の合計は{$total}です。";

?>
