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
      $points = 79;
      if($points >= 80){
        echo "{$points}点のため、判定は「優」。";
      }else if($points >= 60){
        echo "{$points}点のため、判定は「良」。";
      }else{
        echo "{$points}点のため、判定は「不」。";
      }
      $achieve = "C";
      switch($achieve){
        case "A":
          echo "判定：{$achieve}。おめでとう！";
          break;
        case "B":
          echo "判定：{$achieve}。もう少し頑張ろう！";
          break;
        case "C":
          echo "判定：{$achieve}。不合格です……";
          break;
      }
    ?>
    </body>
</html>