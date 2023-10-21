<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
// for文を使ってリスト内の数値を合計する
function questionOne($list) {
    $sum = 0;
    // リスト内の要素を順に取り出し、合計値を計算する
    for ($i = 0; $i < count($list); $i++) {
        $sum += $list[$i];
    }
    return $sum;
}
$list1 = array(1, 91, 111, 201);
$result = questionOne($list1);
echo $result."<br>";
?>

<?php
// while文を使ってリスト内の数値を合計する
function questionTwo($list){
    $sum = 0;
    $index = 0;
    $length = count($list);
    // リスト内の要素を順に取り出し、合計値を計算する
    while($index < $length){
        $sum += $list[$index];
        $index++;
    }
    return $sum;
}
$list2 = array(1,100,101,301);
$result = questionTwo($list2);
echo $result."<br>";
?>

<?php 
// foreach文を使ってリスト内の数値を合計する
$list3 = array(2000,2010,2030,2040);
$sum = 0;
// リスト内の要素を順に取り出し、合計値を計算する
foreach ($list3 as $value) {
    $sum += $value;
}
echo $sum;
?>

