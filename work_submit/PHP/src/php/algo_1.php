<!--問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); --> 


<?php
echo '<br>';
// while文
function sumarray($array){
  $sum = 0;
  $i = 0;
  while ($i < count($array)) {
    $sum += $array[$i];
    $i++;
  }
  return $sum;
}

$list1 = array(1,91,111,201);
echo sumarray($list1);
echo '<br>';


// for文
function sumarray_2($array){
  $sum = 0;
  for ($i = 0; $i < count($array); $i++) {
   $sum += $array[$i];
  }
  return $sum;
}

$list2 = array(1,100,101,301);
echo sumarray_2($list2);
echo '<br>';


// foreach文
function sumArray_3($array) {
  $sum = 0;
  foreach ($array as $value) {
    $sum += $value;
  }
  return $sum;
}
$list3 = array(2000,2010,2030,2040);
echo sumarray_3($list3);

?>