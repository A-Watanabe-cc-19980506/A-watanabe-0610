<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
// 1.for文で計算
$list1 = array(1,91,111,201);

$calc1 = 0;
for($i = 0; $i <= count($list1); $i++){
    $calc1 += $list1[$i];
}
echo $calc1;
echo '<br>';

// 2.while文で計算
$list2 = array(1,100,101,301);

$i = 0;
while($i <= count($list2)){
    $calc2 += $list2[$i];
    $i++;
}
echo $calc2;
echo '<br>';

// 3.foreach文で計算
$list3 = array(2000,2010,2030,2040);

$calc3 = 0;
foreach($list3 as $num){
    $calc3 += $num;
}
echo $calc3;
echo '<br>';    
?>
