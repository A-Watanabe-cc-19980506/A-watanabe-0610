<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->
<html>

<body>
    <?php
    $list1 = array(1, 91, 111, 201);
    $sum = 0;
    for ($i = 0; $i < count($list1); $i++) {
        $sum += $list1[$i];
    }
    echo $sum . '<br>';

    $list2 = array(1, 100, 101, 301);
    $i = 0;
    $sum = 0;
    while ($i <= count($list2)) {
        $sum += $list2[$i];
        $i++;
    }
    echo $sum . '<br>';

    $sum3 = 0;
    $list3 = array(2000, 2010, 2030, 2040);
    foreach ($list3 as $value3) {
        $sum3 += $value3;
    }
    echo $sum3 . '<br>';
    ?>
</body>

</html>