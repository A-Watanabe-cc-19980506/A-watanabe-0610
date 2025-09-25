<?php
function sumFibonacci($n) {
    if ($n <= 0) {
        return 0;
    }

    $a = 0; // フィボナッチ数列の最初の数 (または0始まりの場合)
    $b = 1; // フィボナッチ数列の2番目の数
    $sum = 0;

    // フィボナッチ数列の生成と合計の加算
    for ($i = 1; $i <= $n; $i++) {
        $sum += $a;
        $c = $a + $b;//　2つを足した合計値
        $a = $b;
        $b = $c;
    }
    return $sum;
}

$n = 100;
$total = sumFibonacci($n);
echo "フィボナッチ数列の最初の" . $n . "項の合計は: " . $total . " です。\n"; // 出力例: 88
?>