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
    <br/>
    <?php
      $r = 5;//円半径
      $area = pi() * pow($r,2);
      $sen = 'この円の面積は';
      $answer = '㎠です';

      echo $sen.$area.$answer;
      ?>
    <br/>
    <?php
      var_dump($_GET);
    ?>
    <br/>
    <?php
      var_dump($_POST);
    ?>
    <br/>
    <?php
      var_dump($_SESSION);
    ?>
    <br/>
    <?php
      var_dump(__FILE__);
    ?>
    <br/>
    <?php
      var_dump(__DIR__);
    ?>
    <br/>
    <?php
      var_dump(PHP_VERSION);
    ?>
    <br/>
    <?php
      function sayHello($greeting){
        echo $greeting;
      }
      sayHello('good morning');
    ?>
    <br/>
    <?php
      function two_num($first,$second){
        echo $first + $second;
      }
      two_num('5','6');
    ?>
    <br/>
    <?php
      $text = "ビルトイン関数を使ってみよう";
      $word = mb_substr($text,5,2);
      echo $word;
    ?>
    <br/>
    <?php
      echo floor(20.22);
    ?>
    <br/>
    <?php
      $length = strlen($text);
      echo "1)".$length;
      echo "\n"."2)".strlen($text);
      echo "\n"."3)".strlen("ビルトイン関数を使ってみよう");
    ?>
    <br/>
    <?php
      $var_a = 'sample';
      $var_b = 'test';

      function printVarA(){
        echo $var_a;
      }
      echo $var_a;
      function printVarB(){
        $var_b = 'test_function';
        echo $var_b;
      }
      echo $var_b;
      function printVarC(){
        $var_c = 'example';
        echo $var_c;
      }
      echo $var_c;
    ?>
    <br/>
    <?php
      $points = 60;
     echo 'あなたの成績は、';
     if($points >= 80){
      echo '優';
     }elseif($points >= 60){
      echo '良';
     }else{
      echo '不';
     }
     echo 'です。';
    ?>
    <br/>
    <?php
    $rank = 'E';
    switch($rank){
      case 'A' :
        echo 'おめでとう';
        break;
      case 'B' :
        echo 'もう少し頑張ろう';
        break;
      default:
        echo '不合格です';
    }
    ?>
    <br/>
    <?php
      for($i = 1; $i <= 10; $i++){
        echo $i;  
      }
    ?>
    <br/>
    <?php
      $i = 1;
      while($i <= 10){
        echo $i;
        $i++;  
      }
    ?>
    <br/>
    <?php
      $array = [
        '名前' => '田中',
        '年齢' => '22',
        '趣味' => '散歩'  
      ];
      
      foreach($array as $key => $value){
        echo "{$key}は{$value}です。";
        echo '<br>'; 
      }
    ?>
    <br/>
   <?php
    for ($count=1; $count<=100; $count=$count+2){
      if($count % 3 === 0){
        echo $count."!";
      }else{
        echo $count;
      }
      echo '<br/>';
    } 
    ?>
    <br/>
    <?php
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
      
      foreach($array_people as $name_key => $value_people){
        if($name_key == 'tanaka'){
          continue;
        }else{
          echo "年齢は{$value_people['age']}歳、メールアドレスは{$value_people['email']}です。";
          echo '<br/>';
        }
      }
    ?>
    <br/>
    <?php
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
    ?>
    <?php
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
    ?>
  </body>
</html>