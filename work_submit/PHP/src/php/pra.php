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
      const radius = 5;
      $area = radius*radius*3.14;
      $text = "「この円の面積は{$area} ㎠です。」";
      echo $text;

      function add ($x,$y){
        echo $x+$y;
      }
      add(2,3);
      
      $substr = mb_substr('「ビルトイン関数を使ってみよう」',6,2);
      echo $substr;
      $floor = floor(20.22);
      echo $floor;
      $strlen = strlen('「ビルトイン関数を使ってみよう」');
      echo $strlen;
    ?>
    <?php
      var_dump(__FILE__);

      $var_a = 'sample';
      $var_b = 'test';

      function printVarA(){
        global $var_a;
        echo $var_a;
      }
      printVarA();
      function printVarB(){
      $var_b = 'test_function';
      echo $var_b;
      }
      printVarB();
      function printVarC(){
      $var_c = 'example';
      echo $var_c;
      }
      printVarC();

      $a = 90;
      if($a>79){
        echo '優';
      }elseif(80>$a && $a>59){
        echo '良';
      }else{
        echo "不";
      }
      $b = 'A';
      switch($b){
        case 'A':
            echo 'おめでとう<br>';
            break;
        case 'B':
            echo 'もう少し頑張ろう';
            break;
        default:
            echo '不合格です<br>';
      }
      
      for($i =1; $i <101; $i=$i+2){
        if($i%3 == 0){
           echo "{$i}!<br>";
        }else{
           echo "{$i}<br>";
        }
      }
      $array_people = [
       'tanaka' => [
         'age' => 25,
         'email' => 'tanaka@mail.com'
       ],
       'nakamura' => [
         'age' => 27,
         'email' => 'nakamura@mail.com'
       ],
       'takahashi' => [
         'age' => 29,
         'email' => 'takahashi@mail.com'
       ],
      ];
    foreach($array_people as $key => $value){
      if($key == 'tanaka'){
        continue;
      }else{
        echo "「年齢は".$value['age']."歳、メールアドレスは".$value['email']."です。」<br>";
      }
    }

    class Human{
    public $name;
    public $age;

      function __construct($name,$age){
        $this->name = $name;
        $this->age = $age;
      }

      public function selfIntroduction(){
          echo "私の名前は{$this->name}です。";
          echo "<br>";
          echo "年齢は{$this->age}歳です。";
      }    
    }
    $tanaka = new Human('田中',25);
    echo $tanaka->name;
    $tanaka->selfIntroduction();
    class sportsMan extends Human{
      public $sport;

      function __construct($name, $age, $sport){
        $this->name = $name;
        $this->age = $age;
        $this->sport = $sport;
      }
    
      function mySport(){
        echo "私の競技は{$this->sport}です。";
      }
    }
    $sato = new sportsMan('佐藤',26,'サッカー');
    $sato->selfIntroduction();
    $sato->mySport();


     $total = 0;
  $total = array_sum($value['point']);
  foreach($value['point'] as $Subject => $point){
    if($point>=80){
      $result = '優';
    }elseif($point<=80 && $point>=60){
      $result = '良';
    }elseif($point<=60 && $point>=30){
      $result = '可';
    }else{
      $result = '不可';
    }
    continue;
  }
    ?>
  </body>
</html