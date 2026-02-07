<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

    $list1 = array(1,91,111,201);
    $list2 = array(1,100,101,301);
    $list3 = array(2000,2010,2030,2040);-->

<?php
    $list1 = array(1,91,111,201);
    $list2 = array(1,100,101,301);
    $list3 = array(2000,2010,2030,2040);
//for文での計算
function list1_Sum($list){
    $Sum=0;

    for($i=0;$i<count($list);$i++){
        $Sum+=$list[$i];
    }
    
    return $Sum;
}
//while文での計算
function list2_Sum($list){
    $Sum=0;
    $i=0;

    while ($i<count($list)){
        $Sum+=$list[$i];
        $i++;
    }

    return $Sum;
}
//foreach分での計算
function list3_Sum($list){
    $Sum=0;

    foreach($list as $value){
        $Sum+=$value;
    }

    return $Sum;    
}


echo list1_Sum($list1);
echo "<br>";
echo list2_Sum($list2);
echo "<br>";
echo list3_Sum($list3);
echo "<br>";