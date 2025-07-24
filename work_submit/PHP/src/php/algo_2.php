<!--
問題2
配列dataとループを使って以下を表示してください。
名前は中村です。年齢は27歳です。
名前は田中です。年齢は25歳です。
名前は高橋です。年齢は29歳です。
名前は佐藤です。年齢は21歳です。
名前は鈴木です。年齢は31歳です。

$data = [
  ['name' => '中村', 'age' => 27],
  ['name' => '田中', 'age' => 25],
  ['name' => '高橋', 'age' => 29],
  ['name' => '佐藤', 'age' => 21],
  ['name' => '鈴木', 'age' => 31]
];
 -->
<?php
  $data = [
    ['name' => '中村', 'age' => 27],
    ['name' => '田中', 'age' => 25],
    ['name' => '高橋', 'age' => 29],
    ['name' => '佐藤', 'age' => 21],
    ['name' => '鈴木', 'age' => 31]
  ];

  //キーをリネーム
  $data[0]["名前"] = $data[0]["name"];
  unset($data[0]["name"]);
  $data[0]["年齢"] = $data[0]["age"];
  unset($data[0]["age"]);

  $data[1]["名前"] = $data[1]["name"];
  unset($data[1]["name"]);
  $data[1]["年齢"] = $data[1]["age"];
  unset($data[1]["age"]);

  $data[2]["名前"] = $data[2]["name"];
  unset($data[2]["name"]);
  $data[2]["年齢"] = $data[2]["age"];
  unset($data[2]["age"]);

  $data[3]["名前"] = $data[3]["name"];
  unset($data[3]["name"]);
  $data[3]["年齢"] = $data[3]["age"];
  unset($data[3]["age"]);

  $data[4]["名前"] = $data[4]["name"];
  unset($data[4]["name"]);
  $data[4]["年齢"] = $data[4]["age"];
  unset($data[4]["age"]);

  //「歳」を追加
  array_walk_recursive($data, function (&$val, $key) {
    $val = str_replace(27, '27歳', $val);
  });

  array_walk_recursive($data, function (&$val, $key) {
    $val = str_replace(25, '25歳', $val);
  });

  array_walk_recursive($data, function (&$val, $key) {
    $val = str_replace(29, '29歳', $val);
  });

  array_walk_recursive($data, function (&$val, $key) {
    $val = str_replace(21, '21歳', $val);
  });

  array_walk_recursive($data, function (&$val, $key) {
    $val = str_replace(31, '31歳', $val);
  });

  //表示
  foreach($data[0] as $key => $value){
    echo $key."は".$value."です。";
  }
  echo '<br>';

  foreach($data[1] as $key => $value){
    echo $key."は".$value."です。";
  }
  echo '<br>';

  foreach($data[2] as $key => $value){
    echo $key."は".$value."です。";
  }
  echo '<br>';

  foreach($data[3] as $key => $value){
    echo $key."は".$value."です。";
  }
  echo '<br>';

  foreach($data[4] as $key => $value){
    echo $key."は".$value."です。";
  }
?>