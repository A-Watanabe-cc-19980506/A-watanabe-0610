<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
 $title = 'PHP LESSON';  
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
    <body>
        <?php
          $list1 = array(1, 91, 111, 201);
          $list2 = array(1, 100, 101, 301);
          $list3 = array(2000, 2010, 2030, 2040);
          
          // for文を使用した関数(list1)
          function sumFor($list) {
            $sum = 0;
            for($i = 0;$i < count($list); $i++) {
                $sum += $list[$i];
            }
              return $sum;
          }

          echo  sumFor($list1);    
          echo "<br>";
          
          
           // While文を使用した関数(list2)
           function sumWhile($list){
            $sum = 0;
            $i = 0;
            while($i < count($list)){
                $sum += $list[$i];
                $i++;
            }
            return $sum;
           }

           echo  sumWhile($list2) . "\n";   
           echo "<br>";

        // foreach文を使用した関数(list3)
        function sumForeach($list){
            $sum = 0;
            foreach($list as $item){
                $sum += $item;
            }
            return $sum;
           }

           echo  sumWhile($list3) . "\n";   
           echo "<br>";

        ?>

    </body>
  </html>