<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
    $list1 = array(1,91,111,201);
    $list2 = array(1,100,101,301);
    $list3 = array(2000,2010,2030,2040);

    function sum($list){
        $total=0;
        for($i=0; $i<count($list);$i++){
            $total += $list[$i];
        }
        return $total;
    }
    echo sum($list1)."<br>";
    echo sum($list2)."<br>";
    echo sum($list3)."<br>";
?>