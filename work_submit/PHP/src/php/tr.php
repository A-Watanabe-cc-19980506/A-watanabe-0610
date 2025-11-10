<?php
 $title = 'PHP LESSON';  
  const PI = 3.14;
  $radius = 5;
  $area = PI * $radius * $radius;
  $message = "この円の面積は{$area}㎠です。";
?>

<html>
  <header>
    <title><?php echo $title ?></title><?php echo $message ?>
  </header>
  <body>
    <p>1から100までの数字を表示します。</p>
    <?php
      for($i =1; $i <101; $i++){
        echo "{$i}<br>";
      } 
    ?>
    <p><?php echo $message ?></p>
    <?php
      var_dump($_GET);
    ?>

    <p><?php
      function add($a,$b){
        return $a + $b;
      }
      $result = add(20,15);
      echo $result;
      ?>
    </p>
    <P>
      <?php
        $text = "ビルトイン関数を使ってみよう";
        $word = mb_substr($text,5,2);
        echo $word;
        $number = 20.22;
        $fullNumber = floor($number);
        echo $fullNumber;

        echo strlen ($word);
      ?>
    </p>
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
      printVarA(); // sample
      printVarB(); // test_function
      printVarC(); //example
    ?>
    <?php
    $score = 75;
    if ($score >= 80) {
        echo "優";
    } elseif ($score >= 60) {
        echo "良";
    } else {
        echo "不";
    }
    ?>

    <?php
    for($i = 1;$i <= 100;$i++){
      if ($i % 2 != 0) {
       if($i % 3 == 0){
        echo $i . "!<br>";
        echo $i . "<br>";
       }
      }
    }
    ?>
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
    foreach($array_people as $name => $info){
      if ($name == "tanaka"){
        continue;
      }
      echo "年齢は{$info['age']}、メールアドレスは{$info['email']}です。";
    }
    ?>
    <?php
    class Human{
      public $name;
      public $age;

      function __construct($name, $age){
        $this->name = $name;
        $this->age = $age;
      }

      function myProfile(){
        echo "私の名前は{$this->name}、{$this->age}歳です。";
      }
    }
    class SportMan extends Human{
      public $spot;

      function __construct($name,$age,$spot){
        parent::__construct($name,$age);
        $this->sport = $spot;
      }
      function mySport(){
        echo "私の競技は{$this->sport}です";
      }
    }
    $player = new SportMan("田中",20,"サッカー");

    $player->myProfile();
    $player->mySport();
    ?>
  </body>
</html>