<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->
<?php
$list1 = array(1,91,111,201);
function sumByFor($list){
    $sum = 0;
    for ($i=0; $i < count($list);$i++){
        $sum +=$list[$i];
        }
        echo $sum."<br>";
    }
    sumByFor($list1);
?>

<?php
$list2 = array(1,100,101,301);
$sum_while =0;
$i = 0;
while ($i < count($list2)){
$sum_while +=$list2[$i];
$i++;
} 
echo $sum_while."<br>";
?>

<?php
$list3 = array(2000,2010,2030,2040);
$sum_foreach3 = 0;
foreach($list3 as $value){
    $sum_foreach3+=$value;
}
echo $sum_foreach3."<br>";
?>