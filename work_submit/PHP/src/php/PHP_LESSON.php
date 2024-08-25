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
    <?php
    $radius = 5;
    const Pi = 3.14;
    $area = Pi * $radius * $radius;
    $answer = "この円の面積は{$area}㎠です";
    echo $answer
    ?>
    <?php
    $score = 80;
    if ($score >= 80) {
      print "優";
      print "おめでとう";
    } elseif (60 <= $score && $score <= 79) {
      print "良";
      print "もう少し頑張ろう";
    } elseif (0 <= $score && $score <= 59) {
      print "不";
      print "不合格です";
    }
    $score = 60;
    if ($score >= 80) {
      print "優";
      print "おめでとう";
    } elseif (60 <= $score && $score <= 79) {
      print "良";
      print "もう少し頑張ろう";
    } elseif (0 <= $score && $score <= 59) {
      print "不";
      print "不合格です";
    }
    $score = 0;
    if ($score >= 80) {
      print "優";
      print "おめでとう";
    } elseif (60 <= $score && $score <= 79) {
      print "良";
      print "もう少し頑張ろう";
    } elseif (0 <= $score && $score <= 59) {
      print "不";
      print "不合格です";
    }
    ?>
    <br>
    <?php
    $A = 1;
    for ($A = 1; $A <= 100; $A++) {
      if ($A % 2 == 0) {
        //偶数の場合の処理
        echo '<br>';
      } else {
        if($A % 3 == 0) {
          echo "$A";
          echo '!';
        }else {
          echo "$A";
        }
        //奇数の場合の処理,３の倍数で！つける、改行する
      }
    }
    ?>
    <br>
    <?php
    $array = [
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
    foreach($array as $key => $value) {
      if ($key == 'tanaka'){
      continue;
      }else {
        echo '年齢は'.$value['age'].'歳、メールアドレスは'.$value['email'].'です。';
      }
      echo "<br>";
    }
    //田中、中村、高橋はキー、age,emailはデータ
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

    echo $tanaka->name;
    echo "<br>";
    $tanaka->selfIntroduction();
    class sportsMan extends Human{
      public $sport;

      function __construct($sport){
        $this->sport = $sport;
      }
        function mySport(){        
          echo "私の競技は{$this->sport}です。";
        }
    }
    $soccer = new sportsMan('サッカー');
    echo $soccer->name;
    $soccer->mySport(); 
    ?>
  </body>
</html>