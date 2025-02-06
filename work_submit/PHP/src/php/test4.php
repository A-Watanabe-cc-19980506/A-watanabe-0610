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
      $text = "ビルトイン関数を使ってみよう";
      $syosu = 20.22;
      $pick = mb_substr($text,5,2);
      $suu_up = floor($syosu);
      $pick_con = mb_strlen($pick);
      echo "{$pick}<br>{$suu_up}<br>{$pick_con}";
    ?>
    </body>
</html>