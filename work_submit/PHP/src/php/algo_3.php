<?php 
/*評価基準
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
「合計点数がZZ点なので、落第です。」*/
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

//各教科別で評価する
$i = 0;
$bad = 0;

foreach($info as $key => $score){
  echo $score['name']."さんの試験結果は以下の通りです。";
  echo "<br>";
  foreach($info[$key]['point'] as $subject => $result){
    if($result < 30){
      echo $subject."は".$result."点で、成績は不可です。";
      $bad++;
    }elseif(30 <= $result && $result <60){
      echo $subject."は".$result."点で、成績は可です。";
    }elseif(60 <= $result && $result <80){
      echo $subject."は".$result."点で、成績は良です。";
    }elseif(80 <= $result){
      echo $subject."は".$result."点で、成績は優です。";
    }
    echo "<br>";
  }
  //２００点以下の時のフィルター
  switch(array_sum($score['point'])){
    case array_sum($score['point']) < 200:
      echo "合計点数が".array_sum($score['point'])."点なので、落第です。";
      echo "<br>";
      break;
  }
  //不可２つ以上で落第の時のフィルター
  if(1 < $bad){
    echo "不可が".$bad."つあるので、落第です。";
    echo "<br>";
  }
  echo "<br>";
  $bad = 0;
}

//点数によって評価する
/*if($score < 30){
  echo"不可";
}elseif(30 <= $score && $score <60){
  echo"可";
}elseif(60 <= $score && $score <80){
  echo"良";
}elseif(80 <= $score){
  echo"優";
}

//合計によって合否を決定する
function score($info){}
  if(array_sum($info[$i]['point']) < 200){
    echo "<br>";
    echo "合計点数がZZ点なので、落第です。";
    $i++;
  }else{
    echo "<br>";
    echo "不可がXつあるので、落第です。";
  }*/

?>