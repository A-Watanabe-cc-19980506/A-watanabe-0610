<?php
 $title = 'PHP LESSON';  
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
  <body>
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
      echo "<br>";
      $tanaka->selfIntroduction();

      echo "<br>";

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

      $suzuki = new sportsMan('鈴木',19,'野球');

      echo $suzuki->name;

    ?>  
    <p></p>
    <!--<p>1から100までの数字を表示します。</p>
      <?php
        for($i =1; $i <101; $i++){
          echo "{$i}<br>";
        } 

        const pi = 3.14;
        $menseki = 5 * 5 * pi;
        $message = "この円の面積は" . $menseki . "㎠です。";
        echo $message;

        
        var_dump(__FILE__);
      ?>
  <p> -->
     <?php
        function sayHello(){
          echo 'hello!';
        }

        sayHello();

      ?>
  </p>
  <p> 
    <?php
      function plusnum($x,$y){
        $result = $x + $y;
        echo $result;
      }

      plusnum(1,2);
      plusnum(100,2);
    ?>
  </p>
  <p>
    <?php
      plusnum(105,200);
    ?>
  </p>
  <p>
    <?php
      $str = 'ビルトイン関数を使ってみよう';
      $result2 = mb_substr($str,5,2);
      echo $result2;

      echo strlen($result2);
    ?>
  </p>

  <p>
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

  ?>
  </p>

  <p>
  <?php
    printVarA();
  ?>
  </p>
  <p>
  <?php
    printVarB();
  ?>
  </p>
  <p>
  <?php
    printVarC();
  ?>
  </p>
  <p>
  <?php
    echo $var_a
  ?>
  </p>
  <p>
  <?php
    $testsc = 100;
    if($testsc >= 80){
      echo '優';
    }elseif($testsc >= 60){
      echo '良';
    }else{
      echo '不';
    }
  ?>
  </p>
  <p>
  <?php
    $eval = 'A';
    switch($eval){
      case 'A' : 
        echo 'おめでとう';
        break;
      case 'B' :
        echo 'もう少し頑張ろう';
        break;
      case 'C' :
        echo '不合格です'; 
        break;
    }        
  ?>
  </p>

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

<p>  </p>
    <?php
      for($i =1; $i <101; $i++){
        if($i & 1){
          if($i % 3 == 0){
            echo "{$i}!<br>";
          }else{
            echo "{$i}<br>";
          }
        }
      }

    ?>
<p>  </p>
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

  foreach($array_people as $key => $vals){
    if ($key == 'tanaka'){ //合格者はスキップする
      continue;//以下の処理はスキップし、次のループ処理を行う。
    }
    echo "年齢は{$vals['age']}は{$vals['email']}です。";
    echo '<br>'; 
  }
  
?>
    

  </body>
</html>
