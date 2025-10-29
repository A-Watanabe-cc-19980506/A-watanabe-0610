<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040);

function SumFor ($list) {
    $sum = 0;
    for ($i=0; $i< count($list); $i++) {
        $sum += $list[$i];
    }
    return $sum;
}

function SumWhile ($list){
    $sum = 0;
    $i = 0;
    while ($i < count($list)){
        $sum += $list[$i];
        $i++;
    }
    return $sum;
}

function SumForeach ($list){
    $sum = 0;
    foreach ($list as $num){
        $sum += $num;
    }
    return $sum;
}

echo "SumFor". SumFor($list). <br>;
echo "SumWhile". SumWhile($list). <br>;
echo "SumForeach". SumForeach($list). <br>;