<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<html>
  <header>
    <title><?php echo $title = 'work.code-strategy.app/work/php/algo_1'?></title>
  </header>
  <body>
    <?php 
      $list1 = array(1,91,111,201);
      $list2 = array(1,100,101,301);
      $list3 = array(2000,2010,2030,2040);
      //list1
      function forSum($list){
        $sum =0;
        for ($i=0; $i <= count($list); $i++){
          $sum += $list[$i];
        }
        return $sum;
      }
      //list2
      function whileSum($list) {
        $sum = 0;
        $i = 0;
        $total = count($list);
        while ($i <= $total) {
          $sum += $list[$i];
          $i++;
        }
        return $sum;
      }
      //list3
      function foreachSum($list) {
        $sum = 0;
        foreach ($list as $num) {
          $sum += $num;
        }
        return $sum;
      }
//演算結果
      echo forSum($list1);
      echo '<br/>';
      echo whileSum($list2);
      echo '<br/>';
      echo foreachSum($list3);
    ?>
  </body>
</html>