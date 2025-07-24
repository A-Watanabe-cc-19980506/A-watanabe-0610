 <!-- 
 配列infoを使って、以下の表示を実現してください。
 
$info = [
  [
    'name' => '米田',
    'point' => [
      '国語' => 40,
      '数学' => 30,
      '英語' => 30,
      '理科' => 20,
      '社会' => 30,
    ]
  ],
  [
    'name' => '麦田',
    'point' => [
      '国語' => 40,
      '数学' => 20,
      '英語' => 10,
      '理科' => 100,
      '社会' => 70,
    ]
  ],
  [
    'name' => '肉倉',
    'point' => [
      '国語' => 80,
      '数学' => 90,
      '英語' => 70,
      '理科' => 100,
      '社会' => 70,
    ]
  ]
];

米田さんの試験結果は以下になります。
国語は40点で、成績は可です。
数学は30点で、成績は可です。
英語は30点で、成績は可です。
理科は20点で、成績は不可です。
社会は30点で、成績は可です。
合計点数が150点なので、落第です。

麦田さんの試験結果は以下になります。
国語は40点で、成績は可です。
数学は20点で、成績は不可です。
英語は10点で、成績は不可です。
理科は100点で、成績は優です。
社会は70点で、成績は良です。
不可が2つあるので、落第です。

肉倉さんの試験結果は以下になります。
国語は80点で、成績は優です。
数学は90点で、成績は優です。
英語は70点で、成績は良です。
理科は100点で、成績は優です。
社会は70点で、成績は良です。

評価基準
80点以上=優
60点以上=良
30点以上=可
30点未満=不可

前提条件
各強化の点数は0~100点とする。

落第
・不可の数が2個以上ある場合は、最後の一文に以下を追加してください。
「不可がXつあるので、落第です。」

・不可が1個以下かつ合計点数が200点未満の場合は、最後の一文に以下を追加してください。
「合計点数がZZ点なので、落第です。」


-->

<?php
  $info = [
    [
      'name' => '米田',
      'point' => [
        '国語' => 40,
        '数学' => 30,
        '英語' => 30,
        '理科' => 20,
        '社会' => 30,
      ]
    ],
    [
      'name' => '麦田',
      'point' => [
        '国語' => 40,
        '数学' => 20,
        '英語' => 10,
        '理科' => 100,
        '社会' => 70,
      ]
    ],
    [
      'name' => '肉倉',
      'point' => [
        '国語' => 80,
        '数学' => 90,
        '英語' => 70,
        '理科' => 100,
        '社会' => 70,
      ]
    ]
  ];


  /*米田さん*/

  //点数判定
  echo $info[0]['name']."さんの試験結果は以下になります。<br>";

  foreach($info[0]['point'] as $key => $value){
    echo $key."は".$value."点で、成績は";
    if(80 <= $value){
      echo '優です。<br>';
    }elseif(60 <= $value && $value < 80){
      echo '良です。<br>';
    }elseif(30 <= $value && $value < 60){
      echo '可です。<br>';
    }else{
      echo '不可です。<br>';
    }
  }

  //結果
  $count0_under30 = array_filter($info[0]['point'], function($value_count0) {
      return $value_count0 < 30;
  });
  $count0 = count($count0_under30);

  $sum0 = 0;
  foreach($info[0]['point'] as $value_sum0){
    $sum0 += $value_sum0;
  }

  if($count0 >= 2){
    echo "不可が".$count0."つあるので、落第です。<br>";
  }elseif($count0 <= 1 && $sum0 < 200){
    echo "合計点数が".$sum0."点なので、落第です。<br>";
  }else{
    echo '';
  }
  echo '<br>';


  /*麦田さん*/

  //点数判定
  echo $info[1]['name']."さんの試験結果は以下になります。<br>";

  foreach($info[1]['point'] as $key => $value){
    echo $key."は".$value."点で、成績は";
    if(80 <= $value){
      echo '優です。<br>';
    }elseif(60 <= $value && $value < 80){
      echo '良です。<br>';
    }elseif(30 <= $value && $value < 60){
      echo '可です。<br>';
    }else{
      echo '不可です。<br>';
    }
  }

  //結果
  $count1_under30 = array_filter($info[1]['point'], function($value_count1) {
      return $value_count1 < 30;
  });
  $count1 = count($count1_under30);

  $sum1 = 0;
  foreach($info[1]['point'] as $value_sum1){
    $sum1 += $value_sum1;
  }

  if($count1 >= 2){
    echo "不可が".$count1."つあるので、落第です。<br>";
  }elseif($count1 <= 1 && $sum1 < 200){
    echo "合計点数が".$sum1."点なので、落第です。<br>";
  }else{
    echo '';
  }
  echo '<br>';

  
  /*肉倉さん*/

  //点数判定
  echo $info[2]['name']."さんの試験結果は以下になります。<br>";

  foreach($info[2]['point'] as $key => $value){
    echo $key."は".$value."点で、成績は";
    if(80 <= $value){
      echo '優です。<br>';
    }elseif(60 <= $value && $value < 80){
      echo '良です。<br>';
    }elseif(30 <= $value && $value < 60){
      echo '可です。<br>';
    }else{
      echo '不可です。<br>';
    }
  }

  //結果
  $count2_under30 = array_filter($info[2]['point'], function($value_count2) {
      return $value_count2 < 30;
  });
  $count2 = count($count2_under30);

  $sum2 = 0;
  foreach($info[2]['point'] as $value_sum2){
    $sum2 += $value_sum2;
  }

  if($count2 >= 2){
    echo "不可が".$count2."つあるので、落第です。<br>";
  }elseif($count2 <= 1 && $sum2 < 200){
    echo "合計点数が".$sum2."点なので、落第です。<br>";
  }else{
    echo '';
  }
  /*
  foreach($info as $value){
    echo $value['name']."さんの試験結果は以下になります。<br>";

  foreach($info[0]['point'] as $key => $value){
    echo $key."は".$value."点で、成績は";
    if(80 <= $value){
        echo '優です。<br>';
      }elseif(60 <= $value && $value < 80){
        echo '良です。<br>';
      }elseif(30 <= $value && $value < 60){
        echo '可です。<br>';
      }else{
        echo '不可です。<br>';
      }
  }
  echo '<br>';

  }
  */

  echo '<br>';
  
?>