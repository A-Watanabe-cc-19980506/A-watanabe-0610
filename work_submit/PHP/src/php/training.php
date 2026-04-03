<?php

use LDAP\Result;
  $title = 'PHP LESSON';
?>

<html>
  <header>
    <title><?php echo $title ?></title>
  </header>
  <body>
    <!-- <p>1から100までの数字を表示します。</p>-->
    <?php 
//       const Pi = 3.14;
//       $line = 5;
//       $menseki = $line*Pi;
//       $result= "この円の面積は{$menseki}c㎡です";
//       echo $result;

//       sayHello('こんちは');
//       sayHello('你好');
//       function sayHello($greeting){
//         echo $greeting;
//       }

//       $x=3;
//       $y=4;
//       calc($x,$y);
//       function calc($x,$y){
//         echo $x+$y;
//       }

//       echo '<br>';
//       $str='ビルトイン関数を使ってみよう';
//       $str2 = mb_substr($str,5,2);
//       echo $str2;
//       $z=20.22;
//       echo '<br>';
//       echo floor($z);
//       echo '<br>';
//       echo strlen($str2);

//       ?>
//       <?php
//         $var_a = 'sample';
//         $var_b = 'test';

//         function printVarA(){
//           // echo $var_a;
//         }
//         printVarB();
//         function printVarB(){
//           $var_b = 'test_function';
//           echo $var_b;
//         }
//         printVarC();
//         function printVarC(){
//           $var_c = 'example';
//           echo $var_c;
//         }

//         $x = 8;
//         if($x>10){
//           echo "上";
//         }elseif($x>7){
//           echo "真ん中";
//         }else{
//           echo "一番下";
//         }

//         echo "<br>";

//         $x= 3;
//         switch($x){
//           case 8:
//             echo "8";
//             break;
//           case 7:
//             echo "7";
//             break;
//           default:
//             echo "それ以外";
//             break;
//         }










// $result = 100;
//             if($result>=80){
//                 echo "優";
//             }elseif($result>=60){
//                 echo "良";
//             }else{
//                 echo "不";
//             }


// $result = "D";
//             switch($result){
//               case "A":
//                 echo "おめでとう";
//                 break;
//               case "B":
//                 echo "もう少し頑張ろう";
//                 break;
//               case "C":
//                 echo "不合格です";
//                 break;
//             }

//             echo "<br>";
//                 for($i = 1; $i <=10; $i++){
//                   echo $i;
//                 }
//                 echo "<br>";
//               while($i<20){
//                 echo $i;
//                 $i++;
//               }
//                 $array = [
//                   '名前' => '田中',
//                   '年齢' => '22',
//                   '趣味' => '散歩'
//                 ];

//             foreach($array as $data){
//               // valueのほうだけ出てくる
//                 echo $data;
//             }

//             foreach($array as $key => $value){
//                 echo "{$key}は{$value}です。";
//                 echo '<br>';
//             }

//             for($i=1;$i<100;$i++){
//                 if($i%3==0){
//                   echo "{$i}!";
//                 }else{
//                   echo $i;
//                 }
//                 echo "<br>";
//             }

//             $array_people = [
//               'tanaka' => [
//                 'age' => 25,
//                 'email' => 'tanaka@mail.com'
//               ],
//               'nakamura' => [
//                 'age' => 27,
//                 'email' => 'nakamura@mail.com'
//               ],
//               'takahashi' => [
//                 'age' => 29,
//                 'email' => 'takahashi@mail.com'
//               ],
//             ];

// // $array['age']で、配列から特定の要素を拾える
//             foreach($array_people as $key => $users){
//               if($users!=$array_people['tanaka']){
//                     echo "年齢は{$users['age']}歳、メールアドレスは{$users['email']}です。";
//               }             
//             }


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

                  class sportsMan extends Human{
                      public $sport;

                      function __construct($name, $age, $sport){
                        $this->name = $name;
                        $this->age = $age;
                        $this->sport = $sport;
                      }

                      function mySport(){
                        echo "私の競技は{$this->sport}です。";
                      }
                    }

                  $tanaka = new Human('田中',25);
                  echo $tanaka->name;
                  $tanaka->selfIntroduction();
                  $nakamura = new sportsMan("中村",25,"サッカー");
                  $nakamura -> selfIntroduction();
                  $nakamura -> mySport();
        ?>
    <?php
      echo "<br>";
      var_dump($_GET);
      $i=0;
      $i+=10;
      echo $i;
      $j = "あああああ";
              $tanaka = [
                'age' => 25,
                'name' => '',
                'email' => 'tanaka@mail.com'
              ];
          
            function exists($object){
                if(!empty($object)){
                    echo "ある";
                }else{
                    echo "ない";
                }
            }

            echo exists($tanaka['age']);
            echo exists($tanaka['name']);

    ?>
  </body>
</html>