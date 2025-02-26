<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<html>

<body>
    <?php
    // echo "<h2>アルゴリズム1</h2>";

    //for文
    function forLoop(){
        $list1 = array(1, 91, 111, 201);
        $list2 = array(1, 100, 101, 301);
        $list3 = array(2000, 2010, 2030, 2040);

        for ($i = 1; $i < 4; $i++) {
            $result = array_sum(${"list" . $i});
            echo "$result";
            echo "<br/>";
        }
    }

    //while文
    function whileLoop(){
        $list1 = array(1, 91, 111, 201);
        $list2 = array(1, 100, 101, 301);
        $list3 = array(2000, 2010, 2030, 2040);

        $i = 1;
        while ($i <= 3) {
            $result = array_sum(${"list" . $i});
            echo "$result";
            echo "<br/>";
            $i++;
        }
    }

    //forEach文
    function forEachLoop(){
        $list1 = array(1, 91, 111, 201);
        $list2 = array(1, 100, 101, 301);
        $list3 = array(2000, 2010, 2030, 2040);
        //list1,2,3の配列を作成
        $lists = array($list1, $list2, $list3);

        foreach ($lists as $list) {
            $result = array_sum($list);
            echo "$result";
            echo "<br/>";
        }
    }

    //見本用
    forLoop();
    
    ?>
</body>

</html>
