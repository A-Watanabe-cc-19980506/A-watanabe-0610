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
    for($i = 1;$i <= 100;$i++){
      if($i % 2 == 0){
        if($i % 3 == 0){
        echo "{$i}!<br>";
      }else{
        echo "{$i}<br>";
      }
    }
    }
    $array = [
      '名前' => '田中',
      '年齢' => '22',
      '趣味' => '散歩'  
    ];
    
    foreach($array as $key => $value){
      echo "{$key}は{$value}です。";
      echo '<br>'; 
    }
      $array_people = [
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
      foreach($array_people as $keys => $value){
        $name = $keys;
        if($name == 'tanaka'){
          continue;
        }
      echo "年齢は{$array_people[$name]['age']}歳、メールアドレスは{$array_people[$name]['email']}です。<br>";
      }
       ?>
    </body>
</html>