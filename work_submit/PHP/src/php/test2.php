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
      var_dump($_GET);
      $math = 5 * 5 * 3.14;
      echo "この円の面積は{$math}㎠です。";
    ?>
    </body>
</html>