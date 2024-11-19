<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->
<?php
        $list1 = array(1,91,111,201);
        $list2 = array(1,100,101,301);
        $list3 = array(2000,2010,2030,2040);
        
        //for
        for($i = 0; $i < count($list1); $i++){
            $num1 += $list1[$i];
        }
        echo $num1,"<br>";
        //while
        $x=0;
        while($x <= count($list2)){
            $num2 += $list2[$x];
            $x++;
        }
        echo $num2,"<br>";

        //foreach
        // $num3 =0;
        foreach($list3 as $value){
            $num3 += $value;
        }
        echo $num3,"<br>";
        ?>
