<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1, 91, 111, 201);
$sum = 0;

function forList(){
    global $list1, $sum;
    for ($i = 0; $i < count($list1); $i++) {
    $sum += $list1[$i];
 }
}
forList();
echo "{$sum}<br>";
?>

<?php
$list2 = array(1, 100, 101, 301);
$i = 0;
$total = 0;

function whileList(){
    global $list2,$i,$total;
    while ($i < count($list2)) {
    $total += $list2[$i];
    $i++;
}
}
whileList();
echo $total. "<br>";
?>

<?php
$list3 = array(2000, 2010, 2030, 2040);
$sum = 0;

function foreachList(){
    global $list3,$sum;
    foreach ($list3 as $value) {
    $sum += $value;
}
}

foreachList();
echo "$sum<br>";
?>