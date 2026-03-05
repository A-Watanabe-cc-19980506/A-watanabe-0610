<?php
$data = [
  ['name' => '中村', 'age' => 27],
  ['name' => '田中', 'age' => 25],
  ['name' => '高橋', 'age' => 29],
  ['name' => '佐藤', 'age' => 21],
  ['name' => '鈴木', 'age' => 31]
];

$count = count($data);
for ($i = 0; $i < $count; $i++) {
    $name = $data[$i]['name'];
    $age = $data[$i]['age'];
    echo "名前は" . $name . "です。年齢は" . $age . "歳です。<br>";
}