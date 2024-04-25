<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->
<?php
 $title = 'PHP WORK1';  
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
  <body>
    <?php
        $list1 = array(1,91,111,201);
        $list2 = array(1,100,101,301);
        $list3 = array(2000,2010,2030,2040);

        for($i = 0;$i < count($list1);$i++){
            $sum1 += $list1[$i];
        }
        echo $sum1.'<br>';

        $count = 0;
        while($count <= count($list2)){
            $sum2 += $list2[$count];
            $count++;
        }
        echo $sum2.'<br>';

        foreach($list3 as $value){
            $sum3 += $value;
        }
        echo $sum3;
    ?>
  </body>
</html>