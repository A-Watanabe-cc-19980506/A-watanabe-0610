<!--
フィボナッチ数列の最初の100個を合計した数を表示してください。
フィボナッチ数列は、1つ目の数が0、2つ目の数が1、で3つ目からは前の2つの数を足した値になります。
例えばはじめの10個は0,1,1,2,3,5,8,13,21,34です。
-->
<?php
 $title = 'PHP WORK4';  
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
  <body>
    <?php
    $fibonacci = array();
    
    for($i = 0;$i < 100;$i++){
      if($i == 0){
        array_push($fibonacci,0);
      } elseif($i == 1 ){
        array_push($fibonacci,1);
      } else {
      $sum = $fibonacci[$i - 1] + $fibonacci[$i - 2];
      array_push($fibonacci,$sum);
      }
    }

    echo array_sum($fibonacci);
    ?>
  </body>
</html>