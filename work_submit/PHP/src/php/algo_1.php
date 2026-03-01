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
    function sumByForeach($list)
    {
        $ret = 0;
        foreach ($list as $value) {
            $ret += $value;
        }
        echo $ret . "<br>";
    }
    function sumByWhile($list)
    {
        $ret = 0;
        $i = 0;
        while ($i < count($list)):
            $ret += $list[$i];
            $i++;
        endwhile;
        echo $ret . "<br>";
    }
    function sumByFor($list)
    {
        $ret = 0;
        for ($i = 0; $i < count($list); $i++) {
            $ret += $list[$i];
        }
        echo $ret . "<br>";
    }
    sumByForeach($list1);
    sumByWhile($list2);
    sumByFor($list3);
    ?>
</body>

</html>