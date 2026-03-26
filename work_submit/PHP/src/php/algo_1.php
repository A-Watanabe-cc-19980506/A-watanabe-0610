<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->
<?php
//$list1 = array(1,91,111,201);
function sumWithForeach(array $numbers): int {
    $sum = 0;
    foreach ($numbers as $number) {
        $sum += $number;
    }
    return $sum;
}
$data = [1, 91, 111, 201];
echo sumWithForeach($data);
echo "<br>";
//$list2 = array(1,100,101,301);
$list = array(1,100,101,301);

$sum = 0;

for($i = 0; $i < count($list); $i++){
  $sum += $list[$i];
}

echo $sum;
echo "<br>";
//$list3 = array(2000,2010,2030,2040);
$list = array(2000,2010,2030,2040);

$sum = 0;

for($i = 0; $i < count($list); $i++){
  $sum += $list[$i];
}

echo $sum;




