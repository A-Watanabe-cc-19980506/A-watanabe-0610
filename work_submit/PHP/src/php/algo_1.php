<!-- 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。

$list1 = array(1,91,111,201);
$list2 = array(1,100,101,301);
$list3 = array(2000,2010,2030,2040); -->
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>work1</title>
</head>

<body>
    <p>
    <?php
    //list1の問題

    $list11 = [1,91,111,201];
    $sum  =  0;//足す用の変数

    foreach ($list11 as $value){
        $sum +=$value;//sumとvalueを足して計算を返す
    }
    echo $sum;

    echo '<br>';

    $list12 = [1, 91, 111, 201];
    $sum = 0; // 足す用の変数

    // 配列の要素数分だけループ
    for ($i = 0; $i < count($list12); $i++) {
    $sum += $list12[$i]; // 各要素を足す
}

    echo  $sum;

    echo '<br>';

$list13 = [1, 91, 111, 201];
$total = 0;
$i = 0;

// 配列の要素数だけループ
while ($i < count($list13)) {
    $sum2 += $list13[$i]; // 配列の要素を足す
    $i++; // カウンタを増やす
}

echo  $sum2;

    echo '<br>';

//list2の問題

    $list21 = [1,100,101,301];
    $sum3  =  0;//足す用の変数

    foreach ($list21 as $value){
        $sum3 +=$value;//sumとvalueを足して計算を返す
    }
    echo $sum3;

    echo '<br>';

    $list22 = [1,100,101,301];
    $sum4 = 0; // 足す用の変数

    // 配列の要素数分だけループ
    for ($i = 0; $i < count($list22); $i++) {
    $sum4 += $list22[$i]; // 各要素を足す
}

    echo  $sum4;

    echo '<br>';

$list23 = [1,100,101,301];
$total = 0;
$i = 0;

// 配列の要素数だけループ
while ($i < count($list23)) {
    $sum5 += $list23[$i]; // 配列の要素を足す
    $i++; // カウンタを増やす
}

    echo  $sum5;

    echo '<br>';

//list3の問題

    $list31 = [2000,2010,2030,2040];
    $sum6  =  0;//足す用の変数

    foreach($list31 as $value){
        $sum6 +=$value;//sumとvalueを足して計算を返す
    }
    echo $sum6;

    echo '<br>';

    $list32 = [2000,2010,2030,2040];
    $sum6 = 0; // 足す用の変数

    // 配列の要素数分だけループ
    for ($i = 0; $i < count($list32); $i++) {
    $sum7 += $list32[$i]; // 各要素を足す
}

    echo  $sum7;

    echo '<br>';

$list33 = [2000,2010,2030,2040];
$total = 0;
$i = 0;

// 配列の要素数だけループ
while ($i < count($list33)) {
    $sum8 += $list33[$i]; // 配列の要素を足す
    $i++; // カウンタを増やす
}

echo  $sum8;

    ?>
    </p>

</body>