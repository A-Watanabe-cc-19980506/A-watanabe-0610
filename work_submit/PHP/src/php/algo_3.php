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
  echo "<br>";
  echo $score['name']."さんの試験結果は以下の通りです。";
  echo "<br>";
  if($score['point']['国語'] < 30){
    echo "国語は".$score['point']['国語']."点で、成績は不可です。";
    $bad++;
  }elseif(30 <= $score['point']['国語'] && $info[$i]['point']['国語'] <60){
    echo "国語は".$score['point']['国語']."点で、成績は可です。";
  }elseif(60 <= $score['point']['国語'] && $info[$i]['point']['国語'] <80){
    echo "国語は".$score['point']['国語']."点で、成績は良です。";
  }elseif(80 <= $score['point']['国語']){
    echo "国語は".$score['point']['国語']."点で、成績は優です。";
  }
  echo"<br>";
  if($score['point']['数学'] < 30){
    echo"数学は".$score['point']['数学']."点で、成績は不可です。";
    $bad++;
  }elseif(30 <= $score['point']['数学'] && $info[$i]['point']['数学'] <60){
    echo"数学は".$score['point']['数学']."点で、成績は可です。";
  }elseif(60 <= $score['point']['数学'] && $info[$i]['point']['数学'] <80){
    echo"数学は".$score['point']['数学']."点で、成績は良です。";
  }elseif(80 <= $score['point']['数学']){
    echo"数学は".$score['point']['数学']."点で、成績は優です。";
  }

  echo"<br>";
  if($score['point']['英語'] < 30){
    echo"英語は".$score['point']['英語']."点で、成績は不可です。";
    $bad++;
  }elseif(30 <= $score['point']['英語'] && $info[$i]['point']['英語'] <60){
    echo"英語は".$score['point']['英語']."点で、成績は可です。";
  }elseif(60 <= $score['point']['英語'] && $info[$i]['point']['英語'] <80){
    echo"英語は".$score['point']['英語']."点で、成績は良です。";
  }elseif(80 <= $score['point']['英語']){
    echo"英語は".$score['point']['英語']."点で、成績は優です。";
  }
  echo"<br>";
  if($score['point']['理科'] < 30){
    echo"理科は".$score['point']['理科']."点で、成績は不可です。";
    $bad++;
  }elseif(30 <= $score['point']['理科'] && $info[$i]['point']['理科'] <60){
    echo"理科は".$score['point']['理科']."点で、成績は可です。";
  }elseif(60 <= $score['point']['理科'] && $info[$i]['point']['理科'] <80){
    echo"理科は".$score['point']['理科']."点で、成績は良です。";
  }elseif(80 <= $score['point']['理科']){
    echo"理科は".$score['point']['理科']."点で、成績は優です。";
  }
  echo"<br>";
  if($score['point']['社会'] < 30){
    echo"社会は".$score['point']['社会']."点で、成績は不可です。";
    $bad++;
  }elseif(30 <= $score['point']['社会'] && $info[$i]['point']['社会'] <60){
    echo"社会は".$score['point']['社会']."点で、成績は可です。";
  }elseif(60 <= $score['point']['社会'] && $info[$i]['point']['社会'] <80){
    echo"社会は".$score['point']['社会']."点で、成績は良です。";
  }elseif(80 <= $score['point']['社会']){
    echo"社会は".$score['point']['社会']."点で、成績は優です。";
  }

  //２００点以下の時のフィルター
  switch(array_sum($score['point'])){
    case array_sum($score['point']) < 200:
      echo "<br>";
      echo "合計点数が".array_sum($score['point'])."点なので、落第です。";
      break;
  }
  //不可２つ以上で落第の時のフィルター
  if(1 < $bad){
    echo "<br>";
    echo "不可が".$bad."つあるので、落第です。";
  }

  $bad = 0;
  $i++;
  echo "<br>";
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