<?php
$circle = 5 * 5 * 3.14;
echo 'この円の面積は', $circle, 'です。';
echo '<br>';



function tasizan($num1, $num2){
  $num1 = 3;
  $num2 = 7;
  $num =  $num1 + $num2;
  return $num;
}
echo tasizan($num1, $num2);
echo '<br>';


$kiridasi = "ビルトイン関数を使ってみよう";
echo mb_substr($kiridasi,5,2,"UTF-8");
echo '<br>';



echo floor(20.22);
echo '<br>';



$section_3 = "ビルトイン関数を使ってみよう";
$section_num = strlen($section_3);
echo $section_num;
echo '<br>';



$test = 45;
$a = 80;
$b = 60;

if($test > $a){
  echo "優";  
}elseif( $test >$b ){
  echo "良";  
}else{
  echo "不";
}
echo '<br>';


$seiseki = "100";

switch($seiseki){
  case 100 :
    echo "おめでとう";
    break;
  case 90 :
    echo "もう少し頑張ろう";
    break;
  default:
    echo "不合格です";
}
