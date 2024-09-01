<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1,91,111,201);

//for文
$sum = 0;
for($i = 0; $i < count($list1); $i++){//count()は（）内の要素の数を出す
    $sum = $sum + $list1[$i];//変数名[]は配列の中の特定の要素を示す[]の中にはインデックスを指定　インデックス　配列の中の位置　0から始まる
}

echo $sum
?>

<br>

<!--while文-->
<?php
$list2 = array(1,100,101,301);

$i = 0;
$sum = 0;

while($i < count($list2)){
    $sum = $sum + $list2[$i];
    $i++;  
}
echo $sum
?>

<br>

<!--foreach文-->
<?php
$list3 = array(2000,2010,2030,2040);

$sum = 0;
$i = 0;

foreach($list3 as $total){
    $sum = $sum + $total;
}
echo $sum
?>
