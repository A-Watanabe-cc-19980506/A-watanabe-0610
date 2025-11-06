<?php
// 生徒ごとの点数データ
$students = [
    "米田" => ["国語" => 40, "数学" => 30, "英語" => 30, "理科" => 20, "社会" => 30],
    "麦田" => ["国語" => 40, "数学" => 20, "英語" => 10, "理科" => 100, "社会" => 70],
    "鈴木" => ["国語" => 80, "数学" => 90, "英語" => 70, "理科" => 100, "社会" => 70],
];

// 評価基準
function getGrade($score)
{
    $eva = '';
    if ($score >= 80) {
        $eva = '優';
    } else if ($score >= 60) {
        $eva = '良';
    } elseif ($score >= 30) {
        return '可';
    } else {
        $eva = '不可';
    }
    return $eva;
}

// 生徒ごとに処理
foreach ($students as $name => $scores) {
    echo "{$name}さんの試験結果は以下になります。<br>";

    $total = 0;
    $failCount = 0;

    foreach ($scores as $subject => $score) {
        $grade = getGrade($score);
        echo "{$subject}は{$score}点で、成績は{$grade}です。<br>";
        $total += $score;
        if ($grade === "不可")
            $failCount++;
    }

    // 落第判定
    if ($failCount >= 2) {
        echo "不可が{$failCount}つあるので、落第です。<br><br>";
    } elseif ($failCount <= 1 && $total < 200) {
        echo "合計点数が{$total}点なので、落第です。<br><br>";
    } else {
        echo "<br><br>";
    }
}
