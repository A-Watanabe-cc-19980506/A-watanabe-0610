<?php
$n1 = 0; 
$n2 = 1; 
$sum = $n1 + $n2; 

for ($i = 3; $i <= 100; $i++) {
    $n3 = $n1 + $n2;
    $sum += $n3;
    $n1 = $n2;
    $n2 = $n3;
}

echo  $sum;
