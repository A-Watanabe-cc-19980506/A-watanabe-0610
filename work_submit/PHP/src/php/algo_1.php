<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
    $list1 = array(1,91,111,201);
    
    $sum1 = 0;
    foreach($list1 as $num1){
        $sum1 += $num1;
    }
    echo $sum1.'</br>';
?>
<?php
    $list2 = array(1,100,101,301);
    
    $sum2 = 0;
    foreach($list2 as $num2){
        $sum2 += $num2;
    }
    echo $sum2.'</br>';
?>
<?php
    $list3 = array(2000,2010,2030,2040);

    $sum3 = 0;
    foreach($list3 as $num3){
        $sum3 += $num3;
    }
    echo $sum3.'</br>';
?>