<?php
 $title = 'PHP LESSON';  
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
  <body>
    <p>1から100までの数字を表示します。</p>
    <?php
      for($i =1; $i <101; $i++){
        echo "{$i}<br>";
      } 
    ?>
  </body>
</html>

<?php
// 円周率を定義
define('PI', 3.14159);

// 半径を変数に設定
$radius = 5;

// 面積を計算
$area = PI * pow($radius, 2);

// 結果を表示
echo "半径 $radius cm の円の面積は $area cm² です。";
?>


<!-- 足し算する関数 -->
<?php
function add($a, $b) {
    return $a + $b;
}

echo add(5, 3); // 出力: 8
?>

<?php
function getGrade($score) {
    if ($score >= 80) {
        return "優";
    } elseif ($score >= 60) {
        return "良";
    } else {
        return "不";
    }
}
?>

<?php
$grade = 'B';

switch ($grade) {
    case 'A':
        echo "おめでとう";
        break;
    case 'B':
        echo "もう少し頑張ろう";
        break;
    case 'C':
        echo "不合格です";
        break;
    default:
        echo "成績が評価対象外です";
        break;
}
?>

<?php
for ($i = 1; $i <= 100; $i++) {
    if ($i % 2 === 0) continue;  // 偶数はスキップ
    echo $i;
    if ($i % 3 === 0) echo "！";
    echo "\n";
}
?>

<?php
$people = [
    ['age' => 25, 'email' => 'tanaka@mail.com'nakamura@mail.com],
    ['age' => 27, 'email' => 'nakamura@mail.com'],
    ['age' => 29, 'email' => 'takahashi@mail.com'],
];

for ($i = 0, $len = count($people); $i < $len; $i++) {
    echo "年齢は{$people[$i]['age']}歳、メールアドレスは{$people[$i]['email']}です。\n";
}
?>

<?php
class ParentClass {
    protected $parentProp; 

    public function __construct($value) {
        $this->parentProp = $value;
    }

    public function getParentProp() {
        return $this->parentProp;
    }
}

class ChildClass extends ParentClass {
    public function printParentProp() {
        echo "親のプロパティ：{$this->parentProp}\n";
    }

    public function printViaMethod() {
        echo "親のプロパティ(getter)：{$this->getParentProp()}\n";
    }
  }
?>

