<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040);

//for文
$puls1 = 0;
for ($i1 = 0; $i1 <4; $i1++){
  $puls1 += $list1[$i1];
}
echo $puls1.'<br>';

//while文
$i2 = 0;
$puls2 = 0;
while ($i2 < 4){
  $puls2 += $list2[$i2];
  $i2++;
}
echo $puls2.'<br>';

//foreach文
$puls3 = 0;
foreach ($list3 as $i3){
  $puls3 += $i3;
} 
echo $puls3;
?>
