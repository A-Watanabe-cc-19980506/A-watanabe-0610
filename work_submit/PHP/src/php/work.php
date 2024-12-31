<?php
  $title = 'PHP LESSON';  

  function calcCircleArea($r) {
    $area = $r * $r * 3.14;
    return "この円の面積は {$area} ㎠です。";
  }

  $str = mb_substr("ビルトイン関数を使ってみよう", 5, 2);
  echo $str;
  echo floor(20.02);
  echo strlen($str)
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
  <body>
    <p>1から100までの数字を表示します。</p>
    <?php
      class Animal {
        public $name;

        function __construct($name)
        { 
          $this->name = $name;
        }
      }

      class Dog extends Animal {

      }
      $d = new Dog("maru");

      echo $d->name;
    ?>
  </body>
</html>
