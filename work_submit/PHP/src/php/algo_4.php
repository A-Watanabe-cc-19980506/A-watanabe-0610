<?php
/*
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
*/

$title = 'PHP algo4';  
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
</html>

<?php
function fibonacciSum($n){
    $a = 0; //1つめ 
    $b = 1; //2つめ
    $sum = 0;

    for($i = 2; $i <$n; $i++){ //最初の2個は定義済み
        $next = $a + $b;    
        $sum += $next;
        $a = $b;
        $b = $next;
    }
    return $sum;
}

echo  fibonacciSum(100);
?>