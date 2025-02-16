<?php
  $title = 'PHP hands-on';
?>
<html>
  <body>
    <?php
      const pai = 3.14;
      $area = 5 * 5 * pai;
      $answer =  "この円の面積は{$area}㎠です。";
      echo $answer;
    ?>
    <?php
      var_dump($_GET);
    ?>
    <?php
    function sayHello($gree){
      echo $gree;
    }
    sayHello('こんにちは');
    sayHello('hello');
    sayHello('good night');
    ?>

    <?php
      function sum($number1, $number2){
        $answer = $number1 + $number2;
        echo $answer;
      }
      sum(1, 10);
      ?>

    <?php
      $str = "ビルトイン関数を使ってみよう";
      echo mb_substr($str,5,2,"UTF-8");
      echo mb_strlen($str);
      ?>

    <?php
     $number = "20.22";
     echo floor($number);
     ?>


    <?php
    $var_a = 'sample';
    $var_b = 'test';

    function printVarA(){
      echo $var_a;
    }
    function printVarB(){
      $var_b = 'test_function';
      echo $var_b;
    }
    function printVarC(){
      $var_c = 'example';
      echo $var_c;
    }
    printVarA($var_a);
    printVarB();
    printVarC();
    ?>


    <?php
    function test($point){
      if($point >= 80){
        echo "優";
      } elseif(79 > $point && $point>= 60 ){
        echo "良";
      } else {
        echo "不";
      }
    }
    test(70);
    ?>

    <?php
    function score($test){
      switch ($test) {
        case 'A':
          echo "おめでとう";
          break;
        case 'B':
          echo "もう少し頑張ろう";
          break;
        case 'C':
          echo "不合格";
      }
    }
    score('A');
    score('C');
    score('B');
    ?>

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
      echo $tanaka->age;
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
       $hiroshi = new sportsMan('ヒロシ',99,'野球');
       $hiroshi->selfIntroduction();
       $hiroshi->mySport();
    ?>
  </body>
</html>