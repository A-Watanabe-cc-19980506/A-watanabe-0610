<?php
 $title = 'PHP 練習';  
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
  <body>

    <?php
    $radius = 5;
    const pai = 3.14;
    $area = pai * $radius * $radius;
    $answer = "この円の面積は{$area}㎠です<br>";
    echo $answer
    ?>
    
    <?php
    $score = 80 ;
    if($score >= 80){
      echo "優<br>";
    }elseif($score >= 60){
      echo "良<br>";
    }else{
      echo "不<br>";
    }
    ?>

    <?php
    $rank = "A";
    switch($rank){
      case "A" :
        echo "おめでとう<br>";
        break;
      case "B" :
        echo "もう少し頑張ろう<br>";
        break;
      default:
      echo "不合格です<br>";
    }
    ?>

    <?php
    for($i = 1; $i <= 100; $i+=2){
      $count = $i; 
      if($i % 3 === 0){
        $count .= "!";
      }
     echo $count . "<br>";
    }
    ?>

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
      //スキップ
      }else {
        echo '年齢は'.$value['age'].'歳、メールアドレスは'.$value['email'].'です。';
      }
      echo "<br>";
    }
    //田中、中村、高橋はキー
    ?>
    <!-- 設計図最初 -->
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
        // 設計図最後
        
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