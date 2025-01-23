<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <p>for文</p>
    <?php
    $list1 = array(1, 91, 111, 201);
    $list2 = array(1, 100, 101, 301);
    $list3 = array(2000, 2010, 2030, 2040);

    // 各要素を表示（必要ならループ）
    for ($i = 0; $i < count($list1); $i++) {
        echo $list1[$i] . "<br>"; 
    }
    $answer1 = array_sum($list1);
    echo $answer1 . "<br>";

    for ($i = 0; $i < count($list2); $i++) {
        echo $list2[$i] . "<br>"; 
    }
    $answer2 = array_sum($list2);
    echo $answer2 . "<br>";

    for ($i = 0; $i < count($list3); $i++) {
        echo $list3[$i] . "<br>"; 
    }
    $answer3 = array_sum($list3);
    echo $answer3 . '<br>';
    ?>

    <p>while文、foreach文</p>
    <?php
    $list1 = array(1, 91, 111, 201);
    $list2 = array(1, 100, 101, 301);
    $list3 = array(2000, 2010, 2030, 2040);

    // 各リストの要素を表示して合計を計算
    $lists = array($list1, $list2, $list3);
    $answers = array();

    foreach ($lists as $listIndex => $list) {
        $i = 0;
        $sum = 0;

        // while文でループ
        while ($i < count($list)) {
            echo $list[$i] . "<br>";
            $sum += $list[$i]; 
            $i++;
        }

        // 合計値を表示
        echo $sum . "<br>";
        $answers[] = $sum;
    }
    ?>


</body>

</html>