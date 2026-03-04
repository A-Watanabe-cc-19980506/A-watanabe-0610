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

foreach ($info as $student) {
    echo "{$student['name']}さんの試験結果は以下になります。<br>";

    $totalPoint = 0;
    $fCount = 0; 

    foreach ($student['point'] as $subject => $point) {
        // 成績判定
        if ($point >= 80) {
            $grade = "優";
        } elseif ($point >= 60) {
            $grade = "良";
        } elseif ($point >= 30) {
            $grade = "可";
        } else {
            $grade = "不可";
            $fCount++;
        }

        echo "{$subject}は{$point}点で、成績は{$grade}です。<br>";
        $totalPoint += $point;
    }

    // 落第判定
    if ($fCount >= 2) {
        echo "不可が{$fCount}つあるので、落第です。<br>";
    } elseif ($totalPoint < 200) {
        echo "合計点数が{$totalPoint}点なので、落第です。<br>";
    }
    echo "<br>"; 
}