<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->


<html>

<body>
    <?php
    $list1 = array(1, 91, 111, 201);
    $list2 = array(1, 100, 101, 301);
    $list3 = array(2000, 2010, 2030, 2040);

    function sumFor($list1)
    {
        $total = 0;
        for ($i = 0; $i < count($list1); $i++) {
            $total += $list1[$i];
        }
        return $total;
    }


    function sumWhile($list2)
    {
        $total = 0;
        $i = 0;
        while ($i < count($list2)) {
            $total += $list2[$i];
            $i++;
        }
        return $total;
    }

    function sumForeach($list3)
    {
        $total = 0;
        foreach ($list3 as $num) {
            $total += $num;
        }
        return $total;
    }

    echo sumFor($list1) . "<br>";
    echo sumWhile($list2) . "<br>";
    echo sumForeach($list3);

    ?>
</body>

</html>