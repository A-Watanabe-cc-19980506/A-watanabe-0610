<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->


<?php
$list1 = [1, 91, 111, 201];
$sum = 0;

for ($i = 0; $i < count($list1); $i++) {
//初期値0 $iに配列数をカウントし格納
  $sum += $list1[$i];
}

echo $sum."<br>";
?>

<?php
$list2 = array(1,100,101,301);
$sum_arr = 0;
$i = 0;

while ($i < count($list2)) {
    $sum_arr += $list2[$i];
    $i++;
}

echo $sum_arr."<br>";
?>

<?php
$list3 = array(2000,2010,2030,2040);
$sum_answer = 0;

foreach ($list3 as $value) {
    $sum_answer += $value;
}

echo $sum_answer."<br>";
?>
