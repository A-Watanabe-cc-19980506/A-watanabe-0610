<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$numbers = array(1, 91, 111, 201);
$sum = 0;

for ($i = 0; $i < count($numbers); $i++) {
    $sum += $numbers[$i];
}

echo "for文の合計: " . $sum; // 出力: for文の合計: 404
?>

<?php
$numbers = array(1, 100, 101, 301);
$sum = 0;
$i = 0;

while ($i < count($numbers)) {
    $sum += $numbers[$i];
    $i++;
}

echo "while文の合計: " . $sum; // 出力: while文の合計: 503
?>

<?php
$numbers = array(2000, 2010, 2030, 2040);
$sum = 0;

foreach ($numbers as $num) {
    $sum += $num;
}

echo "foreach文の合計: " . $sum; // 出力: foreach文の合計: 8080
?>


