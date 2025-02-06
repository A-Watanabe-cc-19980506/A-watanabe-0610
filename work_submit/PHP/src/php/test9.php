<?php
 $title = 'PHP LESSON';  
?>
<html>
    <header>
        <title><?php echo $title ?></title>
    </header>
    <body>
    <p></p>
    <?php
    // 親クラス作成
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
    echo "{$tanaka->name}<br><br>";
    $tanaka->selfIntroduction(); 

    
    // 親クラスから子クラスに継承
    class sportsMan extends Human{
      public $sport;
    
      function __construct($name, $age, $sport){
        $this->name = $name;
        $this->age = $age;
        $this->sport = $sport;
      }
    
      function mySport(){
        echo "<br>私の競技は{$this->sport}です。";
      }
      
    }
    $nakada = new sportsMan('中田',21,'ソフトテニス');
    $nakada->mySport();
    
       ?>
    </body>
</html>