<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
    $list1 = array(1,91,111,201);
    $list2 = array(1,100,101,301);
    $list3 = array(2000,2010,2030,2040);

    function sumFor($array){
        $sum=0;
        for($i=0; $i<count($array);$i++){
            $sum += $array[$i];
        }
        return $sum;
    }
    echo sumFor($list1)."<br>";
    
    function sumWhile($array){
        $sum=0;
        while ($i < count($array)){
            $sum +=$array[$i];
            $i++;
        }
        return $sum;
    }
        echo sumWhile($list2)."<br>";

    function sumForeach($array){
        $sum=0;
        foreach($array as $num){
            $sum += $num;
        }
        return $sum;
    }
    echo sumForeach($list3)."<br>";
?>