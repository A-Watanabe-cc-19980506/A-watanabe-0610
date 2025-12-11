<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->


<?php
function subList($numbers){
    $total = 0;

    for($i = 0; $i < count($numbers); $i++){
        $total += $numbers[$i];
    }

    return $total;
}

$list1 = [1,91,111,201];
echo subList($list1);
?>


<?php
function subListwhile($numbers){
    $total = 0;
    $i =0;

    $length = count($numbers);

    while($i < $length){
        $total += $numbers[$i];
        $i++;
    }

    return $total;
}

$list2 = [1,100,101,301];
echo subListwhile($list2);
?>

<?php
function subListForeach($numbers){
    $total = 0;

    foreach($numbers as $num){
        $total += $num;
    }

    return $total;
}

$list3 = [2000,2010,2030,2040];
echo subListForeach($list3);
?>