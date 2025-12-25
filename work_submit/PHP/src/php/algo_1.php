<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<?php
function sumByFor(array $list): int
{
    $sum = 0;
    $count = count($list);

    for ($i = 0; $i < $count; $i++) {
        $sum += $list[$i];
    }

    return $sum;
}

function sumByWhile(array $list): int
{
    $sum = 0;
    $i = 0;
    $count = count($list);

    while ($i < $count) {
        $sum += $list[$i];
        $i++;
    }

    return $sum;
}

function sumByForeach(array $list): int
{
    $sum = 0;

    foreach ($list as $value) {
        $sum += $value;
    }

    return $sum;
}
?>