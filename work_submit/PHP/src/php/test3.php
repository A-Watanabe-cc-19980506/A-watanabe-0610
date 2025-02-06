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
      function mathPlus($suu1,$suu2){
        $plased = $suu1 + $suu2;
        echo "{$suu1} + {$suu2} = {$plased}";
      }
      mathPlus(5,7);
    ?>
    </body>
</html>