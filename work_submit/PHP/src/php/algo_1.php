<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
function one($list1){
    $answerone = 0;
    $noloop = count($list1);
    for($ichi =0; $ichi < count($list1); $ichi++){
        $answerone += $list1[$ichi];
    }
    return $answerone;
}

function two($list2){
    $answertwo = 0;
    $ni = 0;
    $noloop = count($list2);
    while($ni < count($list2)){
        $answertwo += $list2[$ni];
        $ni++;
    }
    return $answertwo;
}

function three($list3){
    $answerthree = 0;
    foreach($list3 as $san){
        $answerthree += $san;
    }
    return $answerthree;
}

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040);
echo one($list1) . "<br>";
echo two($list2) . "<br>";
echo three($list3) . "<br>";
