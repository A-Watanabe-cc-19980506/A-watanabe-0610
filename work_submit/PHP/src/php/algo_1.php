<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
$list1 = array(1, 91, 111, 201);
$list2 = array(1, 100, 101, 301);
$list3 = array(2000, 2010, 2030, 2040);
?>

<?php
function addByFor($list) {
    $add = 0;
    $count = count($list);

    for ($i = 0; $i < $count; $i++) {
        $add += $list[$i];
    }

    return $add;
}
?>
<?php
function addByWhile($list) {
    $add = 0;
    $i = 0;
    $count = count($list);

    while ($i < $count) {
        $add += $list[$i];
        $i++;
    }

    return $add;
}
?>
<?php
function addByForeach($list) {
    $sum = 0;

    foreach ($list as $value) {
        $add += $value;
    }

    return $add;
}
?>

<?php
echo addByFor($list1) . "<br>";
echo addByWhile($list2) . "<br>";
echo addByForeach($list3) . "<br>";
?>