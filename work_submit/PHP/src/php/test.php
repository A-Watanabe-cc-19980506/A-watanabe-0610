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
    <h2>hands on</h2>
    <h3>変数と定数</h3>
    <p>半径5cmの円の面積を求めなさい。（円周率は3.14）</p>
    <?php
      const PI = 3.14; /*pi [pái]＝円周率*/
      $SurfaceArea = PI * (5*5);
      $answer = "この円の面積は{$SurfaceArea}㎠です。"; /*{}で変数名を囲むとスペースがいらない*/
      echo $answer;
    ?>
    <h3>定義済み変数と定義済み定数</h3>
    <p>$_GET定数の中身を見てみよう</P>
    <?php
      var_dump($_GET);
    ?>
    <h3>関数</h3>
    <p>引数に数字を2つ渡して足し算する関数を作ろう
    </p>
    <?php
      function sum ($num1, $num2){
        echo $num1 + $num2;
      }
      sum(10, 5);
    ?>
    <h3>ビルトイン関数</h3>
    <p>（1）mb_substrを使って以下の文字列から「関数という文字列を切り出して変数に格納しよう</p>
    <p>「ビルトイン関数を使ってみよう」</p>
    <?php
      $str = "ビルトイン関数を使ってみよう";
      $str2 = mb_substr($str,5,2,"UTF-8");
      echo $str2;
    ?>
    <p>（2）floor関数を使って「20.22」の小数点以下を切り捨てしよう</P>
    <?php
      echo floor(20.22);
    ?>
    <p>（3）strlen関数を使って（1）の変数に格納された文字列の長さを出力しよう</p>
    <?php
      $length = strlen($str2);
      echo $length;
    ?>
    <h3>変数のスコープ</h3>
    <p>以下のソースで変数・関数各3つのうち、出力できるもの、できないものを確認しよう</p>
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
    ?>
    <h3>条件分岐</h3>
    <p>（1）テストの点数が80点以上の場合は「優」、60～79点の場合は「良」、それ以下の場合は「不」と出力する条件分岐を書こう</p>
    <?php
      $score = 93;

      if($score >= 80){
        echo "優";
      }elseif($score >= 60){
        echo "良";
      }else{
        echo "不";
      }
    ?>
    <p>（2）成績がAの場合は「おめでとう」、Bの場合は「もう少し頑張ろう」、Cの場合は「不合格です」と出力する条件分岐を書こう</p>
    <?php
      $scoreA = "B";

      switch($scoreA){
        case "A";
          echo "おめでとう";
          break;
        case "B";
          echo "もう少し頑張ろう";
          break;
        case "C";
          echo "不合格です";
          break;
      }
    ?>
    <h3>繰り返し</h3>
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
    <p>（1）1から100までのうち奇数だけ出力する繰り返しを書こう。<br>また、繰り返しごとに改行して、3の倍数には数字の後に「!」をつけよう。</p>
    <?php
      for($i =1; $i <101; $i = $i + 2){ /*増減式：「$i+2 = 1に2ずつ足す」⇒奇数出力*/
        if(($i % 3) === 0){ /*($i % 3) === 0：$1が3で割り切れたら(余りが0になったら)3の倍数である*/
          echo "{$i}!<br>"; /*3の倍数だったら数字の後ろに「!」を出力*/
        }else{
          echo "{$i}<br>"; /*それ以外(3の倍数以外)の場合は普通に数字のみを出力*/
        }
      }
    ?>
    <p>（2）指定の配列から繰り返し構文を使って、「年齢は○○歳、メールアドレスは△△です。」という文章を出力しよう。<br>ただし、tanakaさんの情報は出力しないようにしよう。</p>
    <?php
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

      foreach($array_people as $key => $value){
        if($key === 'tanaka'){
          continue;
        }
        echo "年齢は{$value['age']}歳、メールアドレスは{$value['email']}です。<br>";
      }
    ?>
  </body>
</html>