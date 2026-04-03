<?php
$data = [
  ['name' => '中村', 'age' => 27],
  ['name' => '田中', 'age' => 25],
  ['name' => '高橋', 'age' => 29],
  ['name' => '佐藤', 'age' => 21],
  ['name' => '鈴木', 'age' => 31],
];

foreach ($data as $value) {
echo "<div>名前は{$value['name']}です。年齢は{$value['age']}です。</div>";
}
