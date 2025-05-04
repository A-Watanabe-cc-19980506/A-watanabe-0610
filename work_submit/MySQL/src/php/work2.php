<?php
define('PAI', 3.14);
$radius = 5;
$area = 5*5*PAI."cm";
echo "半径5cmの円の面積は{$area}です。<br>";
?>

<?php
  var_dump($area);
?>
<?php
function sayHello($greeting){
    echo $greeting;
}
sayHello('こんにちは');
sayHello('hello');
sayHello('good morning');
?>

<?php
$flush = 5;
function sum($flush){
    $sum = flush + 5;
    return $sum; 
}
?>
<?php
$str ="ビルトイン関数を使ってみよう";
echo mb_substr($str,5,2);
?>
<?php
echo floor(20.22);
echo '<br>';
echo (int)20.22;
?>
<?php

$str1 = "ビルトイン関数を使ってみよう";
$str_len1 = mb_strlen($str1);

print($str1.' の文字列の長さは'.$str_len1.'です<br>');

?>


<?php
$var_a = 'sample';
$var_b = 'test';

function printVarA(){
  echo $var_a;
}
function printVarB(){
  $var_b = 'test_function';
  echo $var_b;
}
function printVarC(){
  $var_c = 'example';
  echo $var_c;
}
echo mb_substr($var_a,0,5);
echo mb_substr($var_b,0,5);
echo mb_substr($var_c,0,5);
?>
<?php
$score = 60;
if($score >= 80){
echo "優";
}elseif($score >= 70){
echo "良";
}
else($score < 80){
 "不"
}
?>
<?php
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
foreach ($array_people as $key => $value) {
    if ($key == 'email') {
       break;
    }
            echo $key. '：'. $value. '<br/>';
}
?>
