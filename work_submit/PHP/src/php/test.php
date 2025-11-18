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
