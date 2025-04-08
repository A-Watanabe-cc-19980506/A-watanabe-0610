<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->


<?php
//問題1　list1 for文
$list1 = array(1,91,111,201);
function sumlist1($list1){
    $sum1 = 0;
    for($i = 0; $i < count($list1); $i++){
        $sum1 += $list1[$i];
    }
    return $sum1;
}

echo sumlist1($list1)."<br>";
?>

<?php
//問題1　list2 while文
$list2 = array(1,100,101,301);
function sumlist2($list2){
    $sum2 = 0;
    $i = 0;
    while($i< count($list2)){
        $sum2 += $list2[$i];
        $i++;
    }
    return $sum2;
}
echo sumlist2($list2)."<br>";
?>

<?php
//問題1　list3 foreach文
$list3 = array(2000,2010,2030,2040);
function sumlist3($list3){
    $sum3 = 0;
    foreach($list3 as $num){
        $sum3
    += $num;
    }
    return $sum3;
}
echo sumlist3($list3)."<br>";
?>