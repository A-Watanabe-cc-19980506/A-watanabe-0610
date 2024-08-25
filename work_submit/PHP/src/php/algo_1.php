 問題1
for文、while文、foreach文を使用して、リスト内の数字の合計を計算する3つの関数を完成させてください。


<html>
    <?php
    $list1 = array(1,91,111,201);

    $A = 0;
    for ($i = 0;$i < count($list1);$i++){
        if($i < count($list1)-1){
            $A = $list1[$i] + $A;
        }else{
            $A = $list1[$i] + $A;
            echo "<br>";
            echo($A);
        }
    }
    //whileの場合
    $list2 = array(1,100,101,301);
    $B = 0;
    $b = 0;
    while ($b < count($list2)){
        if($b < count($list2)-1){
            $B = $B + $list2[$b];
            $b++;
        }else{
            $B = $B + $list2[$b];
            echo "<br>";
            echo ($B);
            break;
        }
    }
    //foreachの場合
    $list3 = array(2000,2010,2030,2040);
    $C = 0;
    foreach($list3 as $data){
        $C += $data;
    }
    echo "<br>";
    echo "$C";
    ?>
</html>