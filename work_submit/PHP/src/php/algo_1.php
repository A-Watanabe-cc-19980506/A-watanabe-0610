<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->
<?php
$list1 = array(1,91,111,201);
function sumByFor($list){
    $sum = 0;
    $count=count($list);
    for ($i=0; $i < $count;$i++){
    $sum +=$list[$i];
}
echo $sum."<br>";
    }
    sumByFor($list1);

$list2 = array(1,100,101,301);
function sumByWhile($list){
    while($i<$count){
    $sum+=$list[$i];
    $i++;
}
echo $sum."<br>";
}
sumByWhile($list2);

$list3 = array(2000,2010,2030,2040);
function sumByForeach($list){
    $sum=0;
    foreach($list as $value){
        $sum +=$value;
    }
    echo $sum."<br>";
}
sumByForeach($list3);