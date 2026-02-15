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
    function sum($list)
    {
        $ret = 0;
        foreach ($list as $value) {
            $ret += $value;
        }
        echo $ret . "<br>";
    }
    sum($list1);
    sum($list2);
    sum($list3);
    ?>
</body>

</html>