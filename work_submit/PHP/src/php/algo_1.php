<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<html>
<header>
    <title>アルゴリズム１</title>
</header>

<body>
    <?php
    function list1_total()
    {
        $list1 = array(1, 91, 111, 201);
        for ($i = 0; $i <= count($list1); $i++) {
            $total = $total + $list1[$i];
        }
        echo $total . '<br>';
    }
    function list2_total()
    {
        $list2 = array(1, 100, 101, 301);
        $i = 0;
        while ($i < count($list2)) {
            $total = $total + $list2[$i];
            ++$i;
        }
        echo $total . '<br>';
    }
    function list3_total()
    {
        $list3 = array(2000, 2010, 2030, 2040);
        foreach ($list3 as $value) {
            $total = $total + $value;
        }
        echo $total . '<br>';
    }
    list1_total();
    list2_total();
    list3_total();
    ?>
</body>

</html>