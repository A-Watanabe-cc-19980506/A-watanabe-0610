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
      echo "printVarA()：";
      printVarA();
      echo "<br>printVarB()：";
      printVarB();
      echo "<br>printVarC()：";
      printVarC();
    ?>
    </body>
</html>