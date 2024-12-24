<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<p>【for文】</p>
<?php
    /*for文*/
    $list1 = array(1,91,111,201);
    $sum = 0;
    for($i = 0; $i < count($list1); $i++) {
        $sum += $list1[$i];
    };
    echo $sum ."<br/>";
  
    $list2 = array(1,100,101,301);
    $sum = 0;
    for($i = 0; $i < count($list2); $i++) {
        $sum += $list2[$i];
    };
    echo $sum ."<br/>";

    $list3 = array(2000,2010,2030,2040);
    $sum = 0;
    for($i = 0; $i < count($list3); $i++) {
        $sum += $list3[$i];
    };
    echo $sum ."<br/>";
?>

<p>【while文】</p>
<?php
    /*while文*/
    $list1 = array(1,91,111,201);
    $sum = 0;
    $i = 0;
    $length = count($list1);
    while($i < $length) {
        $sum += $list1[$i];
        $i++;
    }
    echo $sum ."<br/>";

    $list2 = array(1,100,101,301);
    $sum = 0;
    $i = 0;
    $length = count($list2);
    while($i < $length) {
        $sum += $list2[$i];
        $i++;
    }
    echo $sum ."<br/>";

    $list3 = array(2000,2010,2030,2040);
    $sum = 0;
    $i = 0;
    $length = count($list3);
    while($i < $length) {
        $sum += $list3[$i];
        $i++;
    }
    echo $sum ."<br/>";
?>

<p>【foreach文】</p>
<?php
    /*foreach文*/
    $list1 = array(1,91,111,201);
    $sum = 0;
    foreach($list1 as $prices){
        $sum += $prices;
    }
    echo $sum ."<br/>";

    $list2 = array(1,100,101,301);
    $sum = 0;
    foreach($list2 as $prices){
        $sum += $prices;
    }
    echo $sum ."<br/>";

    $list3 = array(2000,2010,2030,2040);
    $sum = 0;
    foreach($list3 as $prices){
        $sum += $prices;
    }
    echo $sum ."<br/>";
?>

