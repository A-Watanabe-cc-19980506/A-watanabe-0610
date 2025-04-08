<?php
$title = 'PHP LESSON';
?>

<header>
    <title><?php echo $title ?></title>
</header>

<p></p>
<p>1から100までの数字を表示します。</p>
<?php
for ($i = 1; $i < 101; $i++) {
    echo "{$i}<br>";
}
?>
<?php
//半径５㎝の円の面積を求める式の定義
define('PI', 3.14);
$radius = 5;
$circle_area = $radius * $radius * PI;
//メッセージを変数に格納
$message = "この円の面積は($circle_area)㎠です。";
//メッセージを表示
echo "$message";
?>
<?php
function totalMass($x, $y)
{
    return $x + $y;
}
$result = totalMass(10, 5);
echo "$result";
?>
<br>
<p>mb_subster関数を使う</p>
<?php
//mb_substr関数
$defultMess = "ビルトイン関数を使ってみよう";
$cut_mess = mb_substr($defultMess, 5, 2);
echo $cut_mess;
?>
<p>floor関数を使う</p>
<?php
//floor関数
$test_mass = 20.22;
$test_mass = floor($test_mass);
echo $test_mass;
?>
<p>strlen関数を使う</p>
<?php
//strlen関数
$text_lange = strlen($defultMess);
echo $text_lange;
?>
<p>スコープ範囲の確認用</p>
<?php
$var_a = 'sample';
$var_b = 'test';

function printVarA()
{
    echo $GLOBALS[$var_a];
}
function printVarB()
{
    $var_b = 'test_function';
    echo $var_b;
}
function printVarC()
{
    $var_c = 'example';
    echo $var_c;
}
printVarA();
printVarB();
printVarC();
?>
<br>
<br>

<?php
//テストの点数が80点以上「優」、60～79点「良」、59点以下「不」の条件分岐を作成
$score = 60;
if ($score >= 80) {
    echo "「優」";
} elseif ($score >= 60) {
    echo "「良」";
} else {
    echo "「不」";
}
;
?>
<br>
<?php
//成績が「A」の場合は「おめでとう」、「B」は「もう少し頑張ろう」、「C」は「不合格です
$score2 = "C";
switch ($score2) {
    case "A";
        echo "「おめでとう！」";
        break;
    case "B";
        echo "「もう少し頑張ろう！」";
        break;
    default;
        echo "「不合格です」";
}
;
?>
<br>
<?php
for ($i = 1; $i <= 10; $i++) {
    echo $i;
}
?>
<br>
<?php
$i = 1;
while ($i <= 10) {
    echo $i;
    $i++;
}
?>
<br>
<?php
$array1 = [
    '名前' => 'tanaka',
    '年齢' => '22',
    '趣味' => 'walking'
];

foreach ($array1 as $key => $value) {
    echo "{$key}は{$value}です。";
    echo '<br>';
}
?>

<?php
//1~100までのうち奇数のみを出力、繰り返しごとに改行したうえで3の倍数には数字の後に「!」をつける。
for ($i = 1; $i <= 100; $i += 2) {
    if ($i % 3 == 0) {
        echo "{$i}!<br>";
    } else {
        echo "{$i}<br>";
    }
}
?>
<br>
<?php
//繰り返し構文を使って、「年齢は〇〇歳、メールアドレスは△△です。」という文章を出力する。ただし田中はだめだ。
$array_people = [
    'tanaka' => [
        'age' => 25,
        'email' => 'tanaka@mail.com'
    ],
    'nakamura' => [
        'age' => 27,
        'email' => 'nakamura@mail.com'
    ],
    'takahashi' => [
        'age' => 29,
        'email' => 'takahashi@mail.com'
    ],
];

foreach($array_people as $key => $value){
    if($key === 'tanaka'){
        continue; //tanakaをスキップ
    }

    echo "年齢は{$value['age']}歳、メールアドレスは{$value['email']}です。";
}
?>
<br>
<br>

<?php
class Human{
    public $name;
    public $age;

    function __construct($name,$age){
        $this->name = $name;
        $this->age = $age;
    }

    public function selfIntoroduction(){
        echo "私の名前は{$this->name}です。";
        echo "<br>";
        echo "年齢は{$this->age}歳です。";
    }
}

$tanaka = new Human('田中',25,'陸上');

echo $tanaka->name;
$tanaka->selfIntoroduction();

class sportMan extends Human{
    public $sport;

    function __construct($name, $age,$sport){
        $this->name = $name;
        $this->age = $age;
        $this->sport = $sport;
    }

    function mySport(){
        echo "私の競技は{$this->sport}です。";
    }   
}
$suzuki = new sportMan('鈴木',30,'陸上');

$suzuki->selfIntoroduction();
$suzuki->mySport();
?>

</body>

</html>