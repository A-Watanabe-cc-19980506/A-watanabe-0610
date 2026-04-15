<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->


    <?php
    //list1の問題

    $list1 = [1, 91, 111, 201];
    $sum = 0; // 足す用の変数

    // 配列の要素数分だけループ

    $count =count($list1);

    for ($i = 0; $i <= $count; $i++) {
    $sum += $list1[$i]; // 各要素を足す
}
    echo  $sum;

    echo "<br>";

//list2の問題

    $list2 = [1,100,101,301];
    $sum2  =  0;//足す用の変数

    foreach ($list2 as $value){
        $sum2 +=$value;//sumとvalueを足して計算を返す
    }
    echo $sum2;

        echo "<br>";

//list3の問題

$list3 = [2000, 2010, 2030, 2040];
$total = 0;
$i = 0;


$count = count($list3);

while ($i < $count) {
    $total += $list3[$i];
    $i++;
}

echo $total;

    echo "<br>";

    ?>