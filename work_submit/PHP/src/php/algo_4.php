<!--
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
-->
<html>
  <header>
    <title><?php echo $title = 'work.code-strategy.app/work/php/algo_4'?></title>
  </header>
  <body>
    <?php
    $fibonacci = [0, 1];
    $sum = 0;
    for ($i = 2; $i <=100; $i++) {
    $fibonacci[$i] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }
// 演算結果
$sum = array_sum($fibonacci);

// 表示
echo $sum;
  ?>
  <br>
  </body>
</html>